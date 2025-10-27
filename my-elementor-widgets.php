<?php
/**
 * Plugin Name: Patrick's Widgets
 * Description: Patrick's Widgets developed at IformatLogic Olongapo.
 * Version: 1.0
 * Author: Patrick Royce Perez
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action( 'elementor/elements/categories_registered', function( $elements_manager ) {
    $elements_manager->add_category(
        'my-widgets',
        [
            'title' => 'My Widgets',
            'icon' => 'fa fa-plug',
        ]
    );
});

add_action( 'elementor/widgets/register', function( $widgets_manager ) {
    require_once( __DIR__ . '/widgets/class-my-sample-widget.php' );
    $widgets_manager->register( new \My_Sample_Widget() );
});

