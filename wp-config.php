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
define( 'DB_NAME', 'u925314685_4lKHr' );

/** Database username */
define( 'DB_USER', 'u925314685_iGalw' );

/** Database password */
/**define( 'DB_PASSWORD', 'zIRUIoAr68' ); updated on 2025-08-04 by Nik B. */
define( 'DB_PASSWORD', 'Ekzaa2016!' );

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
define( 'AUTH_KEY',          '{^Opb/;H$p/yCG4T;:iR^6&=Q~(*7x%R(%^lW+#%vsFUexW`WvQC^bo3MyhDMX7i' );
define( 'SECURE_AUTH_KEY',   '3BPBF)%>w;ZE4omaT53oERX#9xlEwGJ}ECDDj:XSo7M^_LP1:IJe2>Lk0C,-8+7.' );
define( 'LOGGED_IN_KEY',     'BzxCERK#XzkoZ4gxrM8ipN0;U+/7*E3c& Ui.k7tW:3wJ^]:KQN{ccr>W[excXJc' );
define( 'NONCE_KEY',         'szX8q-apc Hs7h]or3.GI(N?CHGq5DH(.k-T} jTNpnLdGnZT{fknIVYd{j<*wgX' );
define( 'AUTH_SALT',         '+8lG=*1=Tji}eq^Is`lT#j]OfA9i/DX8eHd+vUWos|>5aR^+aLjeZ:>CZa_]|%U8' );
define( 'SECURE_AUTH_SALT',  'C~^[Z31`)>Wqw7uV0{NE0_A:LFV75Uual%9~y2+?Lf-<UITtO.#3t^ED?bra}4[<' );
define( 'LOGGED_IN_SALT',    'Az@=L)Lo`8@- k%]@Xj}%Qr1u?k_8/_S,PcFRVfex1>Ea~d+|AX^K: ?%vLA+JjS' );
define( 'NONCE_SALT',        ';Vdr a#(fLe2Colt7*N,=+~=n{YP)]0[2z,YX|(hw7/NPGNX8J%mvsbviRQ9+G(7' );
define( 'WP_CACHE_KEY_SALT', 'm[ IVmL}-m@BLk0I~zqG#rzv!9k([XRE F[+A;e}nmU*::7]z8tLsjOb+NNRoPLx' );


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
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/**
	2026-12-05
	Added by Nik Bournelis to enable debugging of WordPress errors
*/
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
