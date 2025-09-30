<?php
define( 'WP_HOME', 'http://localhost:8080' );
define( 'WP_SITEURL', 'http://localhost:8080' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', true );
define('FS_METHOD', 'direct');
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
define( 'DB_NAME', 'lecroissantdatabase' );

/** Database username */
define( 'DB_USER', 'wpuser' );

/** Database password */
define( 'DB_PASSWORD', 'wppass' );

/** Database hostname */
define( 'DB_HOST', 'db:3306' );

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
define( 'AUTH_KEY',         'dqX>K*Y_3J%vD.=[S,$VU@fqGe8)^UgP>n$)yAIM6 R[)steLpk;[,{E}89I!3V1' );
define( 'SECURE_AUTH_KEY',  'QA<L-fj OJkMLHS{.^%2Ck3YHw<[H|)GzYRCje-Y|Tin4)ug9DDRSo2]QG.0%QiG' );
define( 'LOGGED_IN_KEY',    '&!Oy^8eMnY :_l10r?Y{^6|jRAD`J)`[PLCcH|V}K!}lD3QE8u)_0^<cfPNd#7ii' );
define( 'NONCE_KEY',        'Sp}pllc{>9S[nd&L/-R(QG0h&-S>Ou8~BehCXpNIN)I_o#rzAg=wc5$C6Lzc:<Xg' );
define( 'AUTH_SALT',        'Vr^#d[5#U!Q,^=6h|f97ea+r/Na*R*gM(tXT6dy?|sOT{{LtG6XOQARa|w`nlXvR' );
define( 'SECURE_AUTH_SALT', ' 9KQnJA{HzLy(w!s:bgVNwY:ROPVn{^7Iwc~=z{88ufT_j[$hW F>l9PlzunO.74' );
define( 'LOGGED_IN_SALT',   'cV)fD1L<n%sL8u3@r(;*p_>S[50uELNw[/)|h!tPfkY9zC{o-;]c`_9s($MKEZUC' );
define( 'NONCE_SALT',       '8@>O=o9sZe6oNACLT|Iz4:.*takkw(^x5ap_i[eIRNI=|}:(2#n)q|s{Mtrv@nqv' );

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
