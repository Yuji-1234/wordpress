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
define( 'AUTH_KEY',         'eypnAFRuSnKD7nki`,x?O%N,v?,Q({:4L#<coBlz|~!G]GifWPzpD~uDx#>,5hi+' );
define( 'SECURE_AUTH_KEY',  'f9sYpWrAG~uVSoN[ pm:uA9;>+kWs Ay#OK2tvy~3yq(Ptlfs&_70+,jnL(|K; v' );
define( 'LOGGED_IN_KEY',    '_:ZAc .Wh{c=#5{KT<U.NyAc q%EowN?gXjf%GCP2T|+-pJ5omS;~EE5otu2<jyZ' );
define( 'NONCE_KEY',        'EZ},,r[>Iz.Q<9HYVwTrdrBc^j,kgzm$t(<eKa5:Z_?.MKAdT:gm,S8s|T6ksD-I' );
define( 'AUTH_SALT',        '+d1|dGI*|oQ+@un[&AhF^+Pl:*gp.q^E+r7.}pQHh.v<D6QLF)J3odQd=*F2G5f_' );
define( 'SECURE_AUTH_SALT', 'JSDu9GFQol,)[+e$gI{t?[f0R*&=+yk4*7xsuSbq%@m&#zTojaA=fghE1X}t7[ej' );
define( 'LOGGED_IN_SALT',   'X%T^W[5_wIRxAZFgImXj<d28nM4sh d+`BMdfV+TI$)o,Y$I;?bxn/^;clP{1d,Z' );
define( 'NONCE_SALT',       '19fpi6;<c HXC@)B6&<(pZr!ChI2?|tiV>bY$;Su:5,vGbP|&p:Y}ub)k}buv=^U' );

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
