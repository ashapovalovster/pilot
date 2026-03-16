<?php
/*
Plugin Name: Pilot GPS API
Description: Получение данных из Pilot GPS API и вывод таблицы
Version: 3.0
*/

if (!defined('ABSPATH')) exit;

class PilotGPS_API {

    // --- Настройки по умолчанию ---
    private $login    = 'demo';
    private $password = 'demo';
    private $imei     = '863719065151236_2';

    private $cron_hook  = 'pilotgps_cron';
    private $option_key = 'pilotgps_last_error';

    // Интервал cron в секундах (по умолчанию 1 час)
    private $cron_interval_seconds = 3600;

    public function __construct() {
        register_activation_hook(__FILE__,   [$this, 'activate']);
        register_deactivation_hook(__FILE__, [$this, 'deactivate']);

        add_filter('cron_schedules', [$this, 'add_cron_interval']);
        add_action($this->cron_hook, [$this, 'fetch_and_save']);
        add_shortcode('pilotgps_table', [$this, 'show_table']);
        add_action('init', [$this, 'test_endpoint']);
    }

    // =========================================================
    // Активация / деактивация
    // =========================================================

    public function activate() {
        $this->create_table();
        $this->schedule_cron();
    }

    public function deactivate() {
        wp_clear_scheduled_hook($this->cron_hook);
    }

    // =========================================================
    // Таблица БД
    // =========================================================

    private function table_name() {
        global $wpdb;
        return $wpdb->prefix . 'pilot_gps_data';
    }

    public function create_table() {
        global $wpdb;
        $table   = $this->table_name();
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table (
            id              INT          AUTO_INCREMENT PRIMARY KEY,
            imei            VARCHAR(64)  NOT NULL DEFAULT '',
            total_run       FLOAT        NOT NULL DEFAULT 0,
            motorhours      FLOAT        NOT NULL DEFAULT 0,
            fuel            FLOAT        NOT NULL DEFAULT 0,
            fuel_sensor_id  INT          NULL,
            fuel_sensor_val FLOAT        NULL,
            fuel_sensor_inf VARCHAR(128) NULL,
            timestamp       INT UNSIGNED NOT NULL,
            created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_timestamp (timestamp),
            INDEX idx_imei (imei)
        ) $charset;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    // =========================================================
    // Cron
    // =========================================================

    private function interval_name() {
        return 'pilotgps_every_' . $this->cron_interval_seconds;
    }

    public function add_cron_interval($schedules) {
        $name = $this->interval_name();
        $secs = $this->cron_interval_seconds;

        if ($secs < 60) $secs = 60; // минимум 1 минута

        $schedules[$name] = [
            'interval' => $secs,
            'display'  => "PilotGPS: каждые {$secs} сек.",
        ];
        return $schedules;
    }

    public function schedule_cron() {
        if (!wp_next_scheduled($this->cron_hook)) {
            wp_schedule_event(time(), $this->interval_name(), $this->cron_hook);
        }
    }

    /**
     * Изменить интервал cron.
     * Вызывать ДО создания объекта или переопределить через wp-config.php.
     *
     * Пример использования в functions.php:
     *   add_filter('pilotgps_cron_interval', fn() => 300); // 5 минут
     */
    private function resolve_interval() {
        $this->cron_interval_seconds = (int) apply_filters(
            'pilotgps_cron_interval',
            $this->cron_interval_seconds
        );
    }

    // =========================================================
    // API
    // =========================================================

    private function api_request($imei = null) {
        $imei = $imei ?: $this->imei;
        $timestamp = time();

        $url = add_query_arg([
            'cmd'           => 'istatus',
            'unixtimestamp' => $timestamp,
            'imei'          => $imei,
            'node'          => 1,
        ], 'https://pilot-gps.com/api/api.php');

        $response = wp_remote_get($url, [
            'timeout' => 20,
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode($this->login . ':' . $this->password),
            ],
        ]);

        if (is_wp_error($response)) {
            $this->log_error('HTTP error: ' . $response->get_error_message());
            return false;
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code !== 200) {
            $this->log_error("HTTP $code от API");
            return false;
        }

        $data = json_decode(wp_remote_retrieve_body($response), true);

        if (!is_array($data)) {
            $this->log_error('Невалидный JSON от API');
            return false;
        }

        return $data;
    }

    // =========================================================
    // Сохранение данных
    // =========================================================

