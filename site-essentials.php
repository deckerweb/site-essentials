<?php
/**
 * Plugin Name: Site Essentials
 * Plugin URI: https://deckerwebplugins.com/en/plugins/site-essentials/
 * Description: Configure WordPress core behavior with focused controls, reusable presets and site-specific settings.
 * Version: 1.4.0
 * Requires at least: 7.1
 * Requires PHP: 8.2
 * Author: David Decker – DECKERWEB
 * Author URI: https://deckerwebplugins.com/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: site-essentials
 * Domain Path: /languages/
 * Update URI: https://github.com/deckerweb/site-essentials
 * GitHub Plugin URI: https://github.com/deckerweb/site-essentials
 *
 * Copyright © 2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'SITE_ESSENTIALS_FILE', __FILE__ );
define( 'SITE_ESSENTIALS_VERSION', '1.4.0' );
define( 'SITE_ESSENTIALS_ASSET_VERSION', '1.4.0' );
foreach ( array( 'CommentPresentation', 'Features140', 'Network140', 'AvatarTakeover140', 'GravatarImport', 'GeneratedAvatar', 'Conversations', 'Features130', 'ContentOverview', 'Schema', 'WriteLock', 'Settings', 'Presets', 'Collections', 'Runtime', 'Media', 'AlternativeTargets', 'MenuInterface', 'Access', 'Appearance', 'CoreExtras', 'Comfort', 'RuleStatus', 'SitePanels', 'DashboardInfo', 'DefaultAvatar', 'MediaComfort', 'Essentials110', 'Menus110', 'Storage110', 'Maintenance', 'MaintenanceLegal', 'MaintenanceAccess', 'Health120', 'Abilities120', 'Blog', 'PhpInfo', 'WebsiteChecks', 'PublicChecks', 'EditorEmbeds', 'SiteIdentity', 'CommentsOff', 'Avatars', 'Reports', 'Integrations', 'Updates', 'Admin' ) as $site_essentials_class ) {
 require_once __DIR__ . '/src/' . $site_essentials_class . '.php';
}
\Deckerweb\SiteEssentials\Features130::boot();
( new \Deckerweb\SiteEssentials\ContentOverview() )->boot();
require_once __DIR__ . '/includes/deckerweb-plugin-library/bootstrap.php';
deckerweb_library_register_v2( __FILE__, array(), __DIR__ . '/includes/deckerweb-plugin-library' );
register_activation_hook( __FILE__, array( '\Deckerweb\SiteEssentials\Settings', 'activate' ) );
add_action( 'plugins_loaded', static function (): void {
 ( new \Deckerweb\SiteEssentials\CommentPresentation() )->boot();
 ( new \Deckerweb\SiteEssentials\Features140() )->boot();
 ( new \Deckerweb\SiteEssentials\Network140() )->boot();
 ( new \Deckerweb\SiteEssentials\AvatarTakeover140() )->boot();
 ( new \Deckerweb\SiteEssentials\GravatarImport() )->boot();
 ( new \Deckerweb\SiteEssentials\Runtime() )->boot();
 ( new \Deckerweb\SiteEssentials\Media() )->boot();
 ( new \Deckerweb\SiteEssentials\AlternativeTargets() )->boot();
 ( new \Deckerweb\SiteEssentials\MenuInterface() )->boot();
 ( new \Deckerweb\SiteEssentials\Access() )->boot();
 ( new \Deckerweb\SiteEssentials\Appearance() )->boot();
 ( new \Deckerweb\SiteEssentials\CoreExtras() )->boot();
 ( new \Deckerweb\SiteEssentials\Comfort() )->boot();
 ( new \Deckerweb\SiteEssentials\SitePanels() )->boot();
 ( new \Deckerweb\SiteEssentials\DashboardInfo() )->boot();
 ( new \Deckerweb\SiteEssentials\DefaultAvatar() )->boot();
 ( new \Deckerweb\SiteEssentials\MediaComfort() )->boot();
 ( new \Deckerweb\SiteEssentials\Essentials110() )->boot();
 ( new \Deckerweb\SiteEssentials\Menus110() )->boot();
 ( new \Deckerweb\SiteEssentials\Storage110() )->boot();
 ( new \Deckerweb\SiteEssentials\Maintenance() )->boot();
 ( new \Deckerweb\SiteEssentials\MaintenanceAccess() )->boot();
 ( new \Deckerweb\SiteEssentials\Health120() )->boot();
 ( new \Deckerweb\SiteEssentials\Abilities120() )->boot();
 ( new \Deckerweb\SiteEssentials\Blog() )->boot();
 ( new \Deckerweb\SiteEssentials\PhpInfo() )->boot();
 ( new \Deckerweb\SiteEssentials\WebsiteChecks() )->boot();
 ( new \Deckerweb\SiteEssentials\PublicChecks() )->boot();
 ( new \Deckerweb\SiteEssentials\EditorEmbeds() )->boot();
 ( new \Deckerweb\SiteEssentials\SiteIdentity() )->boot();
 ( new \Deckerweb\SiteEssentials\CommentsOff() )->boot();
 ( new \Deckerweb\SiteEssentials\Conversations() )->boot();
 ( new \Deckerweb\SiteEssentials\Avatars() )->boot();
 ( new \Deckerweb\SiteEssentials\Integrations() )->boot();
 if ( is_admin() ) { ( new \Deckerweb\SiteEssentials\Admin() )->boot(); }

} );
add_action( 'init', static function (): void {
 load_plugin_textdomain( 'site-essentials', false, dirname( plugin_basename( SITE_ESSENTIALS_FILE ) ) . '/languages/' );
} );

add_action( 'init', array( '\Deckerweb\SiteEssentials\Updates', 'register' ), 20 );

register_deactivation_hook( __FILE__, array( \Deckerweb\SiteEssentials\Storage110::class, 'deactivate' ) );

register_deactivation_hook( __FILE__, array( \Deckerweb\SiteEssentials\Features130::class, 'deactivate' ) );
