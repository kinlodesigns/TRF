<?php
# Database Configuration
define( 'DB_NAME', 'wp_therightfit1' );
define( 'DB_USER', 'therightfit1' );
define( 'DB_PASSWORD', 'lkRX493s6cCiWyoUsL9T' );
define( 'DB_HOST', '127.0.0.1:3306' );
define( 'DB_HOST_SLAVE', '127.0.0.1:3306' );
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', 'utf8_unicode_ci');
$table_prefix = 'wp_';
# Security Salts, Keys, Etc
define('AUTH_KEY',         'PpB2^@Fz@FllcikqB4UBHBw!1EtAnJDZ?ciPWf_h~#B$P3n8CjxV+^=Jxi^L5cq=');
define('SECURE_AUTH_KEY',  'nV4yuWSL$De%OiXnPn@KAy55_l_,?1X+awp1fiW2IroqLm4yiOCs?Tv4AnYXNMZX');
define('LOGGED_IN_KEY',    'LxAKE$cn3iDzD9^Zp9mkVLkmlNxf8zlsXo?vi+63%f0Dd1kGrPXgsG.bi?+GaXOe');
define('NONCE_KEY',        '12KtFzb*_u5q,.4Y_?3~tK5=J=+(So9X6sgi@=8e,lJF2@LW7_Hal~rT8P&3TqD1');
define('AUTH_SALT',        'x7#ncz9DfK!ZWCK~tTQ$XEM8(tTHEm?6XD,,ww6-=nI%RFheMBVnaOUiVqdl*6ij');
define('SECURE_AUTH_SALT', 'Wd=@wOx2BDXy2^it%LC&~mkpWRM0J+de%,ubUU#Ggh*KLQEYq$=#7vFfK2Do@_~k');
define('LOGGED_IN_SALT',   '3M9F&ar5U^@zuUDAwCj7P+hGr*$U#=nsy=hI_,_+XcEmu*j2kEzO498d=8cp?cHd');
define('NONCE_SALT',       'J66*#,P5NTQmZ#GVq5sm2Q&OdbkoH&b!,BY^QO1pdy~&YOHCI+u&Za)fgYfRTf$!');
# Localized Language Stuff
define( 'WP_AUTO_UPDATE_CORE', false );
define( 'PWP_NAME', 'therightfit1' );
define( 'FS_METHOD', 'direct' );
define( 'FS_CHMOD_DIR', 0775 );
define( 'FS_CHMOD_FILE', 0664 );
define( 'WPE_APIKEY', 'fba7f10b3bbc6a611d150d0a5f6406398596e492' );
define( 'WPE_CLUSTER_ID', '400643' );
define( 'WPE_CLUSTER_TYPE', 'pod' );
define( 'WPE_ISP', true );
define( 'WPE_BPOD', false );
define( 'WPE_RO_FILESYSTEM', false );
define( 'WPE_LARGEFS_BUCKET', 'largefs.wpengine' );
define( 'WPE_SFTP_PORT', 2222 );
define( 'WPE_SFTP_ENDPOINT', '35.203.109.224' );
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
$wpe_all_domains=array ( 0 => 'therightfit1.wpengine.com', 1 => 'therightfit1.wpenginepowered.com', 2 => 'therightfitbc.org', 3 => 'www.therightfitbc.org', );
$wpe_varnish_servers=array ( 0 => '127.0.0.1', );
$wpe_special_ips=array ( 0 => '34.95.31.107', 1 => 'pod-400643-utility.pod-400643.svc.cluster.local', );
$wpe_netdna_domains=array ( );
$wpe_netdna_domains_secure=array ( );
$wpe_netdna_push_domains=array ( );
$wpe_domain_mappings=array ( );
$memcached_servers=array ( );

define( 'WP_CACHE', TRUE );
define('WPLANG','');
# WP Engine ID
# WP Engine Settings
# That's It. Pencils down
if ( !defined('ABSPATH') )
	define('ABSPATH', __DIR__ . '/');
require_once(ABSPATH . 'wp-settings.php');