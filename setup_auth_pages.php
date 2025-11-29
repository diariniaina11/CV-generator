<?php
define('WP_USE_THEMES', false);
require_once __DIR__ . '/wp-load.php';

$pages = array(
    'Login' => '[cv_login]',
    'Register' => '[cv_register]',
    'CV Generator' => '[cv_generator_form]',
    'CV History' => '[cv_history]',
);

foreach ($pages as $title => $content) {
    $page_check = get_page_by_title($title);
    if (!isset($page_check->ID)) {
        $new_page_id = wp_insert_post(array(
            'post_title' => $title,
            'post_content' => $content,
            'post_status' => 'publish',
            'post_type' => 'page',
        ));
        echo "Page '$title' created with ID: $new_page_id\n";
    } else {
        echo "Page '$title' already exists.\n";
    }
}
