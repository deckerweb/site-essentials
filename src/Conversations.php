<?php
/** Native-comment conversation reader and moderator tools. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Keeps conversation topology separate from comment bodies; all writes use native APIs. */
final class Conversations {
 const SLUG = 'se-comment-conversations';
 const CACHE = 'site_essentials_conversation_index';
 const LIMIT = 10000;
 /** Register admin-only routes and invalidate the derived cache on native changes. @return void */
 public function boot(): void {
  add_action( 'admin_menu', array( $this, 'menu' ) );
  add_filter( 'antispam_bee_additional_spam_reasons', array( self::class, 'legacy_spam_reasons' ), 20 );
  add_action( 'admin_init', array( $this, 'redirect' ) );
  add_action( 'admin_notices', array( $this, 'native_switch' ) );
  add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
  add_action( 'admin_post_se_conversation', array( $this, 'handle' ) );
  foreach ( array( 'clean_comment_cache', 'wp_insert_comment', 'deleted_comment' ) as $hook ) { add_action( $hook, array( self::class, 'invalidate' ) ); }
 }
 /** Label stored Antispam Bee 2 reasons through the public ASB 3 display hook.
  * No detection rule, settings or comment metadata is changed. Existing labels
  * and native ASB labels take precedence over these compatibility fallbacks.
  * @param mixed $reasons Additional reason labels supplied by the provider.
  * @return mixed Labels with known legacy names, or an unchanged invalid value.
  */
 public static function legacy_spam_reasons( $reasons ) {
  if ( ! is_array( $reasons ) || ! Settings::get( 'comment_conversations' ) ) { return $reasons; }
  return $reasons + array(
   'css' => __( 'Honeypot (Antispam Bee 2)', 'site-essentials' ),
   'time' => __( 'Comment time (Antispam Bee 2)', 'site-essentials' ),
   'empty' => __( 'Empty data (Antispam Bee 2)', 'site-essentials' ),
   'localdb' => __( 'Local spam database (Antispam Bee 2)', 'site-essentials' ),
   'country' => __( 'Country check (Antispam Bee 2)', 'site-essentials' ),
   'bbcode' => __( 'BBCode (Antispam Bee 2)', 'site-essentials' ),
   'lang' => __( 'Comment language (Antispam Bee 2)', 'site-essentials' ),
   'regexp' => __( 'Pattern match (Antispam Bee 2)', 'site-essentials' ),
   'title_is_name' => __( 'Post title matches website name (Antispam Bee 2)', 'site-essentials' ),
   'manually' => __( 'Marked manually (Antispam Bee 2)', 'site-essentials' ),
  );
 }
 /** Invalidate only the derived topology, preserving native content and personal preferences. @return void */
 public static function invalidate(): void { delete_transient( self::CACHE ); }
 /** Whether the module is available to this moderator in the current site. @return bool */
 public static function available(): bool { return ! is_network_admin() && current_user_can( 'moderate_comments' ) && Settings::get( 'comment_conversations' ) && ! Settings::get( 'comments_disabled' ); }
 /** Site-specific personal metadata key.
  * @param string $suffix Fixed preference suffix.
  * @return string
  */
 public static function meta_key( string $suffix ): string { return '_site_essentials_conversations_' . get_current_blog_id() . '_' . $suffix; }
 /** Build an internal, fixed-route URL.
  * @param array $args Query parameters for this screen.
  * @return string
  */
 public static function url( array $args = array() ): string { return add_query_arg( array_merge( array( 'page' => self::SLUG ), $args ), admin_url( 'edit-comments.php' ) ); }
 /** Read a bounded scalar request value without accepting arrays.
  * @param array $input Request map.
  * @param string $key Field key.
  * @return string
  */
 private static function text( array $input, string $key ): string { return isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? sanitize_text_field( wp_unslash( (string) $input[ $key ] ) ) : ''; }
 /** Register a functional Comments submenu only when enabled. @return void */
 public function menu(): void { if ( self::available() ) { add_submenu_page( 'edit-comments.php', __( 'Comment conversations', 'site-essentials' ), __( 'Conversations', 'site-essentials' ), 'moderate_comments', self::SLUG, array( $this, 'render' ) ); } }
 /** Respect explicit native filters and actions even when the personal default is conversations. @return void */
 public function redirect(): void {
  if ( self::available() && 'edit-comments.php' === ( $GLOBALS['pagenow'] ?? '' ) && ! wp_doing_ajax() && ! $_GET && ! $_POST && 'conversations' === get_user_meta( get_current_user_id(), self::meta_key( 'view' ), true ) ) { wp_safe_redirect( self::url() ); exit; }
 }
 /** Load screen-scoped assets; the native list only needs the small switch styles. @return void */
 public function assets(): void {
  $id = get_current_screen()->id ?? '';
  if ( ! self::available() || ! in_array( $id, array( 'edit-comments', 'comments_page_' . self::SLUG ), true ) ) { return; }
  wp_enqueue_style( 'se-conversations', plugins_url( 'assets/conversations.css', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION );
  if ( 'edit-comments' === $id ) { return; }
  wp_enqueue_script( 'se-conversations', plugins_url( 'assets/conversations.js', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION, true );
  wp_localize_script( 'se-conversations', 'seConversations', array( 'reply' => __( 'Reply', 'site-essentials' ), 'cancel' => __( 'Cancel reply', 'site-essentials' ), 'confirm' => __( 'Move this comment to spam or trash?', 'site-essentials' ), 'saving' => __( 'Saving…', 'site-essentials' ) ) );
 }
 /** Add the alternative view beside the existing native list, without replacing list actions. @return void */
 public function native_switch(): void { if ( self::available() && 'edit-comments' === ( get_current_screen()->id ?? '' ) ) { $this->switcher( false ); } }
 /** Render POST-only preference controls with individual nonces.
  * @param bool $conversation Whether the conversation screen is selected.
  * @return void
  */
 private function switcher( bool $conversation ): void {
  echo '<nav class="se-conv-switch" aria-label="' . esc_attr__( 'Comment view', 'site-essentials' ) . '">';
  foreach ( array( 'conversations' => __( 'Conversations', 'site-essentials' ), 'list' => __( 'WordPress list', 'site-essentials' ) ) as $mode => $label ) {
   $this->form_start( 0, 'view' );
   echo '<button class="button' . ( $conversation === ( 'conversations' === $mode ) ? ' button-primary' : '' ) . '" name="view" value="' . esc_attr( $mode ) . '"' . ( $conversation === ( 'conversations' === $mode ) ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</button></form>';
  }
  echo '</nav>';
 }
 /** Build a small cached index without selecting comment content, email or IP addresses.
  * At most 10,001 topology rows are read. Larger sites use the native list rather than
  * allocating unbounded memory. Cache only derived public/pending relationship data.
  * @return array|\WP_Error Topology or an explicit native-list fallback reason.
  */
 public static function index() {
  $cached = get_transient( self::CACHE );
  if ( is_array( $cached ) && isset( $cached['nodes'], $cached['roots'] ) && is_array( $cached['nodes'] ) && is_array( $cached['roots'] ) && count( $cached['nodes'] ) <= self::LIMIT ) { return $cached; }
  global $wpdb;
  $rows = $wpdb->get_results( $wpdb->prepare( "SELECT comment_ID, comment_parent, comment_post_ID, comment_approved, comment_date_gmt FROM %i WHERE comment_approved IN ('0','1') AND comment_type IN ('','comment') ORDER BY comment_ID ASC LIMIT %d", $wpdb->comments, self::LIMIT + 1 ), ARRAY_A );
  if ( null === $rows || $wpdb->last_error ) { return new \WP_Error( 'se_conversation_query', __( 'Conversations could not be loaded. Use the WordPress list.', 'site-essentials' ) ); }
  if ( count( $rows ) > self::LIMIT ) { return new \WP_Error( 'se_conversation_limit', __( 'This comment collection exceeds the conversation view’s current safety limit. Use the WordPress list.', 'site-essentials' ) ); }
  $nodes = array();
  foreach ( $rows as $row ) { $nodes[ (int) $row['comment_ID'] ] = array( 'parent' => (int) $row['comment_parent'], 'post' => (int) $row['comment_post_ID'], 'pending' => '0' === $row['comment_approved'], 'date' => $row['comment_date_gmt'] ); }
  unset( $rows ); $resolved = array();
  foreach ( $nodes as $id => $node ) {
   if ( isset( $resolved[ $id ] ) ) { continue; }
   $path = array(); $current = $id;
   while ( true ) {
    if ( isset( $resolved[ $current ] ) ) { $root = $resolved[ $current ]; break; }
    if ( isset( $path[ $current ] ) ) { $chain = array_keys( $path ); $root = min( array_slice( $chain, array_search( $current, $chain, true ) ) ); break; }
    $path[ $current ] = true; $parent = $nodes[ $current ]['parent'];
    if ( ! isset( $nodes[ $parent ] ) || $nodes[ $parent ]['post'] !== $node['post'] ) { $root = $current; break; }
    $current = $parent;
   }
   foreach ( $path as $member => $unused ) { $resolved[ $member ] = $root; }
  }
  $roots = array();
  foreach ( $nodes as $id => &$node ) {
   $root = $resolved[ $id ]; $node['root'] = $root;
   if ( ! isset( $roots[ $root ] ) ) { $roots[ $root ] = array( 'post' => $node['post'], 'ids' => array(), 'pending' => 0, 'date' => '', 'latest' => 0 ); }
   $roots[ $root ]['ids'][] = $id; $roots[ $root ]['pending'] += (int) $node['pending'];
   $roots[ $root ]['date'] = max( $roots[ $root ]['date'], $node['date'] ); $roots[ $root ]['latest'] = max( $roots[ $root ]['latest'], $id );
  }
  unset( $node ); uasort( $roots, static fn( $a, $b ) => strcmp( $b['date'], $a['date'] ) ?: $b['latest'] <=> $a['latest'] );
  $index = array( 'nodes' => $nodes, 'roots' => $roots ); set_transient( self::CACHE, $index, 60 ); return $index;
 }
 /** Return matching root IDs using a bounded prepared search across names, text and post titles.
  * @param string $search Sanitized search phrase, at most 200 characters.
  * @param array $index Current topology.
  * @return array Root IDs as keys.
  */
 public static function search( string $search, array $index ): array {
  global $wpdb; $like = '%' . $wpdb->esc_like( $search ) . '%';
  $ids = $wpdb->get_col( $wpdb->prepare( "SELECT c.comment_ID FROM %i c LEFT JOIN %i p ON p.ID=c.comment_post_ID WHERE c.comment_approved IN ('0','1') AND c.comment_type IN ('','comment') AND (c.comment_author LIKE %s OR c.comment_content LIKE %s OR p.post_title LIKE %s) LIMIT %d", $wpdb->comments, $wpdb->posts, $like, $like, $like, self::LIMIT + 1 ) );
  $roots = array(); foreach ( $ids as $id ) { if ( isset( $index['nodes'][ $id ] ) ) { $roots[ $index['nodes'][ $id ]['root'] ] = true; } } return $roots;
 }
 /** Return a stable iterative display order, repairing missing/cyclic/cross-post parent edges.
  * @param int $root Selected root ID.
  * @param array $index Topology cache.
  * @return array<int,int> Comment IDs mapped to bounded display depth.
  */
 public static function order( int $root, array $index ): array {
  $ids = $index['roots'][ $root ]['ids'] ?? array(); $children = array();
  foreach ( $ids as $id ) { $parent = $index['nodes'][ $id ]['parent']; $children[ $parent ][] = $id; }
  $stack = array( array( $root, 0 ) ); $seen = array();
  while ( $stack ) {
   list( $id, $depth ) = array_pop( $stack ); if ( isset( $seen[ $id ] ) ) { continue; } $seen[ $id ] = min( 2, $depth );
   foreach ( array_reverse( $children[ $id ] ?? array() ) as $child ) { $stack[] = array( $child, $depth + 1 ); }
  }
  foreach ( $ids as $id ) { if ( ! isset( $seen[ $id ] ) ) { $seen[ $id ] = 0; } } return $seen;
 }
 /** Execute a nonce/capability protected POST without redirecting, also usable in integration tests.
  * @param array $request Raw POST fields.
  * @return array|\WP_Error Safe internal destination parameters or a failure.
  */
 public static function execute( array $request ) {
  if ( ! self::available() || 'POST' !== self::text( $_SERVER, 'REQUEST_METHOD' ) ) { return new \WP_Error( 'forbidden', __( 'Access denied.', 'site-essentials' ), array( 'status' => 403 ) ); }
  $id = absint( self::text( $request, 'comment_id' ) );
  if ( ! wp_verify_nonce( self::text( $request, '_wpnonce' ), 'se_conversation_' . $id ) ) { return new \WP_Error( 'nonce', __( 'Access denied.', 'site-essentials' ), array( 'status' => 403 ) ); }
  $operation = self::text( $request, 'operation' ); $user = get_current_user_id();
  if ( 'view' === $operation ) {
   $mode = self::text( $request, 'view' ); if ( ! in_array( $mode, array( 'list', 'conversations' ), true ) ) { return new \WP_Error( 'view', __( 'Invalid request.', 'site-essentials' ) ); }
   update_user_meta( $user, self::meta_key( 'view' ), $mode );
   if ( get_user_meta( $user, self::meta_key( 'view' ), true ) !== $mode ) { return new \WP_Error( 'write', __( 'The change could not be saved.', 'site-essentials' ) ); }
   return array( 'view' => $mode );
  }
  $comment = get_comment( $id );
  if ( ! $comment || 'comment' !== $comment->comment_type && '' !== $comment->comment_type || ! current_user_can( 'edit_comment', $id ) || ! current_user_can( 'edit_post', $comment->comment_post_ID ) || ! in_array( $comment->comment_approved, array( '0', '1' ), true ) ) { return new \WP_Error( 'comment', __( 'Access denied.', 'site-essentials' ), array( 'status' => 403 ) ); }
  $index = self::index(); $root = ! is_wp_error( $index ) ? ( $index['nodes'][ $id ]['root'] ?? $id ) : $id;
  if ( 'read' === $operation ) {
   if ( is_wp_error( $index ) ) { return $index; }
   if ( ! isset( $index['roots'][ $root ] ) ) { return new \WP_Error( 'read', __( 'The change could not be saved.', 'site-essentials' ) ); }
   $seen = (array) get_user_meta( $user, self::meta_key( 'seen' ), true ); $baseline = get_user_meta( $user, self::meta_key( 'baseline' ), true );
   if ( '' === $baseline && ! is_wp_error( $index ) ) { update_user_meta( $user, self::meta_key( 'baseline' ), max( array_merge( array( 0 ), array_keys( $index['nodes'] ) ) ) ); }
   if ( ! is_wp_error( $index ) && isset( $index['roots'][ $root ] ) ) { unset( $seen[ $root ] ); $seen[ $root ] = $index['roots'][ $root ]['latest']; update_user_meta( $user, self::meta_key( 'seen' ), array_slice( $seen, -100, null, true ) );
    if ( (array) get_user_meta( $user, self::meta_key( 'seen' ), true ) !== array_slice( $seen, -100, null, true ) ) { return new \WP_Error( 'write', __( 'The change could not be saved.', 'site-essentials' ) ); } }
   return array( 'read' => true );
  }
  $notice = 'saved';
  if ( 'reply' === $operation ) {
   if ( '1' !== $comment->comment_approved ) { return new \WP_Error( 'pending', __( 'Approve this comment before replying.', 'site-essentials' ) ); }
   $text = isset( $request['reply'] ) && is_string( $request['reply'] ) ? sanitize_textarea_field( wp_unslash( $request['reply'] ) ) : '';
   if ( '' === trim( $text ) || strlen( $text ) > 60000 ) { return new \WP_Error( 'reply', __( 'Enter a reply of at most 60,000 bytes.', 'site-essentials' ) ); }
   $account = wp_get_current_user();
   $result = wp_new_comment( wp_slash( array( 'comment_post_ID' => (int) $comment->comment_post_ID, 'comment_parent' => $id, 'comment_content' => $text, 'user_id' => $user, 'comment_author' => $account->display_name, 'comment_author_email' => $account->user_email, 'comment_author_url' => '', 'comment_type' => 'comment' ) ), true );
   if ( ! is_wp_error( $result ) && $result ) {
    $reply = get_comment( (int) $result );
    if ( ! $reply ) { return new \WP_Error( 'write', __( 'The change could not be saved.', 'site-essentials' ) ); }
    if ( '0' === $reply->comment_approved ) { $notice = 'reply_pending'; }
    elseif ( 'spam' === $reply->comment_approved ) { $notice = 'reply_spam'; }
    elseif ( '1' !== $reply->comment_approved ) { $notice = 'reply_other'; }
   }
  } elseif ( 'spam' === $operation ) { $result = wp_spam_comment( $id ); }
  elseif ( 'trash' === $operation ) {
   // This action promises reversible trashing, never permanent deletion.
   if ( ! EMPTY_TRASH_DAYS ) { return new \WP_Error( 'trash_disabled', __( 'The WordPress trash is disabled. This action will not permanently delete the comment.', 'site-essentials' ) ); }
   $result = wp_trash_comment( $id );
  } elseif ( in_array( $operation, array( 'approve', 'hold' ), true ) ) { $result = wp_set_comment_status( $id, $operation, true ); }
  else { return new \WP_Error( 'operation', __( 'Invalid request.', 'site-essentials' ) ); }
  if ( is_wp_error( $result ) ) { return $result; }
  if ( ! $result ) { return new \WP_Error( 'write', __( 'The change could not be saved.', 'site-essentials' ) ); }
  return array( 'thread' => $root, 'notice' => $notice );
 }
 /** Dispatch protected operations and redirect only to fixed native routes. @return void */
 public function handle(): void {
  $result = self::execute( $_POST );
  if ( is_wp_error( $result ) ) { $data = $result->get_error_data(); $status = is_array( $data ) ? absint( $data['status'] ?? 400 ) : 400; wp_die( esc_html( $result->get_error_message() ), esc_html__( 'Request failed', 'site-essentials' ), array( 'response' => absint( $status ) ) ); }
  if ( isset( $result['read'] ) && '1' === self::text( $_POST, 'async' ) ) { wp_send_json_success(); }
  $url = isset( $result['view'] ) && 'list' === $result['view'] ? admin_url( 'edit-comments.php' ) : self::url( isset( $result['thread'] ) ? $result : array() );
  wp_safe_redirect( $url ); exit;
 }
 /** Start a fixed-route operation form.
  * @param int $id Target comment or zero for a preference.
  * @param string $operation Whitelisted operation name.
  * @return void
  */
 private function form_start( int $id, string $operation ): void {
  echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="se-conv-action' . ( in_array( $operation, array( 'spam', 'trash' ), true ) ? ' is-destructive' : '' ) . '">';
  wp_nonce_field( 'se_conversation_' . $id );
  echo '<input type="hidden" name="action" value="se_conversation"><input type="hidden" name="comment_id" value="' . esc_attr( $id ) . '"><input type="hidden" name="operation" value="' . esc_attr( $operation ) . '">';
 }
 /** Render a moderator action with its own fixed operation.
  * @param int $id Comment ID.
  * @param string $operation Operation name.
  * @param string $label Translated button text.
  * @return void
  */
 private function action( int $id, string $operation, string $label ): void { $this->form_start( $id, $operation ); echo '<button type="submit" class="button">' . esc_html( $label ) . '</button></form>'; }
 /** Render one authorized comment; no IP address or unsanitized HTML is exposed.
  * @param \WP_Comment $comment Native comment object.
  * @param int $depth Bounded visual depth.
  * @param array $positions ID-to-page map for parent links in long conversations.
  * @param array $args Navigation state.
  * @return void
  */
 private function comment( \WP_Comment $comment, int $depth, array $positions, array $args ): void {
  $id = (int) $comment->comment_ID;
  if ( ! current_user_can( 'edit_comment', $id ) ) { return; }
  $pending = '0' === $comment->comment_approved;
  $team = Settings::get( 'conversation_team' ) && $comment->user_id && user_can( (int) $comment->user_id, 'moderate_comments' );
  echo '<article id="se-comment-' . esc_attr( $id ) . '" class="se-conv-comment depth-' . esc_attr( $depth ) . ( $pending ? ' is-pending' : '' ) . ( $team ? ' is-team' : '' ) . '"><header><strong>' . esc_html( $comment->comment_author ) . '</strong>';
  foreach ( CommentPresentation::labels( $comment, true ) as $label ) { echo '<span class="se-conv-badge">' . esc_html( $label ) . '</span>'; }
  if ( $pending ) { echo '<span class="se-conv-badge">' . esc_html__( 'Awaiting approval', 'site-essentials' ) . '</span>'; }
  echo '<time datetime="' . esc_attr( get_comment_date( 'c', $comment ) ) . '">' . esc_html( get_comment_date( get_option( 'date_format' ) . ' · ' . get_option( 'time_format' ), $comment ) ) . '</time></header>';
  if ( isset( $positions[ $comment->comment_parent ] ) ) { echo '<p><a href="' . esc_url( self::url( array_merge( $args, array( 'part' => $positions[ $comment->comment_parent ] ) ) ) . '#se-comment-' . (int) $comment->comment_parent ) . '">' . esc_html__( 'Go to parent comment', 'site-essentials' ) . '</a></p>'; }
  echo '<div class="se-conv-text">' . wp_kses( wpautop( $comment->comment_content ), array( 'p' => array(), 'br' => array(), 'strong' => array(), 'b' => array(), 'em' => array(), 'i' => array(), 'a' => array( 'href' => true, 'title' => true ), 'ul' => array(), 'ol' => array(), 'li' => array(), 'blockquote' => array(), 'code' => array(), 'pre' => array() ) ) . '</div><div class="se-conv-actions">';
  if ( $pending ) { $this->action( $id, 'approve', __( 'Approve', 'site-essentials' ) ); }
  else { echo '<button type="button" class="button button-primary se-conv-reply-toggle" aria-expanded="false" aria-controls="se-reply-' . esc_attr( $id ) . '">' . esc_html__( 'Reply', 'site-essentials' ) . '</button>'; }
  echo '<a href="' . esc_url( get_edit_comment_link( $comment ) ) . '">' . esc_html__( 'Edit', 'site-essentials' ) . '</a><details><summary>' . esc_html__( 'More actions', 'site-essentials' ) . '</summary>';
  if ( ! $pending ) { $this->action( $id, 'hold', __( 'Unapprove', 'site-essentials' ) ); }
  $this->action( $id, 'spam', __( 'Mark as spam', 'site-essentials' ) ); if ( EMPTY_TRASH_DAYS ) { $this->action( $id, 'trash', __( 'Move to trash', 'site-essentials' ) ); } echo '</details></div>';
  if ( ! $pending ) {
   echo '<div class="se-conv-reply" id="se-reply-' . esc_attr( $id ) . '" hidden>'; $this->form_start( $id, 'reply' );
   echo '<label for="se-answer-' . esc_attr( $id ) . '">' . esc_html__( 'Your reply', 'site-essentials' ) . '</label><textarea id="se-answer-' . esc_attr( $id ) . '" name="reply" rows="5" maxlength="60000" required></textarea><p>' . esc_html__( 'WordPress comment and notification rules apply.', 'site-essentials' ) . '</p><button type="submit" class="button button-primary">' . esc_html__( 'Submit reply', 'site-essentials' ) . '</button></form></div>';
  }
  echo '<details class="se-conv-contact"><summary>' . esc_html__( 'Contact details', 'site-essentials' ) . '</summary><p>' . esc_html( $comment->comment_author_email ) . '</p></details></article>';
 }
 /** Render bounded list and conversation pages, applying live object permissions before output. @return void */
 public function render(): void {
  if ( ! self::available() ) { wp_die( esc_html__( 'Access denied.', 'site-essentials' ), '', array( 'response' => 403 ) ); }
  $index = self::index();
  echo '<div class="wrap se-conversations"><header class="se-conv-brand"><img src="' . esc_url( plugins_url( 'assets/images/icon.svg', SITE_ESSENTIALS_FILE ) ) . '" width="48" height="48" alt=""><div><h1>' . esc_html__( 'Comment conversations', 'site-essentials' ) . '</h1><p>' . esc_html__( 'Read questions and replies together. The WordPress list remains available for bulk actions, spam, trash and special comment types.', 'site-essentials' ) . '</p></div></header><hr class="wp-header-end">'; $this->switcher( true );
  if ( is_wp_error( $index ) ) { echo '<p>' . esc_html( $index->get_error_message() ) . ' <a href="' . esc_url( admin_url( 'edit-comments.php?comment_status=all' ) ) . '">' . esc_html__( 'WordPress list', 'site-essentials' ) . '</a></p></div>'; return; }
  $search = wp_html_excerpt( self::text( $_GET, 's' ), 200, '' ); $filter = 'hold' === self::text( $_GET, 'status' ) ? 'hold' : 'all';
  $matches = $search ? self::search( $search, $index ) : array(); $roots = array(); $permissions = array();
  foreach ( $index['roots'] as $id => $thread ) {
   $post = $thread['post']; if ( ! isset( $permissions[ $post ] ) ) { $permissions[ $post ] = current_user_can( 'edit_post', $post ); }
   if ( ! $permissions[ $post ] || 'hold' === $filter && ! $thread['pending'] || $search && ! isset( $matches[ $id ] ) ) { continue; } $roots[ $id ] = $thread;
  }
  $pages = max( 1, (int) ceil( count( $roots ) / 20 ) ); $page = min( $pages, max( 1, absint( self::text( $_GET, 'paged' ) ) ) ); $visible = array_slice( $roots, ( $page - 1 ) * 20, 20, true );
  $selected = absint( self::text( $_GET, 'thread' ) ); $explicit = (bool) $selected;
  if ( ! $selected ) { $selected = (int) ( array_key_first( $visible ) ?? 0 ); }
  if ( ! isset( $roots[ $selected ] ) ) { $selected = 0; }
  $args = array( 'thread' => $selected, 'status' => $filter, 's' => $search, 'paged' => $page );
  if ( $explicit ) { echo '<div class="se-conv-open">'; }
  $notice = self::text( $_GET, 'notice' );
  $messages = array( 'saved' => __( 'The action was saved.', 'site-essentials' ), 'reply_pending' => __( 'Your reply was saved and is awaiting approval.', 'site-essentials' ), 'reply_spam' => __( 'Your reply was saved as spam. Review it in the WordPress spam list.', 'site-essentials' ), 'reply_other' => __( 'Your reply was saved outside this conversation. Review it in the WordPress list.', 'site-essentials' ) );
  if ( isset( $messages[ $notice ] ) ) {
   echo '<div class="notice ' . ( 'saved' === $notice ? 'notice-success' : 'notice-warning' ) . ' inline"><p>' . esc_html( $messages[ $notice ] );
   if ( in_array( $notice, array( 'reply_spam', 'reply_other' ), true ) ) { echo ' <a href="' . esc_url( admin_url( 'reply_spam' === $notice ? 'edit-comments.php?comment_status=spam' : 'edit-comments.php?comment_status=all' ) ) . '">' . esc_html__( 'WordPress list', 'site-essentials' ) . '</a>'; }
   echo '</p></div>';
  }
  if ( class_exists( '\Antispam_Bee', false ) || defined( 'AntispamBee\\PLUGIN_VERSION' ) ) {
   echo '<p class="se-conv-antispam">' . esc_html__( 'Antispam Bee is active. Spam stays outside conversations; available detection reasons are shown in the WordPress list.', 'site-essentials' ) . ' <a href="' . esc_url( admin_url( 'edit-comments.php?comment_status=spam' ) ) . '">' . esc_html__( 'Review spam', 'site-essentials' ) . '</a></p>';
  }
  echo '<div class="se-conv-toolbar"><form method="get" action="' . esc_url( admin_url( 'edit-comments.php' ) ) . '"><input type="hidden" name="page" value="' . esc_attr( self::SLUG ) . '"><label for="se-conv-search">' . esc_html__( 'Search conversations', 'site-essentials' ) . '</label> <input id="se-conv-search" type="search" name="s" maxlength="200" value="' . esc_attr( $search ) . '"><label class="screen-reader-text" for="se-conv-status">' . esc_html__( 'Filter conversations', 'site-essentials' ) . '</label> <select id="se-conv-status" name="status"><option value="all">' . esc_html__( 'All conversations', 'site-essentials' ) . '</option><option value="hold"' . selected( $filter, 'hold', false ) . '>' . esc_html__( 'Awaiting approval', 'site-essentials' ) . '</option></select> <button class="button">' . esc_html__( 'Search', 'site-essentials' ) . '</button></form></div><div class="se-conv-layout"><aside class="se-conv-list" aria-label="' . esc_attr__( 'Conversations', 'site-essentials' ) . '">';
  $this->list_pagination( $page, $pages, array( 's' => $search, 'status' => $filter ) );
  $scroll_scope = hash( 'sha256', get_current_blog_id() . ':' . get_current_user_id() );
  $scroll_state = hash( 'sha256', wp_json_encode( array( $page, $search, $filter ) ) );
  echo '<div class="se-conv-list-scroll" tabindex="0" role="region" aria-label="' . esc_attr__( 'Conversations', 'site-essentials' ) . '" data-scroll-scope="' . esc_attr( $scroll_scope ) . '" data-scroll-state="' . esc_attr( $scroll_state ) . '">';
  $seen = (array) get_user_meta( get_current_user_id(), self::meta_key( 'seen' ), true ); $baseline = get_user_meta( get_current_user_id(), self::meta_key( 'baseline' ), true );
  if ( '' === $baseline ) { $baseline = max( array_merge( array( 0 ), array_keys( $index['nodes'] ) ) ); }
  $preview = get_comments( array( 'comment__in' => array_keys( $visible ) ?: array( 0 ), 'number' => 20, 'status' => 'all', 'type' => 'comment', 'update_comment_meta_cache' => false ) ); $lookup = array(); foreach ( $preview as $c ) { $lookup[ $c->comment_ID ] = $c; }
  foreach ( $visible as $id => $thread ) {
   $c = $lookup[ $id ] ?? null; if ( ! $c || ! current_user_can( 'edit_comment', $id ) ) { continue; }
   echo '<a class="se-conv-item' . ( $id === $selected ? ' is-selected' : '' ) . '" href="' . esc_url( self::url( array_merge( $args, array( 'thread' => $id ) ) ) ) . '"' . ( $id === $selected ? ' aria-current="page"' : '' ) . '><strong>' . esc_html( get_the_title( $thread['post'] ) ) . '</strong><span class="se-conv-meta">' . esc_html( $c->comment_author ) . ' · ' . esc_html( number_format_i18n( count( $thread['ids'] ) ) ) . '</span><span class="se-conv-preview">' . esc_html( wp_trim_words( wp_strip_all_tags( $c->comment_content ), 19 ) ) . '</span><small>' . esc_html( get_date_from_gmt( $thread['date'], get_option( 'date_format' ) ) ) . ( $thread['pending'] ? ' · ' . esc_html( number_format_i18n( $thread['pending'] ) ) . ' ' . esc_html__( 'Awaiting approval', 'site-essentials' ) : '' ) . ( $thread['latest'] > (int) ( $seen[ $id ] ?? $baseline ) ? ' · <span class="se-conv-new">' . esc_html__( 'New', 'site-essentials' ) . '</span>' : '' ) . '</small></a>';
  }
  if ( ! $visible ) { echo '<p>' . esc_html__( 'No matching conversations.', 'site-essentials' ) . '</p>'; }
  echo '</div></aside><section class="se-conv-detail" tabindex="0" aria-label="' . esc_attr__( 'Selected conversation', 'site-essentials' ) . '">';
  if ( $selected ) {
   echo '<header class="se-conv-detailhead"><a class="se-conv-mobile-back" href="' . esc_url( self::url( array( 's' => $search, 'status' => $filter, 'paged' => $page ) ) ) . '">' . esc_html__( 'Back to conversations', 'site-essentials' ) . '</a><h2>' . esc_html( get_the_title( $roots[ $selected ]['post'] ) ) . '</h2>';
   $permalink = get_permalink( $roots[ $selected ]['post'] ); if ( $permalink ) { echo '<a href="' . esc_url( $permalink ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'View post', 'site-essentials' ) . '</a>'; } echo '</header>';
   $order = self::order( $selected, $index ); $ids = array_keys( $order ); $parts = max( 1, (int) ceil( count( $ids ) / 100 ) ); $part = min( $parts, max( 1, absint( self::text( $_GET, 'part' ) ) ) ); $slice = array_slice( $ids, ( $part - 1 ) * 100, 100 );
   if ( ! in_array( $selected, $slice, true ) ) { array_unshift( $slice, $selected ); }
   $positions = array(); foreach ( $ids as $offset => $id ) { $positions[ $id ] = 1 + (int) floor( $offset / 100 ); }
   $comments = get_comments( array( 'comment__in' => $slice, 'number' => 101, 'orderby' => 'comment__in', 'status' => 'all', 'type' => 'comment', 'update_comment_meta_cache' => false ) );
   foreach ( $comments as $c ) { if ( in_array( $c->comment_approved, array( '0', '1' ), true ) && (int) $c->comment_post_ID === $roots[ $selected ]['post'] ) { $this->comment( $c, $order[ $c->comment_ID ], $positions, $args ); } }
   $this->pagination( $part, $parts, $args, 'part' );
   echo '<div id="se-conv-read"' . ( 1 === $parts ? ' data-auto-read' : '' ) . '>';  $this->action( $selected, 'read', $parts > 1 ? __( 'Mark entire conversation as read', 'site-essentials' ) : __( 'Mark as read', 'site-essentials' ) ); echo '</div>';
  } else { echo '<p>' . esc_html__( 'Choose a conversation.', 'site-essentials' ) . '</p>'; }
  echo '</section></div>' . ( $explicit ? '</div>' : '' ) . '</div>';
  $this->footer();
 }
 /** Render compact documentation/navigation links without duplicating the brand icon.
  * @return void
  */
 private function footer(): void {
  $de = str_starts_with( determine_locale(), 'de' );
  echo '<footer class="se-conv-footer"><strong>Site Essentials</strong> ' . esc_html( SITE_ESSENTIALS_VERSION ) . ' · <a href="' . esc_url( 'https://github.com/deckerweb/site-essentials/wiki/' . ( $de ? 'Home-de' : 'Home' ) ) . '">' . esc_html__( 'Documentation', 'site-essentials' ) . '</a> · <a href="' . esc_url( 'https://deckerwebplugins.com/' . ( $de ? 'de' : 'en' ) . '/plugins/site-essentials/' ) . '">' . esc_html__( 'Plugin website', 'site-essentials' ) . '</a><p>© 2026 <a href="' . esc_url( 'https://deckerwebplugins.com/' . ( $de ? 'de' : 'en' ) . '/' ) . '">David Decker – DECKERWEB</a></p></footer>';
 }
 /** Render list navigation outside the scrolling entries. GET works without JavaScript.
  * @param int $page Current page.
  * @param int $pages Page count.
  * @param array $args Search and filter state.
  * @return void
  */
 private function list_pagination( int $page, int $pages, array $args ): void {
  echo '<nav class="se-conv-list-pages" aria-label="' . esc_attr__( 'Conversation pages', 'site-essentials' ) . '"><div class="se-conv-page-links">';
  foreach ( array( -1 => __( 'Previous', 'site-essentials' ), 1 => __( 'Next', 'site-essentials' ) ) as $step => $label ) {
   $target = $page + $step;
   echo $target >= 1 && $target <= $pages ? '<a href="' . esc_url( self::url( array_merge( $args, array( 'paged' => $target ) ) ) ) . '">' . esc_html( $label ) . '</a>' : '<span aria-disabled="true">' . esc_html( $label ) . '</span>';
  }
  echo '</div><form method="get" action="' . esc_url( admin_url( 'edit-comments.php' ) ) . '"><input type="hidden" name="page" value="' . esc_attr( self::SLUG ) . '">';
  foreach ( $args as $key => $value ) { echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">'; }
  echo '<label for="se-conv-page">' . esc_html__( 'Page', 'site-essentials' ) . '</label> <input id="se-conv-page" type="number" name="paged" min="1" max="' . esc_attr( $pages ) . '" value="' . esc_attr( $page ) . '"> <span>/ ' . esc_html( number_format_i18n( $pages ) ) . '</span> <button class="button">' . esc_html__( 'Go', 'site-essentials' ) . '</button></form></nav>';
 }
 /** Render bounded previous/next links without depending on JavaScript.
  * @param int $page Current page.
  * @param int $pages Page count.
  * @param array $args Fixed route state.
  * @param string $key Page parameter.
  * @return void
  */
 private function pagination( int $page, int $pages, array $args, string $key ): void {
  echo '<nav class="se-conv-pages" aria-label="' . esc_attr__( 'Pagination', 'site-essentials' ) . '">';
  if ( $page > 1 ) { echo '<a href="' . esc_url( self::url( array_merge( $args, array( $key => $page - 1 ) ) ) ) . '">' . esc_html__( 'Previous', 'site-essentials' ) . '</a>'; }
  echo '<span>' . esc_html( $page . ' / ' . $pages ) . '</span>';
  if ( $page < $pages ) { echo '<a href="' . esc_url( self::url( array_merge( $args, array( $key => $page + 1 ) ) ) ) . '">' . esc_html__( 'Next', 'site-essentials' ) . '</a>'; } echo '</nav>';
 }
}
