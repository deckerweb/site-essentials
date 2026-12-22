<?php
/** Optional author labels and focused FluentComments compatibility. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Preserve native data and third-party moderation while controlling presentation. */
final class CommentPresentation {
 /** Register small presentation callbacks without requiring FluentComments.
  * @return void
  */
 public function boot(): void {
  add_action( 'show_user_profile', array( $this, 'profile' ) );
  add_action( 'edit_user_profile', array( $this, 'profile' ) );
  add_action( 'personal_options_update', array( $this, 'save_profile' ) );
  add_action( 'edit_user_profile_update', array( $this, 'save_profile' ) );
  add_filter( 'comment_text', array( $this, 'author_badge' ), 99, 2 );
  add_action( 'wp_enqueue_scripts', array( $this, 'assets' ) );
  add_filter( 'fluent_comments/accepts_submission', array( $this, 'fluent_accepts' ), 99, 2 );
  add_filter( 'comments_pre_query', array( $this, 'fluent_query' ), 99, 2 );
  add_filter( 'pre_do_shortcode_tag', array( $this, 'fluent_shortcode' ), 99, 4 );
  add_filter( 'pre_render_block', array( $this, 'fluent_block' ), 99, 2 );
 }
 /** Detect only FluentComments' public AJAX actions, not unrelated admin work.
  * @return bool
  */
 private function public_context(): bool {
  if ( ! is_admin() ) { return true; }
  if ( ! wp_doing_ajax() ) { return false; }
  foreach ( array( 'fluent_comment_list', 'fluent_comment_post', 'fluent_comment_session' ) as $action ) {
   if ( doing_action( 'wp_ajax_' . $action ) || doing_action( 'wp_ajax_nopriv_' . $action ) ) { return true; }
  }
  return false;
 }
 /** Identify a real account belonging to the respective post author, at any depth.
  * @param string $text Already filtered comment HTML.
  * @param mixed $comment Native comment object, ID or absent context.
  * @return string HTML with at most one label.
  */
 public function author_badge( string $text, $comment = null ): string {
  if ( Settings::get( 'comments_disabled' ) || ! $this->public_context() || ! $comment ) { return $text; }
  $comment = get_comment( $comment );
  if ( ! $comment || str_contains( $text, 'class="se-comment-post-author"' ) || str_contains( $text, 'class="se-comment-team"' ) ) { return $text; }
  $html = '';
  foreach ( self::labels( $comment, false ) as $kind => $label ) { $html .= '<span class="se-comment-' . ( 'author' === $kind ? 'post-author' : 'team' ) . '">' . esc_html( $label ) . '</span> '; }
  return $html . $text;
 }
 /** Load a small frontend-only stylesheet when the option can have an effect.
  * @return void
  */
 public function assets(): void {
  if ( ( Settings::get( 'comment_post_author_badge' ) || Settings::get( 'comment_team_badge' ) ) && ! Settings::get( 'comments_disabled' ) ) { wp_enqueue_style( 'se-comment-author', plugins_url( 'assets/comment-author.css', SITE_ESSENTIALS_FILE ), array(), SITE_ESSENTIALS_ASSET_VERSION ); }
 }
 /** Return a site-scoped metadata key; profiles never grant label eligibility.
  * @return string
  */
 public static function profile_key(): string { return '_site_essentials_comment_labels_' . get_current_blog_id(); }
 /** Resolve profile, site default and translated standard, in that order.
  * @param int $user User ID.
  * @param string $kind Internal author/team identifier.
  * @return string Plain label.
  */
 public static function label( int $user, string $kind ): string {
  $meta = get_user_meta( $user, self::profile_key(), true );
  $profile = is_array( $meta ) && is_string( $meta[ $kind ] ?? null ) ? self::clean( $meta[ $kind ] ) : '';
  $site = self::clean( (string) Settings::get( 'comment_' . $kind . '_label' ) );
  return '' !== $profile ? $profile : ( '' !== $site ? $site : ( 'author' === $kind ? __( 'Post author', 'site-essentials' ) : __( 'Moderation team', 'site-essentials' ) ) );
 }
 /** Resolve only genuine account/post relationships, without name/email guesses.
  * @param \WP_Comment $comment Native comment.
  * @param bool $admin Whether rendering the admin conversation view.
  * @return array Labels keyed by their verified meaning.
  */
 public static function labels( \WP_Comment $comment, bool $admin ): array {
  if ( Settings::get( 'comments_disabled' ) || ! $comment->user_id || ! in_array( $comment->comment_type, array( '', 'comment' ), true ) ) { return array(); }
  $user = (int) $comment->user_id; if ( ! get_userdata( $user ) ) { return array(); }
  $post = get_post( $comment->comment_post_ID ); $labels = array();
  if ( Settings::get( $admin ? 'conversation_author' : 'comment_post_author_badge' ) && $post && (int) $post->post_author === $user ) { $labels['author'] = self::label( $user, 'author' ); }
  if ( Settings::get( $admin ? 'conversation_team' : 'comment_team_badge' ) && user_can( $user, 'moderate_comments' ) && ( ! $labels || Settings::get( 'comment_double_badges' ) ) ) { $labels['team'] = self::label( $user, 'team' ); }
  return $labels;
 }
 /** Limit profile text without allowing HTML or multiline content.
  * @param string $value Candidate label.
  * @return string Plain label of at most 40 Unicode characters.
  */
 private static function clean( string $value ): string { return trim( wp_html_excerpt( sanitize_text_field( $value ), 40, '' ) ); }
 /** Restrict site-scoped overrides to administrators permitted to edit this user.
  * @param int $id Target account.
  * @return bool
  */
 private function can_edit( int $id ): bool { return (bool) get_userdata( $id ) && ! is_network_admin() && current_user_can( 'manage_options' ) && current_user_can( 'edit_user', $id ) && ( ! is_multisite() || is_user_member_of_blog( $id ) ); }
 /** Render overrides in the native profile form; empty inherits the site default.
  * @param \WP_User $user Edited account.
  * @return void
  */
 public function profile( \WP_User $user ): void {
  if ( ! $this->can_edit( (int) $user->ID ) ) { return; }
  $meta = get_user_meta( $user->ID, self::profile_key(), true ); $meta = is_array( $meta ) ? $meta : array();
  echo '<h2>' . esc_html__( 'Comment labels (Site Essentials)', 'site-essentials' ) . '</h2><p>' . esc_html__( 'Overrides for this website only. Empty fields inherit the SE default. Labels never grant authorship or moderation rights.', 'site-essentials' ) . '</p>';
  wp_nonce_field( 'se_comment_labels_' . get_current_blog_id() . '_' . $user->ID, 'se_comment_labels_nonce' );
  echo '<table class="form-table" role="presentation">';
  foreach ( array( 'author' => __( 'Post author label', 'site-essentials' ), 'team' => __( 'Moderation team label', 'site-essentials' ) ) as $kind => $title ) {
   echo '<tr><th><label for="se-label-' . esc_attr( $kind ) . '">' . esc_html( $title ) . '</label></th><td><input class="regular-text" id="se-label-' . esc_attr( $kind ) . '" name="se_comment_labels[' . esc_attr( $kind ) . ']" type="text" maxlength="40" value="' . esc_attr( self::clean( is_string( $meta[ $kind ] ?? null ) ? $meta[ $kind ] : '' ) ) . '"></td></tr>';
  }
  echo '</table>';
 }
 /** Save only site-scoped, explicitly submitted, protected administrator overrides.
  * @param int $id Edited account ID.
  * @return void
  */
 public function save_profile( int $id ): void {
  if ( ! $this->can_edit( $id ) || ! isset( $_POST['se_comment_labels_nonce'] ) || ! is_string( $_POST['se_comment_labels_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['se_comment_labels_nonce'] ) ), 'se_comment_labels_' . get_current_blog_id() . '_' . $id ) || ! isset( $_POST['se_comment_labels'] ) || ! is_array( $_POST['se_comment_labels'] ) ) { return; }
  $labels = array();
  foreach ( array( 'author', 'team' ) as $kind ) {
   if ( ! isset( $_POST['se_comment_labels'][ $kind ] ) || ! is_string( $_POST['se_comment_labels'][ $kind ] ) ) { return; }
   $labels[ $kind ] = trim( wp_html_excerpt( sanitize_text_field( wp_unslash( $_POST['se_comment_labels'][ $kind ] ) ), 40, '' ) );
  }
  update_user_meta( $id, self::profile_key(), $labels );
 }
 /** Whether SE hides stored public comments on this post, without deleting any data.
  * @param int $id Post ID.
  * @return bool
  */
 private function hidden( int $id ): bool {
  return (bool) Settings::get( 'comments_disabled' ) || ( Settings::get( 'blog_public' ) && 'post' === get_post_type( $id ) ) || ( Settings::get( 'hide_comments' ) && in_array( get_post_type( $id ), Settings::get( 'comment_types' ), true ) );
 }
 /** Preserve earlier restrictions and block submissions to posts hidden by SE.
  * @param mixed $allowed Existing submission decision.
  * @param \WP_Post $post Target post.
  * @return mixed Existing decision or denial.
  */
 public function fluent_accepts( $allowed, \WP_Post $post ) { return $this->hidden( (int) $post->ID ) ? false : $allowed; }
 /** Cover FluentComments' direct queries and AJAX list, which bypass comments_array.
  * @param mixed $pre Existing query short circuit.
  * @param \WP_Comment_Query $query Native query.
  * @return mixed Existing result or empty public result.
  */
 public function fluent_query( $pre, \WP_Comment_Query $query ) {
  if ( ! defined( 'FLUENT_COMMENTS_VERSION' ) || ! $this->public_context() ) { return $pre; }
  $id = absint( $query->query_vars['post_id'] ?? 0 );
  return $id && $this->hidden( $id ) ? ( $query->query_vars['count'] ? 0 : array() ) : $pre;
 }
 /** Hide FluentComments shortcodes along with native comments on the selected post.
  * @param mixed $pre Existing shortcode result.
  * @param string $tag Shortcode name.
  * @param mixed $attributes Shortcode attributes.
  * @param array $match Parser match, retained for the WordPress hook signature.
  * @return mixed Render short circuit.
  */
 public function fluent_shortcode( $pre, string $tag, $attributes, array $match ) {
  if ( 'fluent_comments' !== $tag || ! $this->public_context() ) { return $pre; }
  $id = (int) get_the_ID();
  return $this->hidden( $id ) ? '' : $pre;
 }
 /** Apply the same visibility rule to the FluentComments block.
  * @param mixed $pre Existing render short circuit.
  * @param array $block Parsed block.
  * @return mixed Render short circuit.
  */
 public function fluent_block( $pre, array $block ) {
  return 'fluent-comments/comments' === ( $block['blockName'] ?? '' ) && $this->public_context() && $this->hidden( (int) get_the_ID() ) ? '' : $pre;
 }
}
