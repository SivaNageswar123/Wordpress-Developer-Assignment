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
define( 'AUTH_KEY',          '?i~[z~pD!w,_B=Y6-?J&<rr.-Va#*zut,jW ~g$Dp9@GvL a*}JLH0E~@CEn):}B' );
define( 'SECURE_AUTH_KEY',   '572RW9>M/wdnGaw<.Ah%kmov:fmQO%.TuL(Jc3O{Kk`#1|F(m]+%WU-/bJ&Ou,!K' );
define( 'LOGGED_IN_KEY',     'K<Sm-eQ&eX~8:ivhPnzUT{f}2XX 3GZP|CLKP]3u#?eR~g<`pkTTmjnpr7GW#kQ<' );
define( 'NONCE_KEY',         '=K#4;yDgEygk2zY]Arix+D,[TRvjy[ah^MT>&7HtTh30IStLU%i6A^f68 DIy{eG' );
define( 'AUTH_SALT',         '*W!!>u1_K:L>(P1&9$Z}Up :<AQ,Lk~(kn8H6>vs}IkHuvvok;rDrQpv;5/T*X.e' );
define( 'SECURE_AUTH_SALT',  'c`ORH%Rb1cD:9&V<m*($?Xdoo(V9-a|X,&]ETjBpkM:hVrG&lp*lX)bw*Ym^sMP4' );
define( 'LOGGED_IN_SALT',    '&`?%+cWu*F(vRIO#cXlG-tm[hqwl:c)>GDhXqzFA?9eBk}*XQ>hN`K7QvJCfFfrU' );
define( 'NONCE_SALT',        'I,]t$SYE,]>Hk6+3/.NKF`;Q3~Si$K+QQ;l9NTPX/lt%g)`TwuBu~m(6M73E-T<W' );
define( 'WP_CACHE_KEY_SALT', 'w}:bGIz2X8;A1d=b.iKGj-q=;$1EX,%C9^aovYUI%H7b9E-[,lBm]7gh*-n{#=*Z' );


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
