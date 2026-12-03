<?php
/** Optional public text pages during maintenance. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Reuse existing assignments; never execute page content to create an exception. */
final class MaintenanceLegal {
 /** Reduce stored markup to safe text formatting, without dynamic rendering.
  * @param string $raw Stored page content.
  * @return string Static formatted text.
  */
 public static function content( string $raw ): string {
  $raw = preg_replace( array( '/<!--.*?-->/s', '~<(script|style)\b[^>]*>.*?</\1>~is' ), '', $raw );
  $allowed = array_fill_keys( array( 'p', 'br', 'strong', 'b', 'em', 'i', 'ul', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'caption', 'pre', 'code', 'hr', 'div', 'span', 'dl', 'dt', 'dd', 's', 'u', 'small', 'sup', 'sub', 'address' ), array() );
  $allowed['a'] = array( 'href' => true, 'title' => true, 'rel' => true );
  $allowed['ol'] = array( 'start' => true, 'reversed' => true );
  $allowed['li'] = array( 'value' => true );
  $allowed['th'] = $allowed['td'] = array( 'colspan' => true, 'rowspan' => true, 'scope' => true );
  $raw = preg_replace( '/\[\/?[a-zA-Z][^\]\r\n]*\]/', '', strip_shortcodes( $raw ) );
  return wp_kses( wpautop( $raw ), $allowed, array( 'http', 'https', 'mailto', 'tel' ) );
 }
 /** Resolve usable pages on the current site only. No content filters or external requests.
  * @return array<string,array{page:\WP_Post,content:string}> Available static pages.
  */
 public static function pages(): array {
  $pages = array(); $checks = new WebsiteChecks();
  foreach ( array( 'privacy', 'imprint' ) as $kind ) {
   $status = $checks->page_status( $kind ); $page = Maintenance::page( $status['id'] );
   if ( ! $page ) { continue; }
   $content = self::content( $page->post_content );
   if ( preg_match( '/[^\s\x{00a0}\x{200b}\x{feff}]/u', html_entity_decode( wp_strip_all_tags( $content ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) ) { $pages[ $kind ] = array( 'page' => $page, 'content' => $content ); }
  }
  return $pages;
 }
 /** Native page URL bypasses permalink rewriting by destination plugins.
  * @param int $id Published page ID.
  * @param bool $preview Keep an authorized administrator in maintenance preview.
  * @return string Public or signed preview page URL.
  */
 public static function url( int $id, bool $preview = false ): string {
  $url = add_query_arg( 'page_id', $id, home_url( '/' ) );
  return $preview && current_user_can( 'manage_options' ) ? wp_nonce_url( add_query_arg( 'se_maintenance_preview', '1', $url ), 'se_maintenance_preview_' . get_current_blog_id() ) : $url;
 }
 /** Accessible text links; own authored maintenance pages link these manually.
  * @param bool $preview Preserve the verified administrator preview context.
  * @return void
  */
 public static function links( bool $preview = false ): void {
  $pages = self::pages(); if ( ! $pages ) { return; }
  echo '<nav class="se-maintenance-legal-nav" aria-label="' . esc_attr__( 'Legal information', 'site-essentials' ) . '">';
  foreach ( $pages as $kind => $item ) { echo '<a href="' . esc_url( self::url( $item['page']->ID, $preview ) ) . '">' . esc_html( 'privacy' === $kind ? __( 'Privacy policy', 'site-essentials' ) : __( 'Imprint', 'site-essentials' ) ) . '</a>'; }
  echo '</nav>';
 }
 /** Serve only a previously validated public page, without theme or content hooks.
  * @param array $item Validated static page.
  * @param bool $preview Preserve the verified administrator preview context.
  * @return void Exits after the public response.
  */
 public static function render( array $item, bool $preview = false ): void {
  Maintenance::prevent_cache(); status_header( 200 ); nocache_headers();
  header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0', true );
  header( 'X-Robots-Tag: noindex, nofollow', true );
  header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ), true );
  wp_enqueue_style( 'se-maintenance', plugins_url( 'assets/maintenance.css', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION );
  echo '<!doctype html><html '; language_attributes(); echo '><head><meta charset="' . esc_attr( get_option( 'blog_charset' ) ) . '"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . esc_html( $item['page']->post_title ) . '</title>';
  wp_print_styles( 'se-maintenance' );
  echo '</head><body class="se-maintenance"><main id="main" class="se-maintenance-content se-maintenance-legal-content"><h1>' . esc_html( $item['page']->post_title ) . '</h1>';
  echo wp_kses_post( self::content( $item['content'] ) ); // Keep the text-only allowlist and an explicit escaped output boundary.
  self::links( $preview );
  echo '<p><a href="' . esc_url( $preview ? Maintenance::preview_url() : home_url( '/' ) ) . '">' . esc_html__( 'Back to the maintenance notice', 'site-essentials' ) . '</a></p></main></body></html>'; exit;
 }
 /** Configure exceptions next to maintenance, with one shared page assignment source. @return void */
 public static function panel(): void {
  $state = Maintenance::state();
  echo '<div class="se-card"><h3>' . esc_html__( 'Public legal pages during maintenance', 'site-essentials' ) . '</h3><label for="se-maintenance-legal"><input id="se-maintenance-legal" type="checkbox" form="se-maintenance-form" name="maintenance_legal" value="1" ' . checked( $state['legal'], true, false ) . '> ' . esc_html__( 'Keep published privacy and imprint pages accessible', 'site-essentials' ) . '</label><p>' . esc_html__( 'Optional exceptions to Site Essentials maintenance, using the existing page assignments from Website checks. These pages return HTTP 200; other visitors still receive the maintenance response. No assessment of legal compliance is made.', 'site-essentials' ) . '</p><div data-se-maintenance-legal-only' . ( $state['legal'] ? '' : ' hidden' ) . '><p>' . esc_html__( 'Only published pages without a password and with stored text are available. Text formatting and links are retained in a reduced view with a system font. Theme layouts, builder rendering, shortcodes and embedded services are not executed. Check that the complete text is present.', 'site-essentials' ) . '</p><p>' . esc_html__( 'The built-in notice adds the available links automatically. On your own maintenance page, add the public links below yourself. Save maintenance settings before using the preview. The choice remains local and is excluded from configuration exports.', 'site-essentials' ) . '</p>';
  $pages = self::pages();
  foreach ( array( 'privacy', 'imprint' ) as $kind ) {
   $label = 'privacy' === $kind ? __( 'Privacy policy', 'site-essentials' ) : __( 'Imprint', 'site-essentials' );
   echo '<h4>' . esc_html( $label ) . '</h4>';
   if ( ! isset( $pages[ $kind ] ) ) { echo '<p>' . esc_html__( 'Not exempt: no suitable published page with static text is available. Review its assignment, publication, password and content.', 'site-essentials' ) . '</p>'; continue; }
   $url = self::url( $pages[ $kind ]['page']->ID );
   echo '<p>' . esc_html__( 'Exempt when this option and Site Essentials maintenance are active.', 'site-essentials' ) . '</p><label for="se-legal-url-' . esc_attr( $kind ) . '">' . esc_html__( 'Public link', 'site-essentials' ) . '</label><input id="se-legal-url-' . esc_attr( $kind ) . '" class="se-maintenance-legal-url" type="url" readonly value="' . esc_attr( $url ) . '"><p><a class="button" target="_blank" rel="noopener" href="' . esc_url( wp_nonce_url( add_query_arg( 'se_maintenance_preview', '1', $url ), 'se_maintenance_preview_' . get_current_blog_id() ) ) . '">' . esc_html__( 'Preview saved exception', 'site-essentials' ) . '</a></p>';
  }
  echo '<p><a href="' . esc_url( admin_url( 'options-general.php?page=site-essentials#se-checks' ) ) . '">' . esc_html__( 'Review page assignments in Website checks', 'site-essentials' ) . '</a></p></div><p><button form="se-maintenance-form" class="button" name="operation" value="save">' . esc_html__( 'Save maintenance mode', 'site-essentials' ) . '</button></p></div>';
 }
}
