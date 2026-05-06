<?php
function wisdom_portfolio_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'wisdom_portfolio_setup');

function wisdom_portfolio_scripts() {
    // Enqueue stylesheet
    wp_enqueue_style('wisdom-portfolio-style', get_stylesheet_uri(), array(), '1.0');
}
add_action('wp_enqueue_scripts', 'wisdom_portfolio_scripts');