<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */



// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'qzefjiom' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'A;bUx7kBINF?c}?*N r8%`/B6OZ2w4s4i+2ckfq$Y;CE/A:p^o4W(1En%LZ!f&`A' );
define( 'SECURE_AUTH_KEY',  'YD&VV`nzkW*wuP_MH2/iKEl=sQ2A3 t}wLH`}d+q!%igh.T:1#NV94XSNG1=TFzx' );
define( 'LOGGED_IN_KEY',    ')83aIx18kU0&g$+=bfn]i{#[=,x1NPP)j<baX,`PsF)a~Zg|kD#gmdqUmUmfAh8c' );
define( 'NONCE_KEY',        '8O&EWp |8cGN#zHq{^5lJO7P<y<t)+0baS8:8q#(*^SC3Lq0n0*>7!bY0%Ccojd=' );
define( 'AUTH_SALT',        'B7N&dY%ugAOhj/cUq[oj_F?<p</;iB<Kh4O_AUzC<,:Esm9NBC,EqwpTOwRzx>K-' );
define( 'SECURE_AUTH_SALT', '-MTeQ:=Jsn,l^(=>:O ROo2do)v6)n-G|?Hg1an!,bVY[V^c|DffFA*pIk,S/>DY' );
define( 'LOGGED_IN_SALT',   'y2?~6UbP)g;`fsG%:ku~$`1X%!Kn{-|>jvPWrO[(HA Z,K)O)xQl/L(cW(PFt+}J' );
define( 'NONCE_SALT',       'H5#QNJ1U41BhA}b,/7g(`Z!x=.]( ;qr-a`!3}SEnrN$SP18P[e~Wk41c<Pb?+N*' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

