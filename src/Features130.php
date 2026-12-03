<?php
/** Focused core and export integrations. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Controls native random redirects and annotates the native export screen. */
final class Features130 {
 const STATE = 'site_essentials_random_state';
 /** Register before core initializes rewrite rules; older WordPress ignores the filter.
  * @return void
  */
 public static function boot(): void {
  add_filter( 'wp_enable_random_content_redirect', array( self::class, 'random' ) );
  add_action( 'wp_loaded', array( self::class, 'rewrites' ), 99 );
  add_action( 'login_enqueue_scripts', array( self::class, 'login_icon' ) );
  add_action( 'admin_enqueue_scripts', array( self::class, 'assets' ) );
 }
 /** Preserve other providers’ restrictions when the SE restriction is off.
  * @param bool $enabled Existing core/provider decision.
  * @return bool Whether random redirects remain enabled.
  */
 public static function random( bool $enabled ): bool { return $enabled && ! Settings::get( 'disable_random' ); }
 /** Rebuild once per effective transition, including the first core upgrade to 7.2.
  * The small site-local marker is a cache, not portable configuration.
  * @return void
  */
 public static function rewrites(): void {
  if ( ! function_exists( 'wp_is_random_content_redirect_enabled' ) ) { return; }
  $state = wp_is_random_content_redirect_enabled() ? 'enabled' : 'disabled';
  if ( get_option( self::STATE ) === $state ) { return; }
  update_option( self::STATE, $state, true );
  if ( get_option( self::STATE ) === $state ) { flush_rewrite_rules( false ); }
 }
 /** Restore core rules on deactivation; network sites rebuild lazily on their next request.
  * @param bool $network_wide Whether the plugin is being deactivated network-wide.
  * @return void
  */
 public static function deactivate( bool $network_wide = false ): void {
  remove_filter( 'wp_enable_random_content_redirect', array( self::class, 'random' ) );
  if ( ! function_exists( 'wp_is_random_content_redirect_enabled' ) ) { return; }
  if ( $network_wide && is_multisite() ) {
   $offset = 0;
   do {
    $sites = get_sites( array( 'fields' => 'ids', 'network_id' => get_current_network_id(), 'number' => 100, 'offset' => $offset ) );
    foreach ( $sites as $site ) { switch_to_blog( (int) $site ); delete_option( self::STATE ); delete_option( 'rewrite_rules' ); restore_current_blog(); }
    $offset += 100;
   } while ( count( $sites ) === 100 );
  } else { delete_option( self::STATE ); flush_rewrite_rules( false ); }
 }
 /** Detect core's detailed translation UI even outside the admin bootstrap.
  * @return bool Whether the native detailed list is available.
  */
 public static function native_translations(): bool {
  return function_exists( 'wp_get_translation_update_data' ) || version_compare( $GLOBALS['wp_version'], '7.2-RC1', '>=' );
 }
 /** Load export annotations only on the native screen with export permission.
  * @param string $hook Native screen suffix.
  * @return void
  */
 public static function assets( string $hook ): void {
  self::theme_assets( $hook );
  if ( 'export.php' !== $hook || is_network_admin() || ! current_user_can( 'export' ) || ! Settings::get( 'export_type_keys' ) ) { return; }
  wp_enqueue_script( 'se-export-keys', plugins_url( 'assets/export-keys.js', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION, true );
  $types = array();
  foreach ( get_post_types( array( 'can_export' => true ) ) as $type ) {
   // Native per-type counts are cached and invalidated by core when content changes.
   $counts = (array) wp_count_posts( $type ); unset( $counts['auto-draft'] );
   $total = array_sum( $counts );
   /* translators: %s: Number of items of this content type before export filters. */
   $types[ $type ] = sprintf( _n( '%s item', '%s items', $total, 'site-essentials' ), number_format_i18n( $total ) );
  }
  wp_localize_script( 'se-export-keys', 'seExportKeys', array( 'types' => $types, 'hint' => __( 'Total for this content type before export filters; related media may also be exported.', 'site-essentials' ) ) );
 }
 /** Mark only the active child and its registered parent on the site Themes screen.
  * @param string $hook Native screen suffix.
  * @return void
  */
 private static function theme_assets( string $hook ): void {
  if ( 'themes.php' !== $hook || is_network_admin() || ! current_user_can( 'switch_themes' ) || ! Settings::get( 'theme_relationships' ) ) { return; }
  $child = wp_get_theme(); $parent = $child->parent();
  if ( ! $parent || $child->errors() || $parent->errors() ) { return; }
  wp_enqueue_style( 'se-theme-relationships', plugins_url( 'assets/theme-relationships.css', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION );
  wp_enqueue_script( 'se-theme-relationships', plugins_url( 'assets/theme-relationships.js', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION, true );
  wp_localize_script( 'se-theme-relationships', 'seThemeRelationships', array( 'themes' => array(
   /* translators: %s: Registered parent theme name. */
   $child->get_stylesheet() => array( 'title' => __( 'Active child theme', 'site-essentials' ), 'detail' => sprintf( __( 'Uses %s as its parent theme.', 'site-essentials' ), $parent->get( 'Name' ) ) ),
   /* translators: %s: Active child theme name. */
   $parent->get_stylesheet() => array( 'title' => __( 'Required parent theme', 'site-essentials' ), 'detail' => sprintf( __( 'Required by %s. Cannot be deleted here while this child theme is active.', 'site-essentials' ), $child->get( 'Name' ) ) ),
  ) ) );
 }

 /** Replace only the native login image, retaining the site's independent text/link choices.
  * @return void
  */
 public static function login_icon(): void {
  if ( ! Settings::get( 'login_site_icon' ) ) { return; }
  $url = esc_url_raw( get_site_icon_url( 192 ) );
  if ( ! $url ) { return; }
  wp_add_inline_style( 'login', '#login h1 a,.login .wp-login-logo a{background-image:url(' . wp_json_encode( $url ) . ');background-size:contain;background-position:center;width:84px;height:84px;}' );
 }

}
