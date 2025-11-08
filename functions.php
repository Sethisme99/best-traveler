<?php

if ( ! function_exists('best_traveler_theme_support')):
  
    function best_traveler_theme_support() {
        add_theme_support( 'wp-block-styles' );
        add_editor_style( 'style.css' );
    }
endif;

add_action( 'after_setup_theme', 'best_traveler_theme_support' );

/*---------------------------------------------------------------------------------

	Enqueue Style

 ----------------------------------------------------------------------------------*/
if ( ! function_exists('best_traveler_styles')):
function best_traveler_styles() {
    // Main style.css
    wp_enqueue_style( 'best-traveler-style', get_stylesheet_uri() );

    // Block CSS
    wp_enqueue_style(
        'best-traveler-block', // handle
        get_template_directory_uri() . '/assets/css/block.css', // path to your file
        array(), // dependencies
        filemtime( get_template_directory() . '/assets/css/block.css' ) // version
    );
}
endif;
add_action( 'wp_enqueue_scripts', 'best_traveler_styles' );

 




