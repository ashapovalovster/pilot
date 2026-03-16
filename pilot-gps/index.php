<?php
/**
 * @package WordPress
 * @subpackage WP-Skeleton
 */

    get_header();  //the Header

    get_template_part( 'inc/fp', 'index' );
?>
    <div class="container">
        <?php echo do_shortcode('[pilotgps_table imei="863719065151236_2" limit="20"]'); ?>
    </div>
<?php get_footer(); ?>