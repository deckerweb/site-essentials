<?php
/** Site-selected dashboard content lists. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Presents published counts without exposing content outside the user’s list permissions. */
final class ContentOverview {
 /** Register dashboard-only callbacks. @return void */
 public function boot(): void {
  add_action( 'wp_dashboard_setup', array( $this, 'register' ) );
  add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
 }
 /** Find types with a normal native management list, without inferring builder subtypes.
  * @return array<string,\WP_Post_Type> Eligible registered objects.
  */
 public static function types(): array {
  return array_filter( get_post_types( array( 'show_ui' => true ), 'objects' ), static fn( $type ): bool => (bool) $type->show_in_menu && 'attachment' !== $type->name && ( ! $type->_builtin || in_array( $type->name, array( 'post', 'page' ), true ) ) );
 }
 /** Build permitted groups in configured order, deduplicating across groups.
  * @return array<string,array<string,array{label:string,count:int,url:string}>> Visible rows.
  */
 public static function rows(): array {
  $groups = array(); $seen = array(); $types = self::types();
  foreach ( array( 'content_widget_types', 'content_widget_templates' ) as $key ) {
   foreach ( Settings::get( $key ) as $name ) {
    if ( isset( $seen[ $name ] ) || ! isset( $types[ $name ] ) ) { continue; }
    $type = $types[ $name ];
    if ( ! current_user_can( $type->cap->edit_posts ) || ( 'post' === $name && Settings::get( 'blog_admin' ) ) ) { continue; }
    $seen[ $name ] = true; $args = array( 'post_type' => $name, 'post_status' => 'publish' );
    if ( current_user_can( $type->cap->edit_others_posts ) ) { $count = (int) ( wp_count_posts( $name, 'readable' )->publish ?? 0 ); }
    else { $args['author'] = get_current_user_id(); $count = (int) count_user_posts( get_current_user_id(), $name, true ); }
    $groups[ $key ][ $name ] = array( 'label' => $type->labels->name, 'count' => $count, 'url' => add_query_arg( $args, admin_url( 'edit.php' ) ) );
   }
  }
  return $groups;
 }
 /** Add one independently movable native widget when it has permitted entries. @return void */
 public function register(): void {
  if ( is_network_admin() || ! Settings::get( 'content_widget' ) || ! self::rows() ) { return; }
  wp_add_dashboard_widget( 'se_content_overview', __( 'Content at a glance', 'site-essentials' ), array( $this, 'render' ) );
 }
 /** Output accessible linked counts and technical keys; do not count drafts or private content.
  * @return void
  */
 public function render(): void {
  if ( ! Settings::get( 'content_widget' ) ) { return; }
  $titles = array( 'content_widget_types' => _x( 'Content', 'content overview group', 'site-essentials' ), 'content_widget_templates' => __( 'Templates', 'site-essentials' ) );
  foreach ( self::rows() as $key => $rows ) {
   echo '<section class="se-content-group"><h3>' . esc_html( $titles[ $key ] ) . '</h3><ul>';
   foreach ( $rows as $name => $row ) { echo '<li><a href="' . esc_url( $row['url'] ) . '"><strong>' . esc_html( number_format_i18n( $row['count'] ) ) . '</strong><span>' . esc_html( $row['label'] ) . ' <code>' . esc_html( $name ) . '</code></span></a></li>'; }
   echo '</ul></section>';
  }
  echo '<p class="description">' . esc_html__( 'Published items only. Counts and links follow your content permissions.', 'site-essentials' ) . '</p>';
  if ( current_user_can( 'manage_options' ) ) { echo '<p><a href="' . esc_url( admin_url( 'options-general.php?page=site-essentials#se-dashboard' ) ) . '">' . esc_html__( 'Configure content overview', 'site-essentials' ) . '</a></p>'; }
 }
 /** Scope styles to the dashboard when this widget is available.
  * @param string $hook Native screen suffix.
  * @return void
  */
 public function assets( string $hook ): void {
  if ( 'index.php' === $hook && ! is_network_admin() && Settings::get( 'content_widget' ) && self::rows() ) { wp_enqueue_style( 'se-content-overview', plugins_url( 'assets/content-overview.css', SITE_ESSENTIALS_FILE ), array( 'dashboard' ), SITE_ESSENTIALS_ASSET_VERSION ); }
 }
}
