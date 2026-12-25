<?php

define( 'DB_NAME', 'pcpmiilamteng' );     // Ganti kalau nama database-nya beda
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );              // Kosongkan untuk XAMPP/Laragon
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// Kunci keamanan — bisa digenerate ulang di https://api.wordpress.org/secret-key/1.1/salt/
define('AUTH_KEY',         'ganti-ini-dengan-key');
define('SECURE_AUTH_KEY',  'ganti-ini-dengan-key');
define('LOGGED_IN_KEY',    'ganti-ini-dengan-key');
define('NONCE_KEY',        'ganti-ini-dengan-key');
define('AUTH_SALT',        'ganti-ini-dengan-key');
define('SECURE_AUTH_SALT', 'ganti-ini-dengan-key');
define('LOGGED_IN_SALT',   'ganti-ini-dengan-key');
define('NONCE_SALT',       'ganti-ini-dengan-key');

$table_prefix = 'wp_';   // Biarkan default, kecuali kamu tahu prefix-nya beda

define( 'WP_DEBUG', false );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
