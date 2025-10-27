<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


class My_Sample_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'my_sample_widget';
    }

    public function get_title() {
        return __( 'Patrick_Text_Widget', 'my-elementor-widgets' );
    }

    public function get_icon() {
        return 'eicon-star';
    }

    public function get_categories() {
        return [ 'my-widgets' ]; // Matches the category you registered
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'my-elementor-widgets' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => __( 'Title', 'my-elementor-widgets' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Hello World', 'my-elementor-widgets' ),
                'placeholder' => __( 'Enter your title', 'my-elementor-widgets' ),
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        echo '<h2>' . esc_html( $settings['title'] ) . '</h2>';
    }
}
