<?php

class WP_CV_Generator_PDF_Export
{

    public function init()
    {
        add_action('template_redirect', array($this, 'generate_pdf'));
    }

    public function generate_pdf()
    {
        if (isset($_GET['cv_action']) && $_GET['cv_action'] == 'generate_pdf' && isset($_GET['cv_id'])) {
            $cv_id = intval($_GET['cv_id']);

            // Security check: Ensure user can access this CV
            $current_user_id = get_current_user_id();
            $cv_post = get_post($cv_id);

            if (!$cv_post || ($cv_post->post_author != $current_user_id && !current_user_can('manage_options'))) {
                wp_redirect(home_url('/login'));
                exit;
            }

            $data = get_post_meta($cv_id, '_cv_data', true);

            // Load template
            ob_start();
            include WP_CV_GENERATOR_PATH . 'templates/cv-template.php';
            $html = ob_get_clean();

            // Generate PDF using DomPDF (assuming installed via Composer)
            // If Composer is not available, we might need to include the library manually or check if it exists.
            // For this environment, I will check if I can require the autoloader.

            if (file_exists(WP_CV_GENERATOR_PATH . 'vendor/autoload.php')) {
                require_once WP_CV_GENERATOR_PATH . 'vendor/autoload.php';

                // Use Dompdf namespace
                // use Dompdf\Dompdf; // Cannot use 'use' inside function, use full class name

                $dompdf = new \Dompdf\Dompdf();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $dompdf->stream("cv-{$cv_id}.pdf", array("Attachment" => false));
                exit;
            } else {
                // Fallback or error if DomPDF is not installed
                echo "PDF Library not found. Please run 'composer install' in the plugin directory.";
                // For demonstration, just show HTML
                echo $html;
                exit;
            }
        }
    }
}
