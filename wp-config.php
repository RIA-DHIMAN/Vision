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
define( 'DB_NAME', 'fist_blog' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', 'admin123' );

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
define( 'AUTH_KEY',         '=Gfr#x>V=<q.A<,!DnlAi<:s24bTYbPq&ELkpnix+Dp5e7{r@J7+CvtX)(HvUeh>' );
define( 'SECURE_AUTH_KEY',  '-XfKMg?XG1vzwY)m{4t0P0nhBYwqt$ N`632YQ|*3=F- ^3@o0CZhKv5/7&3fTX;' );
define( 'LOGGED_IN_KEY',    '0qjxyb$i6:?a @VYi8}P]3!v[>?v:Z1]00 TKed9Ujbem:1wOD>~=eyTD=z RQTn' );
define( 'NONCE_KEY',        'D,HX(_%J;(h_w>cNh-7v[rC0:^4GS7TkDKJ-uSD<Hp-m&BT~0pS/~bgDE$8LK^;R' );
define( 'AUTH_SALT',        'hKI$Ai]`,b}1k]SOE>ccYgN&rq#b,=gT*y8E)+FN,F~k~`3nLoXr+EsiSjT:hsoT' );
define( 'SECURE_AUTH_SALT', 'ON2X]vA+ox;>E>+L~bh) RVx|f#lV|j4Q`sKQD5{<sRFHRy6&X^ajGSd6gz++PUV' );
define( 'LOGGED_IN_SALT',   'k1?m+-#Fm1cVsAG+L UsbaXyQLG0=gmP{fdA:BTJXTTZL<YP7e#>!g`Q?Ra:8WTJ' );
define( 'NONCE_SALT',       'KE)Nj^@!lmgvjow}qVa>=O>>MJ^$o<?{{A80cl%r3I^abbm3F 0>h)KH&~{(4s+o' );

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
$table_prefix = 'wp_fist';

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
