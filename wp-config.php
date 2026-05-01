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

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          '~ZkWXGj68/3[yP,u:9)$,U=mQ8FanT)A!+=O8zVYHBp<o;Ciu*#iVJ^O2N_7TE<Y' );
define( 'SECURE_AUTH_KEY',   'XJF,0IoRQD4$8`*/,BZ@0^h{rMWIfIfxak;Ga+9$kID$tKy2ZQ*=&o%AV8TLZYIq' );
define( 'LOGGED_IN_KEY',     'AFbr?:Zv3v!T$]`ArNA3~PpG+kSJe n5J Kh6~f^|`9GW93lfG*+c,/c?obS<;<*' );
define( 'NONCE_KEY',         'McvC(UeqKbeban.M|JY}K8CCv1Bh` @?+L#g_ sW~h.m~f_]Of%pmU._&j*!yvbs' );
define( 'AUTH_SALT',         'Rz6#2=T:3Cr} I*I0w!Viw:3Lu ifp,%5|`+^F7fJ5Q0lx=-WX0EdP*Ei.o;6*LW' );
define( 'SECURE_AUTH_SALT',  'GQ(NM~<O s[b(^)iqlAAW]|xNMR@zi9P?9[7>)$Kep:8Uq)]_pT49LLw2/.( zrz' );
define( 'LOGGED_IN_SALT',    'O!]AoJ{VTlFpxJF/8C6vN=UooE#]ycgAXtNkROl|!UIAs^M@?6w}+y41o1_qpbB#' );
define( 'NONCE_SALT',        ':sO:Nl:ptWx|kK~OsmPcIK$bD?tLcU? `d%t[+KIU?h,)b-@~fF4n;9>^=mQd>^]' );
define( 'WP_CACHE_KEY_SALT', 'X8kHE94A]9Z[N:_(3ruCk`uG9@k1=(J9>SX eD<gV;NOD<Z`)9dv_VY$a-~v%X}K' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
