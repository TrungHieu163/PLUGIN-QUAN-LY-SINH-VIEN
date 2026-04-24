<?php
if (!defined('ABSPATH')) exit;

function sm_register_cpt() {
    $args = array(
        'label' => 'Sinh viên',
        'public' => true,
        'menu_icon' => 'dashicons-welcome-learn-more',
        'supports' => array('title', 'editor'),
    );

    register_post_type('student', $args);
}
add_action('init', 'sm_register_cpt');