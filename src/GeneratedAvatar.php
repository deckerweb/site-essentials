<?php
/** Small deterministic local replacement images without remote assets or stored files. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Uses public names for initials and private site-keyed identities for geometry/colors. */
final class GeneratedAvatar {
 /** Resolve the public name and a private identity without using email text as initials.
  * @param mixed $identity Supported native user, post, comment, numeric ID or email.
  * @return array{string,string} Private identity and publicly available display name.
  */
 private static function person( $identity ): array {
  if ( $identity instanceof \WP_Comment ) {
   if ( $identity->user_id ) { return self::person( (int) $identity->user_id ); }
   $name = $identity->comment_author; $email = strtolower( trim( $identity->comment_author_email ) );
   return array( is_email( $email ) ? 'email:' . $email : ( $name ? 'name:' . $name : '' ), $name );
  }
  if ( $identity instanceof \WP_Post ) { return self::person( (int) $identity->post_author ); }
  if ( $identity instanceof \WP_User ) { return array( 'user:' . $identity->ID, $identity->display_name ); }
  if ( is_int( $identity ) || ( is_string( $identity ) && ctype_digit( $identity ) ) ) { $user = get_userdata( (int) $identity ); return $user ? self::person( $user ) : array( '', '' ); }
  if ( is_string( $identity ) && is_email( $identity ) ) {
   $user = Avatars::email_user( $identity );
   return $user ? self::person( $user ) : array( 'email:' . strtolower( trim( $identity ) ), '' );
  }
  return array( '', '' );
 }
 /** Extract at most two letter/number initials from the public name only.
  * @param string $name Public display name.
  * @return string Plain initials or empty when no suitable name exists.
  */
 public static function initials( string $name ): string {
  $name = wp_strip_all_tags( html_entity_decode( $name, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
  if ( str_contains( $name, '@' ) ) { return ''; }
  preg_match_all( '/[\p{L}\p{N}][\p{L}\p{N}\p{M}]*/u', $name, $words );
  if ( empty( $words[0] ) ) { return ''; }
  $first = wp_html_excerpt( $words[0][0], 1, '' );
  $last = count( $words[0] ) > 1 ? wp_html_excerpt( end( $words[0] ), 1, '' ) : '';
  $text = $first . $last;
  return wp_html_excerpt( function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $text, 'UTF-8' ) : strtoupper( $text ), 2, '' );
 }
 /** Render a trusted data SVG from fixed shapes or escaped public-name initials.
  * No raw identifier, email hash, external resource or font URL appears in the SVG.
  * @param string $identity Private identity input, never output directly.
  * @param string $name Public display name, used only in initials mode.
  * @param string $style initials or pattern.
  * @return string Local data URI, empty for an unknown identity/name/style.
  */
 public static function image( string $identity, string $name, string $style ): string {
  if ( '' === $identity || ! in_array( $style, array( 'initials', 'pattern' ), true ) ) { return ''; }
  $key = hash_hmac( 'sha256', get_current_blog_id() . '|' . $identity, wp_salt( 'auth' ) );
  $colors = array( '#244b63', '#355e3b', '#654579', '#75483d', '#325f65', '#645c28', '#554a85', '#714664' );
  $color = $colors[ hexdec( $key[0] ) % count( $colors ) ];
  if ( 'initials' === $style ) {
   $text = self::initials( $name ); if ( '' === $text ) { return ''; }
   $body = '<rect width="128" height="128" fill="' . $color . '"/><text x="64" y="84" text-anchor="middle" font-family="system-ui,sans-serif" font-size="54" font-weight="600" fill="#fff">' . esc_html( $text ) . '</text>';
  } else {
   $body = '<rect width="128" height="128" fill="#f0f3f5"/>';
   for ( $row = 0; $row < 5; $row++ ) {
    for ( $col = 0; $col < 3; $col++ ) {
     // Force the center on so every identity produces a visible, symmetric motif.
     if ( ! ( hexdec( $key[ 1 + $row * 3 + $col ] ) & 1 ) && ! ( 2 === $row && 2 === $col ) ) { continue; }
     foreach ( 2 === $col ? array( $col ) : array( $col, 4 - $col ) as $x ) { $body .= '<rect x="' . ( 14 + 20 * $x ) . '" y="' . ( 14 + 20 * $row ) . '" width="20" height="20" fill="' . $color . '"/>'; }
    }
   }
  }
  return 'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128">' . $body . '</svg>' );
 }
 /** Generate only a replacement; personal images are resolved by the caller first.
  * @param mixed $identity Supported native identity.
  * @param string $style Selected generated style.
  * @return string Local image URI or empty, requiring the ordinary SE placeholder.
  */
 public static function url( $identity, string $style ): string { list( $key, $name ) = self::person( $identity ); return self::image( $key, $name, $style ); }
}
