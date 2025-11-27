<?php
/**
 * Plugin Name: WP CV Generator
 * Description: A plugin to generate CVs and export them as PDF.
 * Version: 1.0
 * Author: Antigravity
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WP_CV_GENERATOR_PATH', plugin_dir_path(__FILE__));
define('WP_CV_GENERATOR_URL', plugin_dir_url(__FILE__));

// Include necessary files
require_once WP_CV_GENERATOR_PATH . 'includes/class-cv-form.php';
require_once WP_CV_GENERATOR_PATH . 'includes/class-pdf-export.php';
require_once WP_CV_GENERATOR_PATH . 'includes/class-cv-history.php';
require_once WP_CV_GENERATOR_PATH . 'includes/class-user-auth.php';

// Initialize the plugin
function wp_cv_generator_init()
{
    $cv_form = new WP_CV_Generator_Form();
    $cv_form->init();

    $pdf_export = new WP_CV_Generator_PDF_Export();
    $pdf_export->init();

    $cv_history = new WP_CV_Generator_History();
    $cv_history->init();

    $user_auth = new WP_CV_Generator_User_Auth();
    $user_auth->init();
}
add_action('plugins_loaded', 'wp_cv_generator_init');
