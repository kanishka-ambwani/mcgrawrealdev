<?php

/** WP 2FA plugin data encryption key. For more information please visit melapress.com */
define( 'WP2FA_ENCRYPT_KEY', 'SypEwSx1qoQV0gOWhKmKVg==' );

# Database Configuration
define( 'DB_NAME', 'local' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', 'root' );
define( 'DB_HOST', 'localhost' );
define( 'DB_HOST_SLAVE', '127.0.0.1:3306' );
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', 'utf8_unicode_ci');
$table_prefix = 'wp_';

# Security Salts, Keys, Etc
define('AUTH_KEY',         's5)1xShT7pi~9l=*Wm8i?)A#5^soa+kAv%?KYkGawu7p1(2hfM(C%ky*w_udYyI*');
define('SECURE_AUTH_KEY',  '%.Oft2926P4s&pWv#ZP8$rK%L2CAOZ@ZDBVJIsZRZ!SZDCRt)L_O~eIq$l0~gg^v');
define('LOGGED_IN_KEY',    '*DozjeQK+m7No670mPplGEN=yIr_8qk0%ZkgDPqEasKFn0KnNtqIm3mWf5!CxRIT');
define('NONCE_KEY',        'qc2vNBebz7XuPhKnVQ3Au9,K-zAn=h1%=V%zKgsF(ch?rwQYTXd3$z0J8q#Gn@JF');
define('AUTH_SALT',        'GAI+pee$Aq-OW?^?5qGeSooG@8%0^TAoHRx@F5dnAgKGg$ar5#,G1v^GzsV*!t-Q');
define('SECURE_AUTH_SALT', 'UMTt=1Iuo)H~M7ij3pwprQ#7rccTC~__beCBX_i5wh@M8IGTcNqP=)5If=g!ivOY');
define('LOGGED_IN_SALT',   '(03@%E@lEbGV!4ix@..Z$*5y91w_31^?.+ZptKQ%gzBMdQ8(mJf7S0ACyrkq.3(@');
define('NONCE_SALT',       '5g6(0fed8UhtjuqO@9OaLX.%?YpQ#1)cD)6GONQijxKatc&aY&G37qeAmW49QtbN');


# Localized Language Stuff

define( 'WP_CACHE', TRUE );

define( 'WP_AUTO_UPDATE_CORE', false );

define( 'PWP_NAME', 'mcgrawrealdev' );

define( 'FS_METHOD', 'direct' );

define( 'FS_CHMOD_DIR', 0775 );

define( 'FS_CHMOD_FILE', 0664 );

define( 'WPE_APIKEY', '5013830e8bb5b5d74e8ff0bd19beee61cc248749' );

define( 'WPE_CLUSTER_ID', '405589' );

define( 'WPE_CLUSTER_TYPE', 'pod' );

define( 'WPE_ISP', true );

define( 'WPE_BPOD', false );

define( 'WPE_RO_FILESYSTEM', false );

define( 'WPE_LARGEFS_BUCKET', 'largefs.wpengine' );

define( 'WPE_SFTP_PORT', 2222 );

define( 'WPE_SFTP_ENDPOINT', '34.75.52.122' );

define( 'WPE_LBMASTER_IP', '' );

define( 'WPE_CDN_DISABLE_ALLOWED', true );

define( 'DISALLOW_FILE_MODS', FALSE );

define( 'DISALLOW_FILE_EDIT', FALSE );

define( 'DISABLE_WP_CRON', false );

define( 'WPE_FORCE_SSL_LOGIN', false );

define( 'FORCE_SSL_LOGIN', false );

/*SSLSTART*/ if ( isset($_SERVER['HTTP_X_WPE_SSL']) && $_SERVER['HTTP_X_WPE_SSL'] ) $_SERVER['HTTPS'] = 'on'; /*SSLEND*/

define( 'WPE_EXTERNAL_URL', false );

define( 'WP_POST_REVISIONS', FALSE );

define( 'WPE_WHITELABEL', 'wpengine' );

define( 'WP_TURN_OFF_ADMIN_BAR', false );

define( 'WPE_BETA_TESTER', false );

umask(0002);

$wpe_cdn_uris=array ( );

$wpe_no_cdn_uris=array ( );

$wpe_content_regexs=array ( );

$wpe_all_domains=array ( 0 => 'mcgrawrealdev.wpengine.com', 1 => 'mcgrawrealdev.wpenginepowered.com', );

$wpe_varnish_servers=array ( 0 => '127.0.0.1', );

$wpe_special_ips=array ( 0 => '34.138.162.120', 1 => 'pod-405589-utility.pod-405589.svc.cluster.local', );

$wpe_netdna_domains=array ( );

$wpe_netdna_domains_secure=array ( );

$wpe_netdna_push_domains=array ( );

$wpe_domain_mappings=array ( );

$memcached_servers=array ( 'default' =>  array ( 0 => 'unix:///tmp/memcached.sock', ), );
define('WPLANG','');

# WP Engine ID


# WP Engine Settings






# That's It. Pencils down
if ( !defined('ABSPATH') )
	define('ABSPATH', __DIR__ . '/');
require_once(ABSPATH . 'wp-settings.php');
