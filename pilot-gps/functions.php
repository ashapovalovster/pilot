<?php
//Enqueue_styles
if ( ! function_exists( 'Wps_load_styles' ) ) {
  function Wps_load_styles() {

    wp_enqueue_style( 'main-style', get_template_directory_uri() . '/assets/css/main.css' );
    wp_enqueue_script( 'main', get_template_directory_uri() . '/assets/js/main.js');
  }
  add_action('wp_enqueue_scripts', 'Wps_load_styles');
}

// позволяет изменить интервал опроса API, 
// по умолчанию раз в  1ч
// после изменения необходимо перезапустить плагин
// add_filter('pilotgps_cron_interval', fn() => 60);
?>