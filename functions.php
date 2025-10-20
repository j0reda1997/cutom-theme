<?php

$url = get_template_directory_uri() . '/';

if ( ! function_exists( 'wpct_load_assets' ) ) {
    function wpct_load_assets() {
        global $url;
        // Styles
        wp_enqueue_style( 'wpct-bootstrap-css', $url . 'assets/css/bootstrap.min.css', [], false );
        wp_enqueue_style( 'wpct-font-awesome-css', $url . 'assets/css/font-awesome.min.css', [ 'wpct-bootstrap-css' ], false );
        wp_enqueue_style( 'wpct-main-css', $url . 'assets/style.css', [], false );
        wp_enqueue_style( 'wpct-responsive-css', $url . 'assets/css/responsive.css', [], false );
        wp_enqueue_style( 'wpct-colors-css', $url . 'assets/css/colors.css', [], false );

        // Scripts
        wp_enqueue_script( 'wpct-jquery-js', $url . 'assets/js/jquery.min.js', [], false, true );
        // wp_enqueue_script( 'jquery' );
        wp_enqueue_script( 'wpct-tether-js', $url . 'assets/js/tether.min.js', [], false, true );
        wp_enqueue_script( 'wpct-bootstrap-js', $url . 'assets/js/bootstrap.min.js', [], false, true );
        wp_enqueue_script( 'wpct-custom-js', $url . 'assets/js/custom.js', [], false, true );
    }

    add_action( 'wp_enqueue_scripts', 'wpct_load_assets' );
}

if ( ! function_exists( 'wpct_theme_setup' ) ) {
    function wpct_theme_setup() {
        add_theme_support( 'post-thumbnails' );
    }

    add_action( 'after_setup_theme', 'wpct_theme_setup' );
}

function wpct_edit_content( $content ) {
    return $content . '<p>This content is modified by wpct_edit_content function.</p>';
}
add_filter( 'the_content', 'wpct_edit_content' );