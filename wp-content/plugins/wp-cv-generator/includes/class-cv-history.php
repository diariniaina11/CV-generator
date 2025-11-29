<?php

class WP_CV_Generator_History
{

    public function init()
    {
        add_shortcode('cv_history', array($this, 'render_history'));
        add_action('template_redirect', array($this, 'protect_page'));
    }

    public function protect_page()
    {
        global $post;
        if ($post && has_shortcode($post->post_content, 'cv_history') && !is_user_logged_in()) {
            wp_redirect(home_url('/login'));
            exit;
        }
    }

    public function render_history()
    {
        if (!is_user_logged_in()) {
            return '<script>window.location.href = "' . esc_url(home_url('/login')) . '";</script>';
        }

        $current_user_id = get_current_user_id();
        $args = array(
            'post_type' => 'cv_entry',
            'post_status' => 'private',
            'author' => $current_user_id,
            'posts_per_page' => -1,
        );

        $query = new WP_Query($args);

        ob_start();
        ?>
        <div class="cv-history-container">
            <div class="cv-user-actions" style="text-align: right; margin-bottom: 20px;">
                <a href="<?php echo esc_url(home_url('/cv-generator')); ?>" class="button">Create New CV</a>
            </div>
            <h3>My CVs</h3>
            <?php if ($query->have_posts()): ?>
                <ul>
                    <?php while ($query->have_posts()):
                        $query->the_post(); ?>
                        <li>
                            <strong><?php the_title(); ?></strong>
                            - <a href="<?php echo esc_url(add_query_arg(array('cv_action' => 'generate_pdf', 'cv_id' => get_the_ID()), home_url())); ?>"
                                target="_blank">Download PDF</a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>No CVs found.</p>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
