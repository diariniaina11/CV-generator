<?php

class WP_CV_Generator_Form
{

    public function init()
    {
        add_shortcode('cv_generator_form', array($this, 'render_form'));
        add_action('init', array($this, 'handle_form_submission'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('template_redirect', array($this, 'protect_page'));
    }

    public function protect_page()
    {
        global $post;
        if ($post && has_shortcode($post->post_content, 'cv_generator_form') && !is_user_logged_in()) {
            wp_redirect(home_url('/login'));
            exit;
        }
    }

    public function enqueue_assets()
    {
        wp_enqueue_style('wp-cv-generator-style', WP_CV_GENERATOR_URL . 'assets/css/style.css');
    }

    public function render_form()
    {
        if (!is_user_logged_in()) {
            return '<script>window.location.href = "' . esc_url(home_url('/login')) . '";</script>';
        }

        ob_start();
        ?>
        <div class="cv-generator-form-container">
            <div class="cv-user-actions" style="text-align: right; margin-bottom: 20px;">
                <a href="<?php echo esc_url(home_url('/cv-history')); ?>" class="button" style="margin-right: 10px;">My CV
                    History</a>
                <a href="<?php echo esc_url(wp_logout_url(home_url('/login'))); ?>" class="button">Logout</a>
            </div>
            <form method="post" action="" enctype="multipart/form-data">
                <?php wp_nonce_field('cv_generator_action', 'cv_generator_nonce'); ?>

                <h3>Personal Information</h3>
                <label for="full_name">Full Name:</label>
                <input type="text" name="full_name" id="full_name" required>

                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>

                <label for="phone">Phone:</label>
                <input type="text" name="phone" id="phone">

                <label for="address">Address:</label>
                <textarea name="address" id="address"></textarea>

                <h3>Professional Summary</h3>
                <textarea name="summary" id="summary"></textarea>

                <h3>Experience</h3>
                <div id="experience-container">
                    <div class="experience-item">
                        <label>Job Title:</label>
                        <input type="text" name="experience[0][title]">
                        <label>Company:</label>
                        <input type="text" name="experience[0][company]">
                        <label>Date:</label>
                        <input type="text" name="experience[0][date]">
                        <label>Description:</label>
                        <textarea name="experience[0][description]"></textarea>
                    </div>
                </div>
                <button type="button" id="add-experience">Add More Experience</button>

                <h3>Education</h3>
                <div id="education-container">
                    <div class="education-item">
                        <label>Degree:</label>
                        <input type="text" name="education[0][degree]">
                        <label>School:</label>
                        <input type="text" name="education[0][school]">
                        <label>Year:</label>
                        <input type="text" name="education[0][year]">
                    </div>
                </div>
                <button type="button" id="add-education">Add More Education</button>

                <br><br>
                <input type="submit" name="submit_cv" value="Generate CV">
            </form>
        </div>
        <script>
            // Simple JS to add more fields (can be moved to a separate JS file)
            document.getElementById('add-experience').addEventListener('click', function () {
                var container = document.getElementById('experience-container');
                var count = container.children.length;
                var html = '<div class="experience-item"><hr>';
                html += '<label>Job Title:</label><input type="text" name="experience[' + count + '][title]">';
                html += '<label>Company:</label><input type="text" name="experience[' + count + '][company]">';
                html += '<label>Date:</label><input type="text" name="experience[' + count + '][date]">';
                html += '<label>Description:</label><textarea name="experience[' + count + '][description]"></textarea>';
                html += '</div>';
                container.insertAdjacentHTML('beforeend', html);
            });

            document.getElementById('add-education').addEventListener('click', function () {
                var container = document.getElementById('education-container');
                var count = container.children.length;
                var html = '<div class="education-item"><hr>';
                html += '<label>Degree:</label><input type="text" name="education[' + count + '][degree]">';
                html += '<label>School:</label><input type="text" name="education[' + count + '][school]">';
                html += '<label>Year:</label><input type="text" name="education[' + count + '][year]">';
                html += '</div>';
                container.insertAdjacentHTML('beforeend', html);
            });
        </script>
        <?php
        return ob_get_clean();
    }

    public function handle_form_submission()
    {
        if (isset($_POST['submit_cv']) && isset($_POST['cv_generator_nonce'])) {
            if (!wp_verify_nonce($_POST['cv_generator_nonce'], 'cv_generator_action')) {
                return;
            }

            // Sanitize and prepare data
            $data = array(
                'full_name' => sanitize_text_field($_POST['full_name']),
                'email' => sanitize_email($_POST['email']),
                'phone' => sanitize_text_field($_POST['phone']),
                'address' => sanitize_textarea_field($_POST['address']),
                'summary' => sanitize_textarea_field($_POST['summary']),
                'experience' => isset($_POST['experience']) ? $_POST['experience'] : array(), // Needs deeper sanitization in real app
                'education' => isset($_POST['education']) ? $_POST['education'] : array(),
            );

            // Store in DB (Custom Post Type or Custom Table) - For now, let's use CPT 'cv_entry'
            $post_id = wp_insert_post(array(
                'post_title' => $data['full_name'] . ' - ' . date('Y-m-d H:i:s'),
                'post_type' => 'cv_entry',
                'post_status' => 'private', // Only visible to author and admins
                'post_author' => get_current_user_id(),
            ));

            if ($post_id) {
                update_post_meta($post_id, '_cv_data', $data);

                // Redirect to generate PDF
                wp_redirect(add_query_arg(array('cv_action' => 'generate_pdf', 'cv_id' => $post_id), home_url()));
                exit;
            }
        }
    }
}
