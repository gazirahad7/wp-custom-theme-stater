<?php


/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */


/************************************************************************************/
/* Load local config file with sensitive informations. In production enviroment
	wp-config-local.php should be located in upper directory of document_root
	directory. */
/************************************************************************************/
if ( file_exists( dirname( __FILE__ ) . '/../.env' ) ) {
    require ( dirname( __FILE__ ) . '/../.env' );
} elseif ( file_exists( dirname( __FILE__ ) . '/.env' ) ) {
    require ( dirname( __FILE__ ) . '/.env' );
} else {
    die( '.env file is missing' );
}

/************************************************************************************/
/* Constants specific for local/server enviroment */
/************************************************************************************/
if ( IS_LOCALHOST ) {

    define( 'WP_DEBUG', true );
    define( 'WP_DEBUG_DISPLAY', true );
    define( 'WP_DEBUG_LOG', false );
    define( 'DISALLOW_FILE_MODS', true );
    define( 'ALLOW_UNFILTERED_UPLOADS', true );
    define( 'ENABLE_CACHE', false );

} else if ( ! IS_LOCALHOST ) {

    define( 'WP_DEBUG', true );
    define( 'WP_DEBUG_DISPLAY', false );
    define( 'WP_DEBUG_LOG', true );
    define( 'DISALLOW_FILE_MODS', false );
    define( 'ALLOW_UNFILTERED_UPLOADS', false );

} else {
    die( 'IS_LOCALHOST is undefined' );
}

define( 'DB_CHARSET', 'utf8mb4' );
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
define( 'AUTH_KEY',          '' );
define( 'SECURE_AUTH_KEY',   '' );
define( 'LOGGED_IN_KEY',     '' );
define( 'NONCE_KEY',         '' );
define( 'AUTH_SALT',         '' );
define( 'SECURE_AUTH_SALT',  '' );
define( 'LOGGED_IN_SALT',    '' );
define( 'NONCE_SALT',        '' );
define( 'WP_CACHE_KEY_SALT', '' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
