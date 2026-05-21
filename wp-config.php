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
define( 'DB_NAME', 'Quanlybanhang' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         '}.1(g5jBTF]] WBgX[?0o!4B$LI/%LsN=z/0 ^RM6hEc-:eMk#x>*%bdyfxfM0FZ' );
define( 'SECURE_AUTH_KEY',  '-0<~W}o|S0@N/c.p/MWio`}br0{q&pruP *}}}*Y&{f2Y^Q=!6G y PCt7*7J?~%' );
define( 'LOGGED_IN_KEY',    '.e1>rc5 lZ|wkB^#$QW2wUiVL_Gi_9J/9]a?Ab1g|_^Nbp{J l6{m8R=lc?wS4^g' );
define( 'NONCE_KEY',        'Q_`ac$X(u7qM j#XD J|@4T$K&J.SO6$fR/H14fF<HU4,v!mG~ycR+l1{w79>,e7' );
define( 'AUTH_SALT',        '@dG+mS^Rb;f]|P|JIt%}lb[^-Du>GS{b<I0.Yc@e},e:7_R/|m1}Ne9gs5?USHQF' );
define( 'SECURE_AUTH_SALT', '7rl+AO{5ak<R! ZIYE.Cdvlpp$4]&gZYp{{P5UTEnn79z,hos7u2z<yXmswTsk#k' );
define( 'LOGGED_IN_SALT',   '*6Fw V+|Pv[A%Za{;v^qex +n`%|~J<&Rwx{/s9-h&44Hh{%~b;?}k{Pwe< w35B' );
define( 'NONCE_SALT',       '---$y8!+a{%B>/p_}r|D7PVpqP%H/8Eq_t)/IhZ:yHKncvcXnbpPmE[}21u`kX<f' );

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
