<?php 

// Theme setup.
function arabi_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css');
}

add_action('after_setup_theme', 'arabi_setup');

// Enqueue scripts and styles.
function arabi_scripts(): void {
    // Normalize CSS CDN
    wp_enqueue_style(
        'normalize-css',
        'https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css',
        [],
        '8.0.1'
    );
     // FontAwesome CDN
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
        [],
        '6.5.0'
    );
    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        [],
        '5.3.3'
    );
    wp_enqueue_style('arabi-style', get_stylesheet_uri(), ['normalize-css', 'font-awesome', 'bootstrap-css'], wp_get_theme()->get('Version'));
    wp_enqueue_style('arabi-custom', get_template_directory_uri() . '/assets/css/custom.css', ['normalize-css', 'font-awesome', 'bootstrap-css'], wp_get_theme()->get('Version'));
    
    // jQuery
    wp_enqueue_script('jquery');
    // Bootstrap JS Bundle
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.3',
        true
    );
    wp_enqueue_script('arabi-script', get_template_directory_uri() . '/assets/js/main.js', ['jquery', 'bootstrap-js'], wp_get_theme()->get('Version'), true);

}
add_action('wp_enqueue_scripts', 'arabi_scripts');
