<?php
/** Network start values, shared information and bounded stored diagnostics. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Keeps network conveniences independent from enforced local policies. */
final class Network140 {
 const OPTION = 'site_essentials_network_comfort';
 /** Register network-only management and new-site initialization.
  * @return void */
 public function boot(): void {
  add_action( 'wp_initialize_site', array( $this, 'new_site' ), 200 );
  add_action( 'admin_post_se_network_comfort', array( $this, 'save' ) );
 }
 /** Normalize bounded shared data without copying personal user IDs.
  * @return array */
 public static function state(): array {
  $raw = Settings::network_active() ? get_site_option( self::OPTION, array() ) : array();
  $raw = is_array( $raw ) ? $raw : array();
  $widget = DashboardInfo::normalize( is_array( $raw['widget'] ?? null ) ? $raw['widget'] : array() ); $widget['users'] = array();
  return array( 'preset' => is_string( $raw['preset'] ?? null ) && isset( Schema::presets()[ $raw['preset'] ] ) ? $raw['preset'] : '', 'widget' => $widget );
 }
 /** Apply a chosen preset once to a newly created site in this network.
  *
  * @param \WP_Site $site Initialized site.
  * @return void
  */
 public function new_site( \WP_Site $site ): void {
  if ( ! Settings::network_active() || (int) $site->network_id !== get_current_network_id() ) { return; }
  $preset = self::state()['preset']; if ( '' === $preset ) { return; }
  switch_to_blog( $site->blog_id );
  try { add_option( Settings::OPTION, array_replace( Schema::defaults(), Schema::presets()[ $preset ]['settings'] ), '', false ); }
  finally { restore_current_blog(); }
 }
 /** Render a separate nonce- and revision-bound network form.
  * @return void */
 public static function panel(): void {
  if ( ! current_user_can( 'manage_network_options' ) || ! Settings::network_active() ) { return; }
  $s = self::state();
  echo '<section class="se-card"><h2>' . esc_html__( 'New sites and shared support information', 'site-essentials' ) . '</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="se_network_comfort">';
  wp_nonce_field( 'se_network_comfort_' . get_current_network_id() );
  echo '<input type="hidden" name="revision" value="' . esc_attr( hash( 'sha256', wp_json_encode( get_site_option( self::OPTION, null ) ) ) ) . '"><p><label for="se-new-site-preset">' . esc_html__( 'Start preset for newly created sites', 'site-essentials' ) . '</label><br><select id="se-new-site-preset" name="preset"><option value="">' . esc_html__( 'No shared start preset', 'site-essentials' ) . '</option>';
  foreach ( Schema::presets() as $key => $preset ) { echo '<option value="' . esc_attr( $key ) . '" ' . selected( $s['preset'], $key, false ) . '>' . esc_html( $preset['label'] ) . '</option>'; }
  echo '</select></p><p>' . esc_html__( 'Applies once when a new site is created. Existing sites stay unchanged; site administrators may change the start values.', 'site-essentials' ) . '</p><label>'; Admin::binary( 'enabled', $s['widget']['enabled'] ); echo ' ' . esc_html__( 'Offer shared support information on site dashboards', 'site-essentials' ) . '</label><p><label for="se-network-widget-title">' . esc_html__( 'Widget title', 'site-essentials' ) . '</label><input id="se-network-widget-title" class="widefat" name="title" maxlength="120" value="' . esc_attr( $s['widget']['title'] ) . '"></p><p><label for="se-network-widget-body">' . esc_html__( 'Widget text', 'site-essentials' ) . '</label><textarea id="se-network-widget-body" class="widefat" name="body" rows="6" maxlength="50000">' . esc_textarea( $s['widget']['body'] ) . '</textarea></p><fieldset><legend>' . esc_html__( 'Allowed roles', 'site-essentials' ) . '</legend>';
  foreach ( wp_roles()->roles as $key => $role ) { echo '<label class="se-choice"><input type="checkbox" name="roles[]" value="' . esc_attr( $key ) . '" ' . checked( in_array( $key, $s['widget']['roles'], true ), true, false ) . '> ' . esc_html( translate_user_role( $role['name'] ) ) . '</label>'; }
  echo '</fieldset><p>' . esc_html__( 'Role names are evaluated on each site. A separately saved local widget takes precedence, including a locally disabled widget. No personal user selections are copied.', 'site-essentials' ) . '</p>';
  submit_button( __( 'Save network start values and support information', 'site-essentials' ) ); echo '</form></section>';
  self::overview();
 }
 /** Validate the current network and complete form before a single bounded write.
  * @return never */
 public function save(): never {
  if ( ! current_user_can( 'manage_network_options' ) || ! Settings::network_active() || 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) && is_string( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) { wp_die( esc_html__( 'Permission denied.', 'site-essentials' ), '', array( 'response' => 403 ) ); }
  check_admin_referer( 'se_network_comfort_' . get_current_network_id() ); WriteLock::require_lock();
  $read = static fn( $key ) => isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? ( 'body' === $key ? wp_kses( wp_unslash( $_POST[ $key ] ), DashboardInfo::allowed(), array( 'http', 'https', 'mailto', 'tel' ) ) : sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ) : '';
  if ( ! hash_equals( hash( 'sha256', wp_json_encode( get_site_option( self::OPTION, null ) ) ), $read( 'revision' ) ) ) { wp_die( esc_html__( 'Settings changed elsewhere. Reload before saving.', 'site-essentials' ), '', array( 'response' => 409 ) ); }
  $preset = $read( 'preset' ); $roles = isset( $_POST['roles'] ) && is_array( $_POST['roles'] ) ? map_deep( wp_unslash( $_POST['roles'] ), 'sanitize_text_field' ) : array();
  if ( ( '' !== $preset && ! isset( Schema::presets()[ $preset ] ) ) || strlen( $read( 'body' ) ) > 50000 || ! is_array( $roles ) || count( $roles ) > 100 || array_filter( $roles, static fn( $role ) => ! is_string( $role ) || ! isset( wp_roles()->roles[ $role ] ) ) ) { wp_die( esc_html__( 'Invalid network policy.', 'site-essentials' ), '', array( 'response' => 400 ) ); }
  $value = array( 'preset' => $preset, 'widget' => DashboardInfo::normalize( array( 'enabled' => '1' === $read( 'enabled' ), 'title' => $read( 'title' ), 'body' => $read( 'body' ), 'roles' => $roles ) ) );
  update_site_option( self::OPTION, $value );
  if ( get_site_option( self::OPTION ) !== $value ) { wp_die( esc_html__( 'The save result could not be confirmed.', 'site-essentials' ), '', array( 'response' => 500 ) ); }
  wp_safe_redirect( network_admin_url( 'settings.php?page=site-essentials&se_result=saved' ) ); exit;
 }
 /** Read at most twenty sites; never run scans or third-party checks.
  * @return void */
 private static function overview(): void {
  $page = (int) ( filter_input( INPUT_GET, 'se_sites_page', FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1, 'max_range' => 100000 ) ) ) ?: 1 );
  $args = array( 'network_id' => get_current_network_id(), 'number' => 20, 'offset' => ( $page - 1 ) * 20, 'orderby' => 'id', 'order' => 'ASC' );
  $sites = get_sites( $args );
  echo '<section class="se-card"><h2>' . esc_html__( 'Stored site diagnostics', 'site-essentials' ) . '</h2><p>' . esc_html__( 'Stored information only. Page assignments do not establish legal compliance. Upload values are measured results, not hosting quotas.', 'site-essentials' ) . '</p><div class="se-table-scroll" tabindex="0" role="region" aria-label="' . esc_attr__( 'Stored site diagnostics', 'site-essentials' ) . '"><table class="widefat striped"><thead><tr>';
  foreach ( array( __( 'Website', 'site-essentials' ), __( 'Maintenance', 'site-essentials' ), __( 'Privacy / imprint page IDs', 'site-essentials' ), __( 'Upload measurement', 'site-essentials' ), __( 'Upload quota', 'site-essentials' ) ) as $label ) { echo '<th scope="col">' . esc_html( $label ) . '</th>'; }
  echo '</tr></thead><tbody>';
  foreach ( $sites as $site ) {
   switch_to_blog( $site->blog_id );
   try {
    $maintenance = Maintenance::state(); $checks = WebsiteChecks::state(); $storage = get_option( Storage110::OPTION, array() );
    $measured = is_array( $storage ) && 'complete' === ( $storage['status'] ?? '' ) && is_numeric( $storage['time'] ?? null ) ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $storage['time'] ) : __( 'Not available', 'site-essentials' );
    echo '<tr><th scope="row"><a href="' . esc_url( get_admin_url( $site->blog_id ) ) . '">' . esc_html( get_option( 'blogname' ) ) . '</a></th><td>' . esc_html( ! empty( $maintenance['enabled'] ) ? __( 'Active', 'site-essentials' ) : __( 'Off', 'site-essentials' ) ) . '</td><td>' . esc_html( absint( get_option( 'wp_page_for_privacy_policy' ) ) . ' / ' . absint( $checks['imprint_page'] ?? 0 ) ) . '</td><td>' . esc_html( $measured ) . '</td><td>' . esc_html( size_format( get_space_allowed() * MB_IN_BYTES ) ) . '</td></tr>';
   } finally { restore_current_blog(); }
  }
  echo '</tbody></table></div><p>';
  if ( $page > 1 ) { echo '<a href="' . esc_url( add_query_arg( 'se_sites_page', $page - 1 ) ) . '">' . esc_html__( 'Previous', 'site-essentials' ) . '</a> '; }
  if ( 20 === count( $sites ) ) { echo '<a href="' . esc_url( add_query_arg( 'se_sites_page', $page + 1 ) ) . '">' . esc_html__( 'Next', 'site-essentials' ) . '</a>'; }
  echo '</p></section>';
 }
}
