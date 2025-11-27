<?php

class WP_CV_Generator_User_Auth
{

    public function init()
    {
        add_shortcode('cv_register', array($this, 'render_register_form'));
        add_shortcode('cv_login', array($this, 'render_login_form'));
        add_action('init', array($this, 'handle_registration'));
        add_action('init', array($this, 'handle_login'));
    }

    public function render_register_form()
    {
        if (is_user_logged_in()) {
            return '<p>You are already logged in. <a href="' . esc_url(home_url('/cv-generator')) . '">Go to CV Generator</a></p>';
        }

        ob_start();
        ?>
        <div class="cv-auth-form">
            <h3>Register</h3>
            <form method="post" action="">
                <?php wp_nonce_field('cv_register_action', 'cv_register_nonce'); ?>
                <label>Username</label>
                <input type="text" name="cv_username" required>
                <label>Email</label>
                <input type="email" name="cv_email" required>
                <label>Password</label>
                <input type="password" name="cv_password" required>
                <input type="submit" name="cv_register_submit" value="Register">
            </form>
            <p>Already have an account? <a href="<?php echo esc_url(home_url('/login')); ?>">Login here</a></p>
        </div>
        <?php
        return ob_get_clean();
    }

    public function render_login_form()
    {
        if (is_user_logged_in()) {
            return '<p>You are already logged in. <a href="' . esc_url(home_url('/cv-generator')) . '">Go to CV Generator</a></p>';
        }

        ob_start();
        ?>
        <div class="cv-auth-form">
            <h3>Login</h3>
            <form method="post" action="">
                <?php wp_nonce_field('cv_login_action', 'cv_login_nonce'); ?>
                <label>Username or Email</label>
                <input type="text" name="cv_login_user" required>
                <label>Password</label>
                <input type="password" name="cv_login_pass" required>
                <input type="submit" name="cv_login_submit" value="Login">
            </form>
            <p>Don't have an account? <a href="<?php echo esc_url(home_url('/register')); ?>">Register here</a></p>
        </div>
        <?php
        return ob_get_clean();
    }

    public function handle_registration()
    {
        if (isset($_POST['cv_register_submit']) && isset($_POST['cv_register_nonce'])) {
            if (!wp_verify_nonce($_POST['cv_register_nonce'], 'cv_register_action')) {
                return;
            }

            $username = sanitize_user($_POST['cv_username']);
            $email = sanitize_email($_POST['cv_email']);
            $password = $_POST['cv_password'];

            $user_id = wp_create_user($username, $password, $email);

            if (is_wp_error($user_id)) {
                echo '<p class="error">' . $user_id->get_error_message() . '</p>';
            } else {
                // Auto login after registration
                $creds = array(
                    'user_login' => $username,
                    'user_password' => $password,
                    'remember' => true,
                );
                $user = wp_signon($creds, false);
                if (!is_wp_error($user)) {
                    wp_redirect(home_url('/cv-generator'));
                    exit;
                }
            }
        }
    }

    public function handle_login()
    {
        if (isset($_POST['cv_login_submit']) && isset($_POST['cv_login_nonce'])) {
            if (!wp_verify_nonce($_POST['cv_login_nonce'], 'cv_login_action')) {
                return;
            }

            $creds = array(
                'user_login' => $_POST['cv_login_user'],
                'user_password' => $_POST['cv_login_pass'],
                'remember' => true,
            );

            $user = wp_signon($creds, false);

            if (is_wp_error($user)) {
                echo '<p class="error">' . $user->get_error_message() . '</p>';
            } else {
                wp_redirect(home_url('/cv-generator')); // Redirect to CV Generator
                exit;
            }
        }
    }
}
