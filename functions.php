<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function kb_theme_setup() {
  add_theme_support('title-tag');
}
add_action('after_setup_theme','kb_theme_setup');

function kb_enqueue_theme_assets(){
  wp_enqueue_style('kb-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts','kb_enqueue_theme_assets');
