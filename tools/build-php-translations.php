<?php
/** Build native PHP translation resources from existing MO files using WordPress. */
if ( 'cli' !== PHP_SAPI ) { exit; }
$core = isset( $argv[1] ) ? realpath( $argv[1] ) : false;
if ( ! $core || ! is_file( $core . '/wp-includes/l10n/class-wp-translation-file.php' ) ) { fwrite( STDERR, "Usage: php tools/build-php-translations.php /path/to/wordpress\n" ); exit( 1 ); }
foreach ( array( 'class-wp-translation-file.php', 'class-wp-translation-file-mo.php', 'class-wp-translation-file-php.php' ) as $class ) { require_once $core . '/wp-includes/l10n/' . $class; }
foreach ( glob( dirname( __DIR__ ) . '/languages/*.mo' ) as $file ) {
 $contents = WP_Translation_File::transform( $file, 'php' );
 if ( ! is_string( $contents ) || false === file_put_contents( substr( $file, 0, -3 ) . '.l10n.php', $contents ) ) { fwrite( STDERR, "Translation conversion failed.\n" ); exit( 1 ); }
}
