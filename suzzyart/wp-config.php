<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'suzzyart_local');

/** MySQL database username */
define('DB_USER', 'root');

/** MySQL database password */
define('DB_PASSWORD', '');

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'kbecwvgwn149e5jq7fdzlgrq5iim5qgwg5zevjsgotqoftpk00mus3qlejlat8cp');
define('SECURE_AUTH_KEY',  'e4u7mwkd7utus6mixhhanvrrrcl9ak9qijb5jeiud1rgf9lrtkngwhxdeqcvfsfl');
define('LOGGED_IN_KEY',    'ybksncz8xumqienb1vygishxd9enkrkup6t41dbnfnmuvqkn9azic5njcrypykk8');
define('NONCE_KEY',        'uolnnbn5uytpubfqyxufttkyj2jthg8zva0bh3bdnp5biwbp4rlgplwdcrqqlnov');
define('AUTH_SALT',        '3sezy7w3moa5qemnyvccckndcqgtgeasnyd5q18rj34tfnjhmqpyjtsxbgygwrcw');
define('SECURE_AUTH_SALT', 'd1hgojsyff4blhhb4a02tcgx7uskkwcs2t4mnb8cmlsxxurwcquqnhim6q5rdtqv');
define('LOGGED_IN_SALT',   'a1l6ftcs9mvgrdfpwc5x5ddeyw2z1dhyreetqufgnljq0pqa5dqly5ug6ldhgk4x');
define('NONCE_SALT',       'vdjmgrkq1jlkvpoys0zfs3dbl7aucopqs8joz5sucmzhq79pbig3tf9xxbicpidd');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp7x_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);
define('WP_ENVIRONMENT_TYPE', 'local');
@ini_set( 'display_errors', 0 ); // XAMPP shows PHP warnings on the page by default; a live host hides them.
define( 'WP_MEMORY_LIMIT', '128M' );

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');

# Disables all core updates. Added by SiteGround Autoupdate:
define( 'WP_AUTO_UPDATE_CORE', false );

// @include_once('/var/lib/sec/wp-settings.php'); // SiteGround-only, disabled for local // Added by SiteGround WordPress management system

