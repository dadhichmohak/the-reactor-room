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
define( 'DB_NAME', 'blog' );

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
define( 'AUTH_KEY',         'Oq!sd$n8:HiQmOVINw^H+q~D#Yv>/;;1`Z|&g}3.<H0LC/qsiwOtg_P-F61?F+wi' );
define( 'SECURE_AUTH_KEY',  'z(rz,EpqFuj6+.Z_6RER#xZ`1y-]w/ B2b?29/j!J?3/ZvSM9ln5mm;69)5LtCBE' );
define( 'LOGGED_IN_KEY',    'lE|S})wkza1:PA|$~@e%7Y:9rO7vW4<O$]/=.mZ-e1uy-E,O]36MPW6(6&*L)G|;' );
define( 'NONCE_KEY',        ', }`c_5i~/.uoG@Gy/uX2UltAY0,&u$ (N]X0{po/h{ad7Ouc-w,.Dx$b}px:PyF' );
define( 'AUTH_SALT',        '&U?}Fl 4^sB=KVALAym{X03RdnaHIzrY_wtOJ<T5^kF-s65{S >8xC1xVb$-Ix+d' );
define( 'SECURE_AUTH_SALT', '7_`DRZz$Bg.2BA7?fL;b*zdl9$t^/?=}=>)5r>]0c*e<3V@rmnu<=M:|]MoqMKK@' );
define( 'LOGGED_IN_SALT',   'vb*O-OKSW8x|TwP[RT{&8nIc6*EM<%NO B& +bnzm9s&.ASeQkkrMB:ZKto,%hl:' );
define( 'NONCE_SALT',       'L{Ut),^68]Ir gSatxCy8uBJ^Eyd@/vmHk[^tT`K!y$hYtECz)A>x-<O;@(dWE}@' );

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
