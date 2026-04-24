<?php
/*
Plugin Name: Student Manager
Description: Quản lý sinh viên bằng Custom Post Type + Meta Box + Shortcode
Version: 1.0
Author: Trung Hiếu
*/

if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'includes/cpt.php';
require_once plugin_dir_path(__FILE__) . 'includes/metabox.php';
require_once plugin_dir_path(__FILE__) . 'includes/shortcode.php';

function sm_enqueue_styles() {
    wp_enqueue_style('sm-style', plugin_dir_url(__FILE__) . 'assets/style.css');
}
add_action('wp_enqueue_scripts', 'sm_enqueue_styles');