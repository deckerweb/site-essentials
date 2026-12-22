<?php
/** Explicit, bounded migration of existing local avatar assignments. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Reviews each source/target pair without changing source metadata or files. */
final class AvatarTakeover140 {
 /** Register an administrator-only screen and POST action.
  * @return void */
 public function boot(): void {
  add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
  add_action( 'admin_menu', array( $this, 'menu' ) );
  add_action( 'admin_post_se_avatar_takeover', array( $this, 'save' ) );
 }
 /** Load only the existing administration styles on the avatar review screen.
  *
  * @param string $hook Native screen suffix.
  * @return void
  */
 public function assets( string $hook ): void {
  if ( 'admin_page_se-avatar-takeover' !== $hook ) { return; }
  wp_enqueue_style( 'site-essentials-admin', plugins_url( 'assets/admin.css', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION );
  wp_enqueue_script( 'site-essentials-dialogs', plugins_url( 'assets/dialogs.js', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION, true );
 }
 /** Keep the review reachable from the existing takeover screen.
  * @return void */
 public function menu(): void { add_submenu_page( null, __( 'Review One User Avatar assignments', 'site-essentials' ), 'Site Essentials', 'manage_options', 'se-avatar-takeover', array( $this, 'page' ) ); }
 /** Read the site-specific source key used by One User Avatar.
  *
  * @param int $user User ID.
  * @return int Valid attachment ID, or zero.
  */
 public static function source( int $user ): int {
  global $wpdb;
  $raw = get_user_meta( $user, $wpdb->get_blog_prefix( get_current_blog_id() ) . 'user_avatar', true );
  return ( is_int( $raw ) || ( is_string( $raw ) && ctype_digit( $raw ) ) ) && (int) $raw > 0 ? (int) $raw : 0;
 }
 /** Read a numeric source default without coercing malformed data. @return int */
 public static function default_source(): int {
  $raw = get_option( 'avatar_default_wp_user_avatar', null );
  return ( is_int( $raw ) || ( is_string( $raw ) && ctype_digit( $raw ) ) ) && (int) $raw > 0 ? (int) $raw : 0;
 }
 /** Bind review to source, target, website and user.
  *
  * @param int $user User ID.
  * @return string Fingerprint.
  */
 public static function revision( int $user ): string { return hash( 'sha256', wp_json_encode( array( get_current_blog_id(), $user, self::source( $user ), get_user_meta( $user, Avatars::key(), true ) ) ) ); }
 /** Require site membership, object rights and a real supported local image.
  *
  * @param int $user Target user.
  * @param int $image Source attachment.
  * @return bool
  */
 private static function allowed( int $user, int $image ): bool {
  return current_user_can( 'edit_user', $user ) && ( ! is_multisite() || is_user_member_of_blog( $user ) ) && $image > 0 && current_user_can( 'read_post', $image ) && '' !== DefaultAvatar::image( $image ) && wp_attachment_is_image( $image ) && in_array( get_post_mime_type( $image ), array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif' ), true );
 }
 /** Render at most fifty site members with explicit per-user conflict choices.
  * @return void */
 public function page(): void {
  if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'list_users' ) || is_network_admin() ) { wp_die( esc_html__( 'Permission denied.', 'site-essentials' ), '', array( 'response' => 403 ) ); }
  $page = (int) ( filter_input( INPUT_GET, 'se_page', FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1, 'max_range' => 100000 ) ) ) ?: 1 );
  $users = get_users( array( 'blog_id' => get_current_blog_id(), 'number' => 50, 'offset' => ( $page - 1 ) * 50, 'orderby' => 'ID', 'order' => 'ASC' ) );
  echo '<div class="wrap se-root">'; ( new Admin() )->header();
  echo '<h2>' . esc_html__( 'Review One User Avatar assignments', 'site-essentials' ) . '</h2><p>' . esc_html__( 'Only explicitly selected image assignments are copied. Source data, images and other users remain unchanged. Review this site’s members page by page. Enable local avatars separately after checking the result.', 'site-essentials' ) . '</p><p><a href="' . esc_url( admin_url( 'admin.php?page=site-essentials-takeover' ) ) . '">' . esc_html__( 'Back to settings takeover', 'site-essentials' ) . '</a></p>';
  if ( filter_input( INPUT_GET, 'se_avatar_saved', FILTER_VALIDATE_BOOLEAN ) ) { echo '<div class="notice notice-success"><p>' . esc_html__( 'Selected avatar assignments saved.', 'site-essentials' ) . '</p></div>'; }
  echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="se_avatar_takeover">'; wp_nonce_field( 'se_avatar_takeover_' . get_current_blog_id() );
  $default = self::default_source();
  if ( $default && '' !== DefaultAvatar::image( $default ) && current_user_can( 'read_post', $default ) ) {
   $token = hash( 'sha256', wp_json_encode( array( $default, get_option( DefaultAvatar::OPTION, 0 ) ) ) );
   echo '<p><label><input type="checkbox" name="default_image" value="' . esc_attr( $token ) . '"> ' . esc_html__( 'Copy the source default image, replacing the current SE default image', 'site-essentials' ) . ' (' . esc_html( $default . ' / ' . DefaultAvatar::saved()['image'] ) . ')</label></p>';
  }
  echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'User', 'site-essentials' ) . '</th><th>' . esc_html__( 'Source image ID / current SE image ID', 'site-essentials' ) . '</th><th>' . esc_html__( 'Take over selected settings', 'site-essentials' ) . '</th></tr></thead><tbody>';
  foreach ( $users as $user ) {
   $image = self::source( $user->ID ); if ( ! $image ) { continue; }
   echo '<tr><th scope="row">' . esc_html( $user->display_name . ' (#' . $user->ID . ')' ) . '</th><td>' . esc_html( $image . ' / ' . absint( get_user_meta( $user->ID, Avatars::key(), true ) ) ) . '</td><td>';
   if ( self::allowed( $user->ID, $image ) ) { echo '<label><input type="checkbox" name="users[' . esc_attr( $user->ID ) . ']" value="' . esc_attr( self::revision( $user->ID ) ) . '"> ' . esc_html__( 'Copy this assignment, replacing the current SE assignment', 'site-essentials' ) . '</label>'; }
   else { echo esc_html__( 'Unavailable image or insufficient object permissions; not offered.', 'site-essentials' ); }
   echo '</td></tr>';
  }
  echo '</tbody></table><p><label><input type="checkbox" name="confirm" value="1" required> ' . esc_html__( 'I reviewed the selected assignments and replacements.', 'site-essentials' ) . '</label></p>'; submit_button( __( 'Copy selected avatar assignments', 'site-essentials' ) ); echo '</form><p>';
  if ( $page > 1 ) { echo '<a href="' . esc_url( add_query_arg( 'se_page', $page - 1 ) ) . '">' . esc_html__( 'Previous', 'site-essentials' ) . '</a> '; }
  if ( 50 === count( $users ) ) { echo '<a href="' . esc_url( add_query_arg( 'se_page', $page + 1 ) ) . '">' . esc_html__( 'Next', 'site-essentials' ) . '</a>'; }
  echo '</p>'; ( new Admin() )->footer( false ); echo '</div>';
 }
 /** Recheck all selected rows before writing; restore earlier rows if a write fails.
  * @return never */
 public function save(): never {
  if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'list_users' ) || is_network_admin() || 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) && is_string( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) { wp_die( esc_html__( 'Permission denied.', 'site-essentials' ), '', array( 'response' => 403 ) ); }
  check_admin_referer( 'se_avatar_takeover_' . get_current_blog_id() ); WriteLock::require_lock();
  $rows = isset( $_POST['users'] ) && is_array( $_POST['users'] ) ? map_deep( wp_unslash( $_POST['users'] ), 'sanitize_text_field' ) : array();
  if ( '1' !== ( isset( $_POST['confirm'] ) && is_string( $_POST['confirm'] ) ? sanitize_text_field( wp_unslash( $_POST['confirm'] ) ) : '' ) || ! is_array( $rows ) || count( $rows ) > 50 ) { wp_die( esc_html__( 'Invalid selection.', 'site-essentials' ), '', array( 'response' => 400 ) ); }
  $default_revision = isset( $_POST['default_image'] ) && is_string( $_POST['default_image'] ) ? sanitize_text_field( wp_unslash( $_POST['default_image'] ) ) : '';
  $default = self::default_source(); $old_default = get_option( DefaultAvatar::OPTION, 0 );
  if ( '' !== $default_revision && ( ! is_string( $default_revision ) || ! hash_equals( hash( 'sha256', wp_json_encode( array( $default, $old_default ) ) ), wp_unslash( $default_revision ) ) || '' === DefaultAvatar::image( $default ) || ! current_user_can( 'read_post', $default ) ) ) { wp_die( esc_html__( 'Source or target changed. Review the assignments again.', 'site-essentials' ), '', array( 'response' => 409 ) ); }
  $old = array();
  foreach ( $rows as $user => $revision ) {
   if ( ! ctype_digit( (string) $user ) || ! is_string( $revision ) || ! hash_equals( self::revision( (int) $user ), wp_unslash( $revision ) ) || ! self::allowed( (int) $user, self::source( (int) $user ) ) ) { wp_die( esc_html__( 'Source or target changed. Review the assignments again.', 'site-essentials' ), '', array( 'response' => 409 ) ); }
   $old[ $user ] = get_user_meta( $user, Avatars::key(), true );
  }
  foreach ( $rows as $user => $unused ) {
   $image = self::source( (int) $user ); update_user_meta( $user, Avatars::key(), $image );
   if ( $image !== (int) get_user_meta( $user, Avatars::key(), true ) ) {
    foreach ( $old as $id => $previous ) { '' === $previous ? delete_user_meta( $id, Avatars::key() ) : update_user_meta( $id, Avatars::key(), $previous ); }
    wp_die( esc_html__( 'The save result could not be confirmed. Reload to review the retained assignments.', 'site-essentials' ), '', array( 'response' => 500 ) );
   }
  }
  if ( '' !== $default_revision ) {
   update_option( DefaultAvatar::OPTION, $default, false );
   if ( $default !== DefaultAvatar::saved()['image'] || 'image' !== DefaultAvatar::saved()['style'] ) {
    foreach ( $old as $id => $previous ) { '' === $previous ? delete_user_meta( $id, Avatars::key() ) : update_user_meta( $id, Avatars::key(), $previous ); }
    wp_die( esc_html__( 'The save result could not be confirmed. Reload to review the retained assignments.', 'site-essentials' ), '', array( 'response' => 500 ) );
   }
  }
  wp_safe_redirect( admin_url( 'admin.php?page=se-avatar-takeover&se_avatar_saved=1' ) ); exit;
 }
}
