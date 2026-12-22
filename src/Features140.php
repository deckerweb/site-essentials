<?php
/** Focused native controls for Site Essentials 1.4. @package SiteEssentials */
namespace Deckerweb\SiteEssentials;
defined( 'ABSPATH' ) || exit;
/** Keeps optional changes on native hooks and preserves source data. */
final class Features140 {
 /** Register optional controls; explicit pre-existing constants always win.
  * @return void */
 public function boot(): void {
  $autosave = (int) Settings::get( 'autosave_interval' ); $trash = (int) Settings::get( 'trash_days' );
  if ( $autosave > 0 && ! defined( 'AUTOSAVE_INTERVAL' ) ) { define( 'AUTOSAVE_INTERVAL', $autosave ); }
  if ( $trash > 0 && ! defined( 'EMPTY_TRASH_DAYS' ) ) { define( 'EMPTY_TRASH_DAYS', $trash ); }
  if ( Settings::get( 'skip_bundled_themes' ) && ! defined( 'CORE_UPGRADE_SKIP_NEW_BUNDLED' ) ) { define( 'CORE_UPGRADE_SKIP_NEW_BUNDLED', true ); }
  add_action( 'init', array( $this, 'page_excerpts' ), 20 );
  add_action( 'admin_bar_menu', array( $this, 'toolbar' ), 999 );
  add_filter( 'comment_form_default_fields', array( $this, 'comment_fields' ) );
  add_filter( 'get_comment_author_link', array( $this, 'author_link' ), 20, 3 );
  add_filter( 'comment_notification_recipients', array( $this, 'recipients' ) );
  add_filter( 'comment_moderation_recipients', array( $this, 'recipients' ) );
  add_filter( 'password_change_email', array( $this, 'contact' ), 20 );
  add_filter( 'email_change_email', array( $this, 'contact' ), 20 );
  add_filter( 'pre_update_option_cron', array( $this, 'cron' ) );
 }
 /** Add native page excerpt support only when explicitly selected.
  * Other providers retain ownership of their support and saved content.
  * @return void
  */
 public function page_excerpts(): void {
  if ( Settings::get( 'page_excerpts' ) && post_type_exists( 'page' ) && ! post_type_supports( 'page', 'excerpt' ) ) { add_post_type_support( 'page', 'excerpt' ); }
 }
 /** Hide only the toolbar entry, without deregistering scripts or commands.
  *
  * @param \WP_Admin_Bar $bar Native toolbar.
  * @return void
  */
 public function toolbar( \WP_Admin_Bar $bar ): void { if ( Settings::get( 'command_palette_link' ) ) { $bar->remove_node( 'command-palette' ); } }
 /** Remove only the native website field; custom forms remain independent.
  *
  * @param array $fields Native comment fields.
  * @return array Filtered fields.
  */
 public function comment_fields( array $fields ): array { if ( Settings::get( 'comment_website_field' ) ) { unset( $fields['url'] ); } return $fields; }
 /** Return the escaped displayed name without its stored website link.
  *
  * @param string $link Existing rendered link.
  * @param string $author Displayed name.
  *
  * @param int $id Comment ID.
  * @return string Safe displayed name or existing link.
  */
 public function author_link( string $link, string $author, int $id ): string { return Settings::get( 'comment_author_link' ) ? esc_html( $author ) : $link; }
 /** Replace recipients only for an already enabled native notification.
  *
  * @param array $recipients Existing recipient addresses.
  * @return array Addresses.
  */
 public function recipients( array $recipients ): array {
  $value = Settings::get( 'comment_recipients' );
  return is_string( $value ) && '' !== $value ? array_map( 'trim', explode( ',', $value ) ) : $recipients;
 }
 /** Substitute only the native contact placeholder, leaving the message intact.
  *
  * @param array $email Native account-change message.
  * @return array Message.
  */
 public function contact( array $email ): array {
  $contact = Settings::get( 'notification_contact' );
  if ( is_email( $contact ) && isset( $email['message'] ) && is_string( $email['message'] ) ) { $email['message'] = str_replace( '###ADMIN_EMAIL###', $contact, $email['message'] ); }
  return $email;
 }
 /** Prune only strictly empty containers from the same pending cron write.
  * No separate database write, scan during page rendering, or removal of events.
  *
  * @param mixed $value Proposed native cron option.
  * @return mixed Pruned value.
  */
 public function cron( $value ) {
  if ( ! Settings::get( 'cron_empty' ) || ! is_array( $value ) ) { return $value; }
  foreach ( $value as $stamp => $hooks ) {
   if ( ! is_numeric( $stamp ) || ! is_array( $hooks ) ) { continue; }
   foreach ( $hooks as $hook => $events ) { if ( array() === $events ) { unset( $hooks[ $hook ] ); } }
   if ( array() === $hooks ) { unset( $value[ $stamp ] ); } else { $value[ $stamp ] = $hooks; }
  }
  return $value;
 }
}
