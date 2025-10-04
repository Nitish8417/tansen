<?php
define( 'WP_CACHE', true );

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

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u393886120_sC0kh' );

/** Database username */
define( 'DB_USER', 'u393886120_JSNB0' );

/** Database password */
define( 'DB_PASSWORD', 'u0SMl~p~' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'E2iJ,l-IR=rhP+TSOvr-ySd[2ja=EwbdLj8el8?^{7H4-+W1;a7nOa]Nhs#n|fFR' );
define( 'SECURE_AUTH_KEY',   '3p;v:^}^Y>>/qr^N[.C&F_;{YZxyo;34*QU(n;9d:[?mUf =GCUF&7Vk(C[+y^es' );
define( 'LOGGED_IN_KEY',     'V.)B>2tBz`5bfso5rmvLS_9LdD)Bo/6wTa=c~{!|28rq[6PWB)a`^Rd.W?LIEro]' );
define( 'NONCE_KEY',         'WDbW?~nnn![j-,.y&u[%iHIm{}3/WMjaLKVNf}_cAh?x@9=gs9)y5DDi$r7$r0 S' );
define( 'AUTH_SALT',         '^+]N m<|9;w{}OVSr[lGsq(x-&oR=B&RM8Sv@5s r&znHF5E7}(W` -@R?O:ge2[' );
define( 'SECURE_AUTH_SALT',  '2BT[`QOlwz`_iOhAMS!1I*^0AkO=P7=i3JHtkK^Od8@(1!akrIh7n.v`FOTMY_g#' );
define( 'LOGGED_IN_SALT',    '$+v_s~H:}F7@cm^0{[a!f$A((&Wn.9kdN@.syh@;2~@X=c!7y~fry!c7n2Ze[#m+' );
define( 'NONCE_SALT',        'u^L4@EhQ>NVnOE_<lX4$J?U2t-T%9R,y;b24c5iV9c<9RsX{oj!`_4(HykqL~;Wp' );
define( 'WP_CACHE_KEY_SALT', '[+]6/=HC{ T6CFb-k0([1R0:P,6/k1u~#FN[hC*lu>/t]DtD]}=IqlPxj:b/lUPF' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'c394ec60a0c247317fb90401a1e900bd' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
