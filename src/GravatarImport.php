<?php
/** Explicit, site-local Gravatar migration; never a live avatar fallback. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Separates profile permissions, administrator batches and guest-file ownership. */
final class GravatarImport {
 const OPTION = 'site_essentials_gravatar_import';
 const SEED = 'site_essentials_gravatar_seed';
 const REVISION = 'site_essentials_gravatar_revision';
 const PREFIX = 'site_essentials_gravatar_guest_';
 const TEMP_INDEX = 'site_essentials_gravatar_temp_';
 const EXPIRY_EVENT = 'site_essentials_gravatar_expiry';
 private static string $request = '';
 private int $profile_user = 0;
 /** Register local rendering and authenticated administration only. @return void */
 public function boot(): void {
  add_action( self::EXPIRY_EVENT, array( self::class, 'expire_temporary' ) );
  add_action( 'admin_menu', array( $this, 'menu' ) );
  add_action( 'load-admin_page_se-gravatar-import', array( $this, 'title' ) );
  add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
  add_action( 'show_user_profile', array( $this, 'profile' ), 20 );
  add_action( 'admin_footer', array( $this, 'profile_form' ) );
  add_action( 'admin_post_se_gravatar_settings', array( $this, 'save_settings' ) );
  add_action( 'admin_post_se_gravatar_profile', array( $this, 'save_profile' ) );
  add_action( 'wp_ajax_se_gravatar_import', array( $this, 'ajax' ) );
  add_action( 'admin_notices', array( $this, 'notice' ) );
 }
 /** Require active SE local avatars; third-party providers take precedence. @return bool */
 public static function available(): bool { return (bool) Settings::get( 'local_avatars' ) && ! Avatars::external_provider() && ! is_network_admin(); }
 /** Read nonportable, site-local policy with conservative defaults. @return array */
 public static function policy(): array {
  $p = get_option( self::OPTION, array() ); if ( ! is_array( $p ) ) { $p = array(); }
  return array( 'mode' => in_array( $p['mode'] ?? '', array( 'off', 'profile', 'admin' ), true ) ? $p['mode'] : 'off', 'guests' => ! empty( $p['guests'] ) );
 }
 /** Link from the existing avatar section, never offer imports while disabled. @return void */
 public static function panel(): void {
  if ( ! self::available() ) { return; }
  echo '<div class="se-card"><h3>' . esc_html__( 'Gravatar takeover', 'site-essentials' ) . '</h3><p>' . esc_html__( 'Copy existing Gravatar images once, then serve them locally. User and guest imports are configured separately for this site.', 'site-essentials' ) . '</p><a class="button" href="' . esc_url( admin_url( 'admin.php?page=se-gravatar-import' ) ) . '">' . esc_html__( 'Review Gravatar takeover', 'site-essentials' ) . '</a></div>';
 }
 /** Keep the screen attached to the existing settings rather than adding a menu. @return void */
 public function menu(): void { add_submenu_page( null, __( 'Gravatar takeover', 'site-essentials' ), 'Site Essentials', 'manage_options', 'se-gravatar-import', array( $this, 'page' ) ); }
 /** Set the hidden native page title before WordPress renders its header. @return void */
 public function title(): void { $GLOBALS['title'] = __( 'Gravatar takeover', 'site-essentials' ); }
 /** Load only the migration screen's assets.
  * @param string $hook Native screen suffix.
  * @return void
  */
 public function assets( string $hook ): void {
  if ( 'admin_page_se-gravatar-import' !== $hook ) { return; }
  wp_enqueue_style( 'site-essentials-admin', plugins_url( 'assets/admin.css', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION );
  wp_enqueue_script( 'site-essentials-dialogs', plugins_url( 'assets/dialogs.js', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION, true );
  wp_enqueue_script( 'se-gravatar-import', plugins_url( 'assets/gravatar-import.js', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION, true );
  wp_localize_script( 'se-gravatar-import', 'seGravatarImport', array( 'url' => admin_url( 'admin-ajax.php' ), 'nonce' => wp_create_nonce( 'se_gravatar_' . get_current_blog_id() ), 'failed' => __( 'Import paused. Reload to review or resume it; already imported images are retained.', 'site-essentials' ) ) );
 }
 /** Demand administrator/object permissions and an active local module.
  * @return void
  */
 private static function authorize(): void {
  if ( ! self::available() || ! current_user_can( 'manage_options' ) || ! current_user_can( 'list_users' ) || ! current_user_can( 'upload_files' ) ) { wp_die( esc_html__( 'Enable local avatars and use an administrator account to manage imports.', 'site-essentials' ), '', array( 'response' => 403 ) ); }
 }
 /** A private per-actor/site job; no cron, email list or unbounded queue. @return string */
 private static function job_key(): string { return 'se_gravatar_job_' . get_current_blog_id() . '_' . get_current_user_id(); }
 /** Present a local-only preview and the independent policies. @return void */
 public function page(): void {
  self::authorize(); $p = self::policy();
  echo '<div class="wrap se-root">'; ( new Admin() )->header();
  echo '<h2>' . esc_html__( 'Gravatar takeover', 'site-essentials' ) . '</h2><p><a href="' . esc_url( admin_url( 'options-general.php?page=site-essentials#se-avatars' ) ) . '">' . esc_html__( 'Back to local avatars', 'site-essentials' ) . '</a></p>';
  if ( filter_input( INPUT_GET, 'se_gravatar_saved', FILTER_VALIDATE_BOOLEAN ) ) { echo '<div class="notice notice-success"><p>' . esc_html__( 'Import permissions saved for this site.', 'site-essentials' ) . '</p></div>'; }
  echo '<p>' . esc_html__( 'Nothing is fetched during this preview. Starting an import sends email-derived SHA-256 identifiers and this server’s IP address to Gravatar. These identifiers are not anonymous. Imported images become publicly accessible local files. Missing images are skipped; existing local assignments are never replaced. There is no automatic synchronization.', 'site-essentials' ) . '</p>';
  echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="se_gravatar_settings">'; wp_nonce_field( 'se_gravatar_settings_' . get_current_blog_id() );
  echo '<input type="hidden" name="revision" value="' . esc_attr( self::policy_revision() ) . '"><div class="se-card"><h3>' . esc_html__( 'Registered users', 'site-essentials' ) . '</h3><label for="se-gravatar-mode">' . esc_html__( 'Who may import Gravatar images?', 'site-essentials' ) . '</label><p><select id="se-gravatar-mode" name="mode">';
  foreach ( array( 'off' => __( 'No Gravatar import', 'site-essentials' ), 'profile' => __( 'Allow users to import their own image', 'site-essentials' ), 'admin' => __( 'Administrators import centrally; no profile import', 'site-essentials' ) ) as $value => $label ) { echo '<option value="' . esc_attr( $value ) . '"' . selected( $p['mode'], $value, false ) . '>' . esc_html( $label ) . '</option>'; }
  echo '</select></p><p>' . esc_html__( 'The central mode disables Gravatar import in user profiles. Ordinary local image selection and uploads remain available. In multisite, only members of this site are included.', 'site-essentials' ) . '</p></div><div class="se-card"><h3>' . esc_html__( 'Comment authors without an account', 'site-essentials' ) . '</h3><label>'; Admin::binary( 'guests', $p['guests'] ); echo ' ' . esc_html__( 'Allow a separate administrator import for guest authors', 'site-essentials' ) . '</label><p>' . esc_html__( 'Only approved ordinary comments with a valid email address are considered. Registered email addresses, spam and trash are excluded. Guest images use an opaque filename in uploads/site-essentials/avatars/ within this site’s upload directory. The private assignment stores the email address for matching and cleanup.', 'site-essentials' ) . '</p></div>';
  submit_button( __( 'Save import permissions', 'site-essentials' ) ); echo '</form>';
  $users = new \WP_User_Query( array( 'blog_id' => get_current_blog_id(), 'number' => 10, 'orderby' => 'ID', 'order' => 'ASC', 'count_total' => true ) );
  echo '<div class="se-card"><h3>' . esc_html__( 'Local preview', 'site-essentials' ) . '</h3><p>' . esc_html( sprintf( /* translators: %d: Number of registered site members. */ __( 'Registered users on this site: %d. Showing up to ten; the central import processes all eligible members.', 'site-essentials' ), $users->get_total() ) ) . '</p><ul>';
  foreach ( $users->get_results() as $user ) { echo '<li>' . esc_html( $user->display_name . ' — ' . ( get_user_meta( $user->ID, Avatars::key(), true ) ? __( 'Local assignment retained', 'site-essentials' ) : __( 'No local assignment', 'site-essentials' ) ) ) . '</li>'; }
  echo '</ul><p>' . esc_html__( 'Guest import processes approved comments in small batches and reuses one image for each email identity. Availability at Gravatar is checked only after confirmation.', 'site-essentials' ) . '</p></div><div class="se-card"><h3>' . esc_html__( 'Run a takeover', 'site-essentials' ) . '</h3><p><label><input id="se-gravatar-consent" type="checkbox"> ' . esc_html__( 'I authorize the described Gravatar requests and local storage for this import.', 'site-essentials' ) . '</label></p>';
  if ( 'admin' === $p['mode'] ) { echo '<p><button class="button button-primary" type="button" data-se-gravatar="users">' . esc_html__( 'Import missing user images', 'site-essentials' ) . '</button></p>'; }
  if ( $p['guests'] && current_user_can( 'moderate_comments' ) ) { echo '<p><button class="button" type="button" data-se-gravatar="guests">' . esc_html__( 'Import guest author images', 'site-essentials' ) . '</button></p>'; }
  echo '<p><button class="button" type="button" data-se-gravatar="cleanup">' . esc_html__( 'Remove unused imported guest images', 'site-essentials' ) . '</button></p><p>' . esc_html__( 'Cleanup removes only SE-imported guest files that no longer belong to an approved guest comment. User media and other files are retained. Turning imports off retains existing images.', 'site-essentials' ) . '</p><p><button class="button" id="se-gravatar-resume" type="button">' . esc_html__( 'Resume last batch', 'site-essentials' ) . '</button> <button class="button" id="se-gravatar-pause" type="button">' . esc_html__( 'Pause after this batch', 'site-essentials' ) . '</button></p><p id="se-gravatar-result" role="status" aria-live="polite"></p></div>';
  ( new Admin() )->footer( false ); echo '</div>';
 }
 /** Bind policy saves and running jobs to the actual site-local state. @return string */
 private static function policy_revision(): string { return hash( 'sha256', wp_json_encode( array( get_current_blog_id(), get_option( self::OPTION, array() ) ) ) ); }
 /** Save explicit local permissions without fetching images. @return never */
 public function save_settings(): never {
  self::authorize(); self::post(); check_admin_referer( 'se_gravatar_settings_' . get_current_blog_id() ); WriteLock::require_lock();
  if ( ! hash_equals( self::policy_revision(), self::input( 'revision' ) ) ) { wp_die( esc_html__( 'Import permissions changed. Reload before continuing.', 'site-essentials' ), '', array( 'response' => 409 ) ); }
  $mode = self::input( 'mode' ); if ( ! in_array( $mode, array( 'off', 'profile', 'admin' ), true ) ) { wp_die( esc_html__( 'Invalid selection.', 'site-essentials' ), '', array( 'response' => 400 ) ); }
  $p = array( 'mode' => $mode, 'guests' => '1' === self::input( 'guests' ) ); update_option( self::OPTION, $p + array( 'revision' => wp_generate_uuid4() ), false );
  if ( self::policy() !== $p ) { wp_die( esc_html__( 'Import permissions could not be saved.', 'site-essentials' ), '', array( 'response' => 500 ) ); }
  self::changed(); wp_safe_redirect( admin_url( 'admin.php?page=se-gravatar-import&se_gravatar_saved=1' ) ); exit;
 }
 /** Require POST before handling any mutation. @return void */
 private static function post(): void { if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) && is_string( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) { wp_die( esc_html__( 'Use the settings form to perform this action.', 'site-essentials' ), '', array( 'response' => 405 ) ); } }
 /** Read a single bounded text parameter.
  * @param string $key POST key.
  * @return string Sanitized text, or empty for invalid shapes.
  */
 private static function input( string $key ): string { return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; }
 /** Record changes for the existing reset revision. @return void */
 private static function changed(): void { update_option( self::REVISION, wp_generate_uuid4(), false ); }
 /** Restrict self-service import to the logged-in member's own empty assignment.
  * @param int $user User ID.
  * @return bool
  */
 public static function can_profile( int $user ): bool { return self::available() && 'profile' === self::policy()['mode'] && get_current_user_id() === $user && ( new Avatars() )->can_edit( $user ) && ! get_user_meta( $user, Avatars::key(), true ); }
 /** Render detached controls below the existing profile avatar editor.
  * @param \WP_User $user Native profile owner.
  * @return void
  */
 public function profile( $user ): void {
  if ( ! self::can_profile( $user->ID ) ) { return; } $this->profile_user = $user->ID;
  echo '<h3>' . esc_html__( 'Import my Gravatar image', 'site-essentials' ) . '</h3><p>' . esc_html__( 'This one-time request sends an email-derived identifier and the server IP address to Gravatar. The identifier is not anonymous. A real image is saved as public local media; no image means no change.', 'site-essentials' ) . '</p><p><label><input type="checkbox" name="consent" value="1" required form="se-gravatar-profile-form"> ' . esc_html__( 'I authorize this Gravatar request and local storage.', 'site-essentials' ) . '</label></p><button type="submit" form="se-gravatar-profile-form" class="button">' . esc_html__( 'Import my Gravatar image', 'site-essentials' ) . '</button>';
 }
 /** Keep the import out of the native profile-save form. @return void */
 public function profile_form(): void {
  if ( ! $this->profile_user || ! self::can_profile( $this->profile_user ) ) { return; }
  echo '<form id="se-gravatar-profile-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="se_gravatar_profile">'; wp_nonce_field( 'se_gravatar_profile_' . get_current_blog_id() . '_' . $this->profile_user ); echo '</form>';
 }
 /** Import only the authenticated profile owner's image after fresh policy checks. @return never */
 public function save_profile(): never {
  self::post(); $user = get_current_user_id();
  if ( ! self::can_profile( $user ) ) { wp_die( esc_html__( 'Profile import is not available.', 'site-essentials' ), '', array( 'response' => 403 ) ); }
  check_admin_referer( 'se_gravatar_profile_' . get_current_blog_id() . '_' . $user ); WriteLock::require_lock();
  if ( ! self::can_profile( $user ) || '1' !== self::input( 'consent' ) ) { wp_die( esc_html__( 'Profile import is not available.', 'site-essentials' ), '', array( 'response' => 403 ) ); }
  $limit = Avatars::reserve_upload();
  $result = is_wp_error( $limit ) ? 'failed' : self::import_user( $user );
  wp_safe_redirect( add_query_arg( 'se_gravatar_result', $result, admin_url( 'profile.php' ) ) ); exit;
 }
 /** Show bounded results, never a remote URL or email hash. @return void */
 public function notice(): void {
  $messages = array( 'imported' => __( 'Gravatar image saved locally.', 'site-essentials' ), 'missing' => __( 'No eligible Gravatar image was found. Your avatar is unchanged.', 'site-essentials' ), 'retained' => __( 'Your existing local avatar was retained.', 'site-essentials' ), 'failed' => __( 'The import failed. Your avatar is unchanged; try again later.', 'site-essentials' ) );
  $key = isset( $_GET['se_gravatar_result'] ) && is_string( $_GET['se_gravatar_result'] ) ? sanitize_key( wp_unslash( $_GET['se_gravatar_result'] ) ) : '';
  $screen = get_current_screen();
  if ( self::available() && $screen && 'profile' === $screen->base && isset( $messages[ $key ] ) ) { echo '<div class="notice notice-info"><p>' . esc_html( $messages[ $key ] ) . '</p></div>'; }
 }
 /** Permit exactly the current explicit request through the avatar HTTP guard.
  * @param string $url Exact URL about to be requested.
  * @return bool
  */
 public static function permits( string $url ): bool { return '' !== self::$request && hash_equals( self::$request, $url ); }
 /** Fetch only a fixed HTTPS endpoint; reject redirects, defaults, huge or invalid images.
  * Caller must hold the write lock and have verified consent and policy.
  * @param string $email Source email.
  * @return array|\WP_Error Validated bytes/extension, or a bounded missing/error result.
  */
 private static function fetch( string $email ) {
  $email = strtolower( trim( $email ) ); if ( ! is_email( $email ) ) { return new \WP_Error( 'missing' ); }
  $url = 'https://secure.gravatar.com/avatar/' . hash( 'sha256', $email ) . '?s=512&d=404&r=g';
  self::$request = $url;
  try { $response = wp_safe_remote_get( $url, array( 'timeout' => 4, 'redirection' => 0, 'limit_response_size' => 1048577, 'headers' => array( 'Accept' => 'image/jpeg,image/png,image/webp', 'User-Agent' => 'Site Essentials avatar takeover' ), 'cookies' => array() ) ); }
  finally { self::$request = ''; }
  if ( is_wp_error( $response ) ) { return new \WP_Error( 'failed' ); }
  $status = wp_remote_retrieve_response_code( $response );
  if ( 404 === $status ) { return new \WP_Error( 'missing' ); }
  $body = wp_remote_retrieve_body( $response );
  if ( 200 !== $status || strlen( $body ) > min( 1048576, wp_max_upload_size() ) || '' === $body ) { return new \WP_Error( 'failed' ); }
  $image = @getimagesizefromstring( $body );
  $ext = array( 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp' )[ $image['mime'] ?? '' ] ?? '';
  if ( ! $ext || ! $image || $image[0] < 1 || $image[1] < 1 || $image[0] > 1024 || $image[1] > 1024 || ! in_array( $image['mime'], Avatars::upload_mimes(), true ) || ( is_multisite() && ( upload_is_user_over_quota( false ) || strlen( $body ) > get_upload_space_available() ) ) ) { return new \WP_Error( 'failed' ); }
  return array( 'body' => $body, 'ext' => $ext );
 }
 /** Re-encode supported raster input, stripping metadata and nonimage trailing content.
  * @param array $image Validated bytes and extension.
  * @param string $target Absolute new file path in an owned upload location.
  * @return true|\WP_Error
  */
 private static function write_image( array $image, string $target ) {
  require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
  $tmp = wp_tempnam( 'se-avatar.' . $image['ext'] ); if ( ! $tmp ) { return new \WP_Error( 'failed' ); }
  try {
   if ( strlen( $image['body'] ) !== file_put_contents( $tmp, $image['body'] ) ) { return new \WP_Error( 'failed' ); }
   $editor = wp_get_image_editor( $tmp ); if ( is_wp_error( $editor ) ) { return new \WP_Error( 'failed' ); }
   $saved = $editor->save( $target, 'image/' . ( 'jpg' === $image['ext'] ? 'jpeg' : $image['ext'] ) );
   if ( is_wp_error( $saved ) || ! is_file( $target ) || filesize( $target ) > min( 4194304, wp_max_upload_size() ) || ( is_multisite() && filesize( $target ) > get_upload_space_available() ) ) { return new \WP_Error( 'failed' ); }
   return true;
  } finally { wp_delete_file( $tmp ); }
 }
 /** Download and assign an ordinary attachment only when the target is still empty.
  * @param int $id Registered site member ID.
  * @return string imported, retained, missing or failed.
  */
 private static function import_user( int $id ): string {
  $user = get_userdata( $id );
  if ( ! $user || ! ( new Avatars() )->can_edit( $id ) ) { return 'retained'; }
  wp_cache_delete( $id, 'user_meta' ); if ( get_user_meta( $id, Avatars::key(), true ) ) { return 'retained'; }
  $image = self::fetch( $user->user_email ); if ( is_wp_error( $image ) ) { return $image->get_error_code(); }
  clean_user_cache( $id ); $fresh = get_userdata( $id );
  if ( ! $fresh || strtolower( trim( $fresh->user_email ) ) !== strtolower( trim( $user->user_email ) ) || ! ( new Avatars() )->can_edit( $id ) ) { return 'failed'; }
  $uploads = wp_upload_dir(); if ( $uploads['error'] ) { return 'failed'; }
  $name = wp_unique_filename( $uploads['path'], 'avatar-' . wp_generate_uuid4() . '.' . $image['ext'] ); $path = $uploads['path'] . '/' . $name;
  if ( is_wp_error( self::write_image( $image, $path ) ) ) { if ( is_file( $path ) ) { wp_delete_file( $path ); } return 'failed'; }
  $attachment = wp_insert_attachment( array( 'post_title' => __( 'Imported local avatar', 'site-essentials' ), 'post_mime_type' => 'image/' . ( 'jpg' === $image['ext'] ? 'jpeg' : $image['ext'] ), 'post_status' => 'inherit', 'meta_input' => array( '_site_essentials_avatar_uploader' => get_current_user_id() ) ), $path, 0, true );
  if ( is_wp_error( $attachment ) ) { wp_delete_file( $path ); return 'failed'; }
  wp_update_attachment_metadata( $attachment, wp_generate_attachment_metadata( $attachment, $path ) );
  wp_cache_delete( $id, 'user_meta' );
  if ( get_user_meta( $id, Avatars::key(), true ) || '' === ( new Avatars() )->image( $attachment ) ) { wp_delete_attachment( $attachment, true ); return 'retained'; }
  update_user_meta( $id, Avatars::key(), $attachment );
  if ( (int) get_user_meta( $id, Avatars::key(), true ) !== $attachment ) { wp_delete_attachment( $attachment, true ); return 'failed'; }
  self::changed(); return 'imported';
 }
 /** Site-secret keyed filenames avoid exposing email addresses or simple email hashes.
  * @param string $email Normalized or unnormalized email address.
  * @return string Opaque site-specific identifier, empty until a guest import was started.
  */
 private static function identity( string $email ): string { $seed = get_option( self::SEED, '' ); return is_string( $seed ) && strlen( $seed ) >= 32 ? hash_hmac( 'sha256', strtolower( trim( $email ) ), $seed ) : ''; }
 /** Obtain this site's own guest folder; reject symlinked path components and remote origins.
  * @param bool $create Whether an authorized import may create directories.
  * @return array Empty when unsafe/unavailable, otherwise path/url.
  */
 private static function folder( bool $create = false ): array {
  $u = wp_upload_dir( null, false ); if ( $u['error'] || is_link( $u['basedir'] ) ) { return array(); }
  $base = untrailingslashit( $u['basedir'] );
  foreach ( array( '/site-essentials', '/site-essentials/avatars' ) as $part ) { if ( is_link( $base . $part ) ) { return array(); } }
  $path = $base . '/site-essentials/avatars'; $url = untrailingslashit( $u['baseurl'] ) . '/site-essentials/avatars';
  if ( $create && ! wp_mkdir_p( $path ) ) { return array(); }
  if ( ! is_dir( $path ) ) { return array(); }
  // Reuse the avatar origin validator by requiring exact site/home origins here as well.
  $origin = wp_parse_url( $url ); $valid = false;
  foreach ( array( home_url(), site_url() ) as $site ) { $p = wp_parse_url( $site ); if ( ( $origin['scheme'] ?? '' ) === ( $p['scheme'] ?? '' ) && strtolower( $origin['host'] ?? '' ) === strtolower( $p['host'] ?? '' ) && ( $origin['port'] ?? 0 ) === ( $p['port'] ?? 0 ) ) { $valid = true; } }
  return $valid ? array( 'path' => $path, 'url' => $url ) : array();
 }
 /** Find only an already imported guest image; never fetch or write on display.
  * @param mixed $identity Core comment or email identity.
  * @return string Local image URL, or empty.
  */
 public static function guest_url( $identity ): string {
  if ( ! self::available() ) { return ''; }
  $email = $identity instanceof \WP_Comment && ! $identity->user_id ? $identity->comment_author_email : ( is_string( $identity ) && is_email( $identity ) ? $identity : '' );
  if ( ! $email || Avatars::email_user( $email ) ) { return ''; } $key = self::identity( $email ); if ( ! $key ) { return ''; }
  $record = get_option( self::PREFIX . $key, array() ); $file = $record['file'] ?? '';
  if ( ! is_string( $file ) || ! preg_match( '/^g-' . preg_quote( $key, '/' ) . '\.(jpg|png|webp)$/D', $file ) ) { return ''; }
  $folder = self::folder(); return $folder && ! is_link( $folder['path'] . '/' . $file ) && is_file( $folder['path'] . '/' . $file ) ? $folder['url'] . '/' . $file : '';
 }
 /** Copy a unique guest identity at most once per run; preserve existing local files.
  * @param \WP_Comment $comment Approved guest comment.
  * @param string $job Unique explicit run ID.
  * @return string Result counter key.
  */
 private static function import_guest( \WP_Comment $comment, string $job ): string {
  $email = strtolower( trim( $comment->comment_author_email ) );
  if ( $comment->user_id || '1' !== $comment->comment_approved || ! is_email( $email ) || Avatars::email_user( $email ) ) { return 'retained'; }
  $key = self::identity( $email ); if ( ! $key ) { return 'failed'; }
  wp_cache_delete( self::PREFIX . $key, 'options' ); wp_cache_delete( 'notoptions', 'options' );
  if ( self::guest_url( $email ) || get_transient( 'se_gravatar_attempt_' . $key ) === $job ) { return 'retained'; }
  $image = self::fetch( $email );
  if ( is_wp_error( $image ) ) {
   self::store_temporary( 'se_gravatar_attempt_' . $key, $job ); return $image->get_error_code();
  }
  wp_cache_delete( $comment->comment_ID, 'comment' ); $fresh = get_comment( $comment->comment_ID );
  if ( ! $fresh || $fresh->user_id || '1' !== $fresh->comment_approved || strtolower( trim( $fresh->comment_author_email ) ) !== $email || Avatars::email_user( $email ) ) { return 'retained'; }
  $folder = self::folder( true ); if ( ! $folder ) { return 'failed'; } $file = 'g-' . $key . '.' . $image['ext']; $path = $folder['path'] . '/' . $file;
  if ( is_link( $path ) ) { return 'failed'; }
  $existing = is_file( $path ) ? wp_getimagesize( $path ) : false;
  if ( file_exists( $path ) && ( ! $existing || $existing[0] > 1024 || $existing[1] > 1024 || filesize( $path ) > 4194304 || ! in_array( $existing['mime'] ?? '', array( 'image/jpeg', 'image/png', 'image/webp' ), true ) ) ) { return 'failed'; }
  if ( ! $existing && is_wp_error( self::write_image( $image, $path ) ) ) { if ( is_file( $path ) ) { wp_delete_file( $path ); } return 'failed'; }
  $record = array( 'email' => $email, 'file' => $file ); update_option( self::PREFIX . $key, $record, false );
  if ( get_option( self::PREFIX . $key ) !== $record ) { wp_delete_file( $path ); return 'failed'; }
  self::changed(); return 'imported';
 }
 /** Query users by bounded ID cursor through the native user-query API.
  * @param int $cursor Last processed ID.
  * @param int $maximum Highest member ID at explicit job start.
  * @return array User IDs, at most three.
  */
 private static function users( int $cursor, int $maximum = PHP_INT_MAX ): array {
  $filter = static function ( $query ) use ( $cursor, $maximum ): void {
   if ( empty( $query->query_vars['se_gravatar_cursor'] ) ) { return; }
   global $wpdb; $query->query_where .= $wpdb->prepare( ' AND ID > %d AND ID <= %d', $cursor, $maximum );
  };
  add_action( 'pre_user_query', $filter );
  try { return get_users( array( 'blog_id' => get_current_blog_id(), 'number' => 3, 'fields' => 'ID', 'orderby' => 'ID', 'order' => 'ASC', 'count_total' => false, 'se_gravatar_cursor' => true, 'cache_results' => false ) ); }
  finally { remove_action( 'pre_user_query', $filter ); }
 }
 /** Query approved ordinary guest comments by bounded native-query cursor.
  * @param int $cursor Last processed comment ID.
  * @param int $maximum Highest comment ID at explicit job start.
  * @return array Comments, at most three.
  */
 private static function comments( int $cursor, int $maximum = PHP_INT_MAX ): array {
  $filter = static function ( $clauses, $query ) use ( $cursor, $maximum ): array {
   if ( ! empty( $query->query_vars['se_gravatar_cursor'] ) ) { global $wpdb; $clauses['where'] .= $wpdb->prepare( ' AND comment_ID > %d AND comment_ID <= %d', $cursor, $maximum ); } return $clauses;
  };
  add_filter( 'comments_clauses', $filter, 10, 2 );
  try { return get_comments( array( 'status' => 'approve', 'type' => 'comment', 'user_id' => 0, 'number' => 3, 'orderby' => 'comment_ID', 'order' => 'ASC', 'se_gravatar_cursor' => true, 'cache_results' => false ) ); }
  finally { remove_filter( 'comments_clauses', $filter, 10 ); }
 }
 /** Remove only owned files whose identities no longer have approved guest comments.
  * @param array $job Mutable bounded cursor and counters.
  * @return bool Whether the directory scan has finished.
  */
 private static function cleanup( array &$job ): bool {
  $folder = self::folder(); if ( ! $folder ) { return true; }
  $iterator = new \FilesystemIterator( $folder['path'], \FilesystemIterator::SKIP_DOTS ); $seen = 0; $processed = 0;
  foreach ( $iterator as $entry ) {
   if ( $seen++ < $job['cursor'] ) { continue; } $processed++;
   $name = $entry->getFilename(); $removed = false;
   if ( ! $entry->isLink() && $entry->isFile() && preg_match( '/^g-([a-f0-9]{64})\.(jpg|png|webp)$/D', $name, $match ) ) {
    $key = self::PREFIX . $match[1]; wp_cache_delete( $key, 'options' ); wp_cache_delete( 'notoptions', 'options' ); $record = get_option( $key, array() ); $email = $record['email'] ?? '';
    $used = is_string( $email ) && is_email( $email ) && ! Avatars::email_user( $email ) && get_comments( array( 'author_email' => $email, 'status' => 'approve', 'user_id' => 0, 'type' => 'comment', 'number' => 1, 'fields' => 'ids' ) );
    if ( ! $used ) { wp_delete_file( $entry->getPathname() ); $removed = ! file_exists( $entry->getPathname() ); if ( $removed ) { delete_option( $key ); self::changed(); $job['imported']++; } else { $job['failed']++; } }
   }
   if ( ! $removed ) { $job['cursor']++; }
   if ( $processed >= 30 ) { return false; }
  }
  return true;
 }
 /** Store a bounded-lived transient with a database index independent of its cache backend.
  * Caller must hold the SE write lock. The index contains only a key and expiry, never job data.
  * @param string $key Exact own transient name.
  * @param mixed $value Job or attempt value.
  * @return bool Whether indexing and transient storage were confirmed.
  */
 private static function store_temporary( string $key, $value ): bool {
  if ( ! preg_match( '/^se_gravatar_(?:job_[0-9]+_[0-9]+|attempt_[a-f0-9]{64})$/D', $key ) ) { return false; }
  $expires = time() + DAY_IN_SECONDS; $index = self::TEMP_INDEX . $key;
  wp_cache_delete( $index, 'options' ); wp_cache_delete( 'notoptions', 'options' );
  update_option( $index, $expires, false );
  if ( (int) get_option( $index ) !== $expires ) { return false; }
  if ( ! wp_next_scheduled( self::EXPIRY_EVENT ) ) { wp_schedule_single_event( $expires, self::EXPIRY_EVENT ); }
  return set_transient( $key, $value, DAY_IN_SECONDS ) || get_transient( $key ) === $value;
 }
 /** Remove only indexed or legacy database transients belonging to this importer.
  * No global cache flush; an external object cache is addressed through delete_transient.
  * @param bool $expired_only Process at most one expired-index batch during scheduled cleanup.
  * @return void
  */
 public static function clear_temporary( bool $expired_only = false ): void {
  global $wpdb;
  if ( ! $expired_only ) { wp_clear_scheduled_hook( self::EXPIRY_EVENT ); }
  do {
   $keys = $wpdb->get_col( $wpdb->prepare(
    'SELECT option_name FROM %i WHERE (option_name LIKE %s OR option_name LIKE %s) AND (%d = 0 OR (option_name LIKE %s AND CAST(option_value AS UNSIGNED) <= %d)) LIMIT 100',
    $wpdb->options, $wpdb->esc_like( '_transient_se_gravatar_' ) . '%', $wpdb->esc_like( self::TEMP_INDEX ) . '%',
    $expired_only ? 1 : 0, $wpdb->esc_like( self::TEMP_INDEX ) . '%', time()
   ) );
   if ( $wpdb->last_error ) { return; }
   foreach ( $keys as $key ) {
    $indexed = str_starts_with( $key, self::TEMP_INDEX );
    $transient = substr( $key, strlen( $indexed ? self::TEMP_INDEX : '_transient_' ) );
    delete_transient( $transient );
    // Legacy DB rows may remain after the site enabled an external cache.
    delete_option( '_transient_' . $transient ); delete_option( '_transient_timeout_' . $transient );
    delete_option( self::TEMP_INDEX . $transient );
    wp_cache_delete( $key, 'options' ); wp_cache_delete( 'notoptions', 'options' );
    if ( false !== get_option( $key, false ) ) { return; }
   }
   if ( $expired_only ) { return; }
  } while ( count( $keys ) === 100 );
 }
 /** Prune a bounded expiry batch and recheck later without enumerating the object cache.
  * @return void
  */
 public static function expire_temporary(): void {
  if ( ! WriteLock::acquire() ) { wp_schedule_single_event( time() + 300, self::EXPIRY_EVENT ); return; }
  self::clear_temporary( true );
  // The recurring check exists only after an import was used; uninstall removes it.
  wp_schedule_single_event( time() + HOUR_IN_SECONDS, self::EXPIRY_EVENT );
 }
 /** Remove guest assignments and import policy during an explicit local reset; retain files.
  * @return bool Whether all owned assignment options and policy were removed.
  */
 public static function clear(): bool {
  global $wpdb; $ok = true;
  do {
   $keys = $wpdb->get_col( $wpdb->prepare( 'SELECT option_name FROM %i WHERE option_name LIKE %s LIMIT 100', $wpdb->options, $wpdb->esc_like( self::PREFIX ) . '%' ) );
   if ( $wpdb->last_error ) { return false; }
   foreach ( $keys as $key ) { delete_option( $key ); wp_cache_delete( $key, 'options' ); wp_cache_delete( 'notoptions', 'options' ); if ( false !== get_option( $key, false ) ) { $ok = false; } }
   if ( ! $ok ) { return false; }
  } while ( count( $keys ) === 100 );
  delete_option( self::OPTION ); wp_cache_delete( self::OPTION, 'options' ); wp_cache_delete( 'notoptions', 'options' ); self::changed(); self::clear_temporary();
  return $ok && false === get_option( self::OPTION, false );
 }
 /** Start/resume a site/user-bound small batch after nonce, consent and fresh policy checks. @return never */
 public function ajax(): never {
  self::authorize(); self::post(); check_ajax_referer( 'se_gravatar_' . get_current_blog_id(), 'nonce' ); WriteLock::require_lock();
  if ( ! self::available() ) { wp_send_json_error( array( 'message' => __( 'Local avatars are no longer active.', 'site-essentials' ) ), 409 ); }
  $type = self::input( 'type' ); $p = self::policy(); $key = self::job_key();
  if ( in_array( $type, array( 'users', 'guests', 'cleanup' ), true ) ) {
   if ( '1' !== self::input( 'consent' ) ) { wp_send_json_error( array( 'message' => __( 'Confirm this import first.', 'site-essentials' ) ), 400 ); }
   if ( ( 'users' === $type && 'admin' !== $p['mode'] ) || ( 'guests' === $type && ! $p['guests'] ) || ( 'users' !== $type && ! current_user_can( 'moderate_comments' ) ) ) { wp_send_json_error( array( 'message' => __( 'This import is not enabled.', 'site-essentials' ) ), 403 ); }
   if ( 'guests' === $type && ! get_option( self::SEED ) ) { add_option( self::SEED, wp_generate_password( 64, true, true ), '', false ); }
   $last = 'users' === $type ? get_users( array( 'blog_id' => get_current_blog_id(), 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID', 'order' => 'DESC' ) ) : get_comments( array( 'status' => 'approve', 'type' => 'comment', 'user_id' => 0, 'number' => 1, 'fields' => 'ids', 'orderby' => 'comment_ID', 'order' => 'DESC' ) );
   $job = array( 'maximum' => $last ? (int) $last[0] : 0, 'id' => wp_generate_uuid4(), 'type' => $type, 'cursor' => 0, 'revision' => self::policy_revision(), 'imported' => 0, 'retained' => 0, 'missing' => 0, 'failed' => 0, 'done' => false );
   if ( ! self::store_temporary( $key, $job ) ) { wp_send_json_error( array( 'message' => __( 'The save result could not be confirmed.', 'site-essentials' ) ), 500 ); }
   wp_send_json_success( array( 'done' => false, 'message' => __( 'Confirmed. Processing small batches; keep this page open.', 'site-essentials' ) ) );
  }
  $job = get_transient( $key );
  if ( 'next' !== $type || ! is_array( $job ) || ! hash_equals( $job['revision'], self::policy_revision() ) || ( 'users' !== $job['type'] && ! current_user_can( 'moderate_comments' ) ) ) { wp_send_json_error( array( 'message' => __( 'No resumable batch exists, or import permissions changed. Review and start again.', 'site-essentials' ) ), 409 ); }
  if ( ! $job['done'] ) {
   if ( 'cleanup' === $job['type'] ) { $job['done'] = self::cleanup( $job ); }
   else {
    $rows = 'users' === $job['type'] ? self::users( $job['cursor'], $job['maximum'] ) : self::comments( $job['cursor'], $job['maximum'] );
    foreach ( $rows as $row ) {
     $result = 'users' === $job['type'] ? self::import_user( (int) $row ) : self::import_guest( $row, $job['id'] );
     $job[ in_array( $result, array( 'imported', 'retained', 'missing', 'failed' ), true ) ? $result : 'failed' ]++;
     $job['cursor'] = 'users' === $job['type'] ? (int) $row : (int) $row->comment_ID;
    }
    $job['done'] = count( $rows ) < 3;
   }
   if ( ! self::store_temporary( $key, $job ) ) { wp_send_json_error( array( 'message' => __( 'The save result could not be confirmed.', 'site-essentials' ) ), 500 ); }
  }
  $message = sprintf( /* translators: 1: Imported/removed images, 2: Retained/skipped records, 3: Missing images, 4: Failed attempts. */ __( 'Images saved or cleaned: %1$d · Retained/skipped records: %2$d · No image: %3$d · Failed: %4$d', 'site-essentials' ), $job['imported'], $job['retained'], $job['missing'], $job['failed'] );
  if ( $job['done'] ) { $message .= ' ' . __( 'Finished. No further requests will run.', 'site-essentials' ); }
  wp_send_json_success( array( 'done' => $job['done'], 'message' => $message ) );
 }
}