    public function fetch_and_save($imei = null) {
        $imei = $imei ?: $this->imei;
        $data = $this->api_request($imei);

        if ($data === false) return;

        if (($data['code'] ?? -1) !== 0) {
            $this->log_error('API вернул ошибку: ' . ($data['msg'] ?? 'unknown'));
            return;
        }

        global $wpdb;
        $ts = (int) ($data['unixtimestamp'] ?? time());

        // Не сохранять дубликат по timestamp + imei
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$this->table_name()} WHERE timestamp = %d AND imei = %s",
            $ts, $imei
        ));
        if ($exists > 0) return;

        // Первый сенсор топлива
        $sensor     = $data['fuel_sensors'][0] ?? null;
        $sensor_id  = $sensor ? (int)    $sensor['id']       : null;
        $sensor_val = $sensor ? (float)  $sensor['fuel']     : null;
        $sensor_inf = $sensor ? (string) $sensor['info']     : null;

        $wpdb->insert($this->table_name(), [
            'imei'            => $imei,
            'total_run'       => (float) ($data['total_run']  ?? 0),
            'motorhours'      => (float) ($data['motorhours'] ?? 0),
            'fuel'            => (float) ($data['fuel']       ?? 0),
            'fuel_sensor_id'  => $sensor_id,
            'fuel_sensor_val' => $sensor_val,
            'fuel_sensor_inf' => $sensor_inf,
            'timestamp'       => $ts,
        ], ['%s', '%f', '%f', '%f', '%d', '%f', '%s', '%d']);

        delete_option($this->option_key);
    }

    // =========================================================
    // Шорткод [pilotgps_table]
    // Параметры:
    //   imei  — фильтровать по конкретному IMEI
    //   limit — количество строк (по умолчанию 50)
    //
    // Примеры:
    //   [pilotgps_table]
    //   [pilotgps_table imei="863719065151236_2" limit="100"]
    //
    // В PHP:
    //   echo do_shortcode('[pilotgps_table imei="123456" limit="20"]');
    // =========================================================

    public function show_table($atts) {
        $atts = shortcode_atts([
            'imei'  => '',
            'limit' => 50,
        ], $atts, 'pilotgps_table');

        $limit = max(1, (int) $atts['limit']);
        $imei  = sanitize_text_field($atts['imei']);

        global $wpdb;

        if ($imei !== '') {
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM {$this->table_name()}
                 WHERE imei = %s
                 ORDER BY id DESC LIMIT %d",
                $imei, $limit
            ));
        } else {
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM {$this->table_name()}
                 ORDER BY id DESC LIMIT %d",
                $limit
            ));
        }

        $last_error = get_option($this->option_key);

        ob_start();

        if ($last_error) {
            echo '<p class="err"><strong>' . __('Last API Error') . ':</strong> '
                . esc_html($last_error) . '</p>';
        }

        if (empty($rows)) {
            echo '<p>' . __('Data has not been received yet') . '.</p>';
            return ob_get_clean();
        }

        echo '<table class="pilotgps">';
        echo '<thead><tr>';
        foreach (['#', 'IMEI', 'Total run', 'Motorhours', 'Fuel', 'Sensor', 'Sensor fuel', 'Time'] as $h) {
            echo "<th class='pilotgps__th'>" . esc_html(__($h, 'pilot-gps')) . '</th>';
        }
        echo '</tr></thead><tbody>';

        foreach ($rows as $row) {
            $sensor_label = $row->fuel_sensor_inf !== null
                ? esc_html($row->fuel_sensor_inf) . ' (id:' . (int) $row->fuel_sensor_id . ')'
                : '—';
            $sensor_val = $row->fuel_sensor_val !== null ? (float) $row->fuel_sensor_val : '—';

            echo '<tr>';
            echo "<td class='pilotgps__td'>" . (int)   $row->id         . '</td>';
            echo "<td class='pilotgps__td'>" . esc_html($row->imei)     . '</td>';
            echo "<td class='pilotgps__td'>" . (float) $row->total_run  . '</td>';
            echo "<td class='pilotgps__td'>" . (float) $row->motorhours . '</td>';
            echo "<td class='pilotgps__td'>" . (float) $row->fuel       . '</td>';
            echo "<td class='pilotgps__td'>" . $sensor_label            . '</td>';
            echo "<td class='pilotgps__td'>" . $sensor_val              . '</td>';
            echo "<td class='pilotgps__td'>" . esc_html(date_i18n('Y-m-d H:i', (int) $row->timestamp)) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
        return ob_get_clean();
    }

    // =========================================================
    // Тестовый эндпоинт (?gps_test=1) — только для админов
    // Опционально: ?gps_imei=XXX для тестирования другого IMEI
    // =========================================================

    public function test_endpoint() {
        if (!isset($_GET['gps_test'])) return;
        if (!current_user_can('manage_options')) {
            wp_die('Доступ запрещён', 403);
        }

        $imei = isset($_GET['gps_imei']) ? sanitize_text_field($_GET['gps_imei']) : null;
        $data = $this->api_request($imei);
        echo '<pre>' . esc_html(print_r($data, true)) . '</pre>';
        exit;
    }

    // =========================================================
    // Хелперы
    // =========================================================

    private function log_error($message) {
        error_log('PilotGPS: ' . $message);
        update_option($this->option_key, $message);
    }
}

// Применяем фильтр интервала до создания объекта
$pilotgps = new PilotGPS_API();