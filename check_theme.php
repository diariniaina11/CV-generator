<?php
require_once('/var/www/html/wordpress/wp-load.php');
echo "Template: " . get_option('template') . "\n";
echo "Stylesheet: " . get_option('stylesheet') . "\n";
