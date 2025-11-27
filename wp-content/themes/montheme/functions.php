<?php
// Activer les mots de passe d'application même en localhost
add_filter( 'wp_is_application_passwords_available', '__return_true' );
