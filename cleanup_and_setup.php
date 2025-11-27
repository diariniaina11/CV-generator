<?php
define('WP_USE_THEMES', false);
require_once __DIR__ . '/wp-load.php';

echo "Starting cleanup...\n";

// 1. Delete unwanted pages
$all_pages = get_pages();
$keep_pages = array('CV Generator', 'My CVs');

foreach ($all_pages as $page) {
    if (!in_array($page->post_title, $keep_pages)) {
        wp_delete_post($page->ID, true); // true to force delete (skip trash)
        echo "Deleted page: " . $page->post_title . "\n";
    } else {
        echo "Kept page: " . $page->post_title . "\n";
    }
}

// 2. Delete all posts (articles)
$all_posts = get_posts(array('post_type' => 'post', 'numberposts' => -1));
foreach ($all_posts as $post) {
    wp_delete_post($post->ID, true);
    echo "Deleted post: " . $post->post_title . "\n";
}

// 3. Set 'CV Generator' as homepage
$cv_page = get_page_by_title('CV Generator');
if ($cv_page) {
    update_option('show_on_front', 'page');
    update_option('page_on_front', $cv_page->ID);
    echo "Set 'CV Generator' (ID: " . $cv_page->ID . ") as homepage.\n";
} else {
    echo "Error: 'CV Generator' page not found.\n";
}

echo "Cleanup and configuration complete.\n";
