<?php
function carzolo_enqueue_scripts() {
    //Fonts
    wp_enqueue_style('carzolo-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', false);
    //Styles
    wp_enqueue_style('carzolo-style', get_stylesheet_uri());
    //Scripts
    wp_enqueue_script('carzolo-script', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'carzolo_enqueue_scripts');

function carzolo_enqueue_styles() {
    //Styles
    wp_enqueue_style('carzolo-style', get_stylesheet_uri(), array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'carzolo_enqueue_styles');

function carzolo_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'carzolo'),
    ));
}
add_action('after_setup_theme', 'carzolo_theme_setup');