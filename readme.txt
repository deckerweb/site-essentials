=== Site Essentials ===
Contributors: daveshine
Tags: admin, settings, multisite, cleanup
Requires at least: 7.1
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.4.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Configure WordPress core behavior with optional controls and reusable presets.

== Description ==

Site Essentials makes everyday work with WordPress easier. It brings useful tools together, clearly presents important website information, and helps you focus on the essentials of site management. You choose which features to use, saving steps and shaping the WordPress interface around the way you work.

= Feature highlights =

= Your WordPress. Your settings. =
Set up WordPress to suit your website. Clear options and prepared presets make configuration easier. You decide which settings apply and which features are active. Review a preset before applying it, save your choices and reuse proven configurations through import and export.

= Bring your existing settings along. =
Already using Unbloater, Falcon or both? The guided one-time takeover previews matching settings and highlights conflicts before you confirm changes. Configuration recovery remains available until a later settings save replaces the previous snapshot. You deactivate and remove the old plugins yourself. Recognizable stored settings from Falcon, Unbloater and Disable Comments can be reviewed even after deactivation. One User Avatar image assignments and its default image have a separate, selected-copy review. Unknown or ambiguous data is not guessed.

= Administration your clients can work with. =
Hide rarely needed areas and make important settings easier to understand. Control access to menus, widgets and the Customizer by role, with local exceptions for individual users. These personal exceptions stay on the website and are excluded from exports.

= Maintenance with a notice or your own page. =
Choose the built-in notice or a published WordPress page without a password. Save maintenance separately and preview the saved selection before enabling it. Visitors receive HTTP 503 with Retry-After; administrators retain access. Optionally allow selected logged-in staff roles. A private visitor link can last 1, 24 or 72 hours; its browser grant lasts no longer than 24 hours or the link expiry. Replacing or revoking the link invalidates existing grants. A link is not a login. It may appear in server logs or browser history; share over HTTPS with trusted reviewers only. The link is shown briefly only to the creating administrator. Access choices and links stay local and are not exported. Active Bricks, Elementor or Breakdance maintenance takes precedence. Clear or bypass page caches, including hosting/CDN caches, and check signed-out visitors and granted visitors separately. Anonymous REST restrictions are a separate option, off by default; they can interrupt forms, shops, webhooks and headless clients. Authenticated REST requests and valid private-link visitors retain native API access. AJAX and XML-RPC remain unchanged. This is not a complete privacy barrier and not a Coming Soon mode.

= Local avatars instead of external Gravatar requests. =
Use your own user images from the Media Library. When enabled, the local avatar module prevents Gravatar requests for avatar output. Optionally show the images in the user table. If a supported provider already supplies local avatars, Site Essentials hides and pauses its own avatar module.

= Keep important website settings in view. =
Get administrator reminders when search indexing is discouraged, and confirm an intentional decision. Also check for missing, unpublished or detectably empty privacy and imprint pages. These checks do not assess legal compliance or the quality of legal text.

= Several tasks. One shared place. =
Depending on the functions you need, Site Essentials can replace individual plugins: disable comments completely or selectively (Disable Comments and similar); use local avatars (One User Avatar and similar); set alternative post destinations and selectively copy existing Page Links To targets; or display a native WordPress maintenance page. This does not promise full feature parity. Page Links To target copying is separate from the Falcon/Unbloater settings takeover; other plugins’ data is copied only through the supported, explicitly confirmed reviews.

= Site Health you can understand =
Identify reliable sources, choose individual checks and omit selected information only from copied reports. The optional Dashboard overview shows cached results with a timestamp. Disabling a check does not fix its cause.

= Translation updates and read-only abilities =
Preview pending translation packages on the native Updates page without individual selection. Three native WordPress abilities explain settings, compare configurations and preview presets; they never apply changes.

= Further controls =

* Public robots.txt, sitemap and feed links; manual anonymous homepage and robots.txt response check without stored reports.

* Login language selector, administrator email confirmation and optional site-specific login logo link/text.
* Classic editor by content type, classic widget interface and a warning for existing block content.
* Separate automatic URL conversion and own oEmbed provider controls, preserving authored embeds and ordinary post links.
* Post editor fullscreen, welcome guide, block directory, bundled core patterns, remote pattern suggestions and template editing.
* Selected core dashboard widgets, toolbar entries and plain-text admin footer.
* Core fallback favicon removal preserves custom site icons.
* Generator, RSD, WLW, shortlinks and feed discovery; feed endpoints can return HTTP 404.
* Complete core comment shutdown with admin, templates, blocks, feeds, REST/XML-RPC and dedicated assets covered; private notes retained.
* Local avatars with site-specific assignments and bounded authorized profile uploads; no Gravatar fallback.
* Portable collections of selected custom presets; protected review, fresh local copies and collision-safe names.
* Comments by content type, optional hiding of existing frontend comments, conditional reply script and self-pingbacks.
* Emoji assets, public-visitor jQuery Migrate removal and XML-RPC HTTP 403.
* Heartbeat intervals by area and content type, revision limits and selective notifications.
* Four native command-palette navigation shortcuts; administrator Site Health information includes maintenance status and known overridden rules.
* Separate REST and oEmbed discovery controls; optional single-site file-editor permission protection.
* On-demand data-minimal diagnostics, read-only printable handover and separate local/network clearing.
* Documented presets contain explicitly entered names and notes plus an opaque export identifier. Do not enter private data.
* Five built-in presets, up to 20 named local presets, saved-state comparison, settings search, selective change previews, JSON merge/replace, export and one-step configuration rollback.
* Optional public Dashicons cleanup, PDF preview suppression, original WordPress spelling, simplified toolbar greeting, public search and author archive restrictions, capability-based core update notices, comment URL auto-link control and selected classic core widgets.
* Administrator-only website checks for discouraged indexing, assigned privacy pages and explicit or automatically detected imprint pages. Three reminder switches are enabled by default; they never change visibility or publish pages automatically.
* Separate native post management and public blog shutdown; optional plural/singular post names, with stored content and technical post type retained.
* Read-only administrator PHP information under Tools, expandable cache/extension/Suhosin support and optional PHP/memory footer.
* Optional native media list file-size display and sorting, with bounded site-local indexing; PDF, Word, Excel, PowerPoint, ZIP, OpenDocument, CSV and text filters in list and grid views.
* Optional native Widgets and Customizer admin-screen restrictions, preserving saved theme/sidebar settings and frontend output. Classic Bricks themes automatically hide native Site Editor menu links.
* Role-based native Widgets, Customizer and classic-menu access policies with local personal allow/block exceptions. Classic-menu delegation uses scoped native screen/AJAX permissions without changing stored role capabilities.
* Optionally hide selected core Tools menu links; direct access, Site Health, privacy tools and plugin pages remain available.
* Optional core AI opt-out with Connectors page restriction; credentials retained and independent plugin AI outside scope.
* Hide post-by-email and update-service settings independently, retaining configured values and their runtime behavior.
* Optional alternative post destinations for selected public content types; HTTP(S) and root-relative targets, reversible HTTP 302 redirects and retained editor/preview addresses.
* Administrator-only, paginated Page Links To destination preview and selected copying, preserving source metadata and skipping occupied, stale, unauthorized, unsafe or looping records.
* Optional website-wide native menu-field policies and removal of Bricks templates/taxonomies from navigation offers, retaining underlying user preferences and existing link values.

* Optional per-site maintenance using a published WordPress page, with the configured Classic or Block Editor, preview, HTTP 503 and cache guidance. Operational activation stays outside presets and imports.
* Optional local-avatar and user-ID columns, fixed date/time explanations and adjustable Customizer CSS editor width.
* Four navigation groups, clearer labels, a save-button change indicator and separate pattern/font menu hiding.
* Reviewed one-time Falcon and Unbloater takeover with explicit conflict choices and previous-configuration recovery.

Includes deckerweb Library 1.3.0 and deckerweb GitHub Release Updater 2.4.0, GPL-2.0-or-later, by David Decker. Library online catalog access is optional and initially off. The updater checks the configured GitHub repository through normal WordPress update checks; request metadata such as your server IP is sent to GitHub. No analytics or remote fonts are included. This direct-distribution package is not a WordPress.org build.

== Administration conveniences ==

Menus, without rebuilding them.
Enable menu duplication under Admin interface. The copy keeps native link properties, hierarchy and Site Essentials visibility, but receives no menu location. Third-party metadata is not copied. Visibility choices apply only to classic menus and do not protect target pages. Hidden parents also hide their descendants; page caches must distinguish login status.

User information, kept small.
User and content IDs offer a copy button with selectable-text fallback. Optional last-login collection stores only one successful interactive-login timestamp per user and website. Existing sessions do not update it. No IP address or history is stored. Only administrators with user-list permission see timestamps. WordPress personal-data tools can export and erase them; disabling collection retains existing timestamps, uninstall removes them.

Media trash: inspect before changing configuration.
The optional status card reads MEDIA_TRASH and EMPTY_TRASH_DAYS without editing wp-config.php. Enable native media trash only through server configuration before WordPress loads, respecting existing definitions and retention. A zero retention disables trash. Files in trash remain stored and may remain directly accessible; this is not a backup or privacy barrier. Explicit permanent deletion can bypass trash. On Multisite, constants normally apply across the installation.

Storage diagnosis without a live scan.
Enable daily local upload-storage diagnosis under Media library and view the cached result in Tools → System information and storage. Requests never scan directories while displaying the result. Measurements stop at 10,000 entries, 512 directories or two seconds. An incomplete or unavailable result is labeled without a partial total. Manual refresh queues a task, limited to fifteen-minute intervals. Traffic-dependent WordPress cron may run late. Remote media, the database and hosting quota are not measured.

One environment indicator.
Site Essentials uses the WordPress environment without changing it. When an active Brand Admin Schemes implementation provides its environment callback, BAS owns presentation and Site Essentials pauses, even if BAS hides its own badge. Site Essentials keeps its choice and resumes after BAS deactivation. The settings status explains which provider is responsible. No BAS files or settings are changed.

== Content and core controls ==

Enable Content at a glance under Dashboard to choose content types, arrange them with the arrow buttons and split them into Content and Templates. Only published items are counted; counts and links respect each user’s permissions. Types without a native list and unavailable types are omitted, while saved choices remain. Under Admin interface, Show content type keys on the Export screen makes duplicate labels distinguishable without changing WXR exports. Under WordPress features, Disable random content redirects is enabled by default, including on upgrade when no choice exists. Turn it off to allow the core feature. The WordPress defaults preset allows random redirects; Reset Site Essentials returns to the SE default restriction. WordPress versions before 7.2 retain the choice without applying it. On WordPress versions with a native detailed translation-update list, SE retains its preview setting and avoids showing a duplicate.

== Installation ==
Upload the ZIP through Plugins → Add Plugin → Upload Plugin and activate it. Open Settings → Site Essentials. Choose a preset, review the changes and save all settings. Three administrator-only reminders and the WordPress 7.2 random-redirect restriction are enabled by default.

== Frequently Asked Questions ==

= Can the network control random redirects and update notices? =

Yes. Both SE options can be inherited, enabled or disabled across the current network. Local values remain stored. The update-notice option only affects core notices for users without update permission. A separate checkbox shows user IDs with copying and numeric sorting in the network user list without changing local lists, roles or memberships.


= Can legal pages remain available during maintenance? =

Yes, optionally. Published, password-free privacy and imprint pages with stored text can use a reduced public view. Built-in notices link them automatically; link them yourself on custom maintenance pages. Review the full text first: theme layouts, builder rendering and shortcodes are not executed. No legal compliance assessment is made.

= Why is the Import hiding choice disabled? =

The active official WordPress Importer keeps Tools > Import visible. Your saved hide choice remains stored and applies again after deactivation. This also covers network activation.


= Does activation immediately change WordPress? =
The shipped configuration enables three administrator-only website reminders and disables WordPress random content redirects on WordPress 7.2. The random restriction also applies after an update if no explicit choice was saved. You can turn it off under WordPress features. Visual parent/child theme labels are also enabled by default. Other optional behavior changes remain off until selected or a preset is applied. An explicitly configured startup preset can change these choices.

= How do presets and imports work? =
Built-in and named local presets use the same review flow. Custom presets snapshot saved local settings only and can be exported individually. Review the differences, select changes and transfer them into the draft. Save to apply. Merge keeps unspecified draft values; replace uses defaults for unspecified settings.

= How do preset collections work? =
Export selected custom profiles, then review the collection on a target site. Choose copies and their unique names. The import uses one confirmed preset-store write after full validation; existing presets, active settings and configuration history are retained. Collections allow up to 20 profiles and 256 KiB; each site stores up to 20 custom presets. Avatars and media assignments are not transferred.

= Does complete comment shutdown delete existing comments? =
No. The option suppresses core public comment features, management screens, templates, blocks, feeds, ordinary REST/XML-RPC access and dedicated assets. The narrower comment settings remain stored. Private editor notes retain native authorization, and shared WordPress styles remain usable. Direct custom queries and third-party comment interfaces need verification.

= What does local avatar mode protect? =
Core avatar HTML and URLs use locally served profile images or a local placeholder. Gravatar HTTP requests and connection hints are blocked; other remote requests during avatar filters are blocked as well. Independent update traffic is unchanged. User assignments are per site and are not exported. Previously cached pages and custom avatar HTML that bypasses core need verification.

= Does it support Multisite? =
Yes. Local/network activation and independent site settings are supported. The five login options have optional network-wide on/off policies; by default each site decides. Removing the policies releases the stored local choices.

= What happens when I uninstall it? =
Own settings, named local presets, previous configuration and network policy remain stored. Runtime changes stop when the plugin is inactive.

Full FAQ: https://github.com/deckerweb/site-essentials/blob/main/FAQ.md

== Changelog ==

= 1.4.0 =

* New: Independent post-author and moderation-team labels for the admin conversation view and frontend, with site defaults and administrator-controlled profile overrides.
* New: Optional Gravatar takeover for registered users and guest comment authors, with separate authorization and local storage.
* New: Local initials and geometric patterns as avatar replacements; personal images retain priority.
* New: Optional native page excerpts without automatic frontend output.
* New: Concise section help in Site Health.
* New: Optional website time and time zone in the Site Health dashboard widget.
* New: Start presets for newly created network sites.
* New: Shared network support information with local overrides.
* New: Paginated overview of stored network diagnostics and native upload quotas.
* New: Optional automatic-save interval.
* New: Optional trash retention period.
* New: Prevent installation of newly bundled themes during core upgrades.
* New: Hide only the command palette toolbar entry.
* New: Optional controls for the native comment website field and author link.
* New: Choose recipients for native comment notifications.
* New: Optional contact address in account-change messages.
* New: Consistent new upload filenames with preserved existing settings and files.
* New: Remove only empty cron containers during native schedule writes.
* New: Disable Comments settings takeover.
* New: Review and copy One User Avatar assignments and default image.
* Improved: On/off switches for independent binary settings; selection and confirmation checkboxes retain their purpose.
* Improved: Comment labels share one responsive group with separate admin/frontend choices and paired label fields.
* Improved: Website-check notices are compact and personal, with reminders; work screens stay clear and full results remain on the review page.
* Improved: The narrow featured-image column appears before the title, links to the editor and preserves native mobile row actions.
* Improved: Compact conversation entries with a bounded scrolling list, persistent page controls and direct page selection.
* Improved: Conversations link to native spam review when Antispam Bee is active.
* Improved: Settings takeover recognizes stored data independently of exact source versions.
* Improved: Clearer XML-RPC integration warnings.
* Improved: German translations include native PHP translation files.
* Fixed: FluentComments direct comment queries, shortcode and block respect SE comment visibility rules.
* Fixed: Automatic conversation read marking uses the form action URL reliably.
* Fixed: Local avatars in the admin account toolbar and optional SE user column remain visible when frontend avatars are disabled.
* Fixed: Dashboard widget settings retain appropriate inner spacing.
* Fixed: Conversation spam and trash actions preserve native moderation hooks and restore metadata.
* Fixed: Legacy Antispam Bee 2 spam reasons remain readable with Antispam Bee 3.
* Fixed: Conversation replies report pending or spam status instead of a generic success message.
* Fixed: Avatar replacement settings fit narrow screens, including long translated choices.
* Fixed: Automatic maintenance pausing preserves concurrent administrator changes.
* Fixed: Failed configuration saves preserve the active settings and previous rollback state, with recovery after interrupted writes.
* Fixed: Update package verification uses the active WordPress filesystem adapter.
* Fixed: Gravatar import jobs and attempts are indexed for targeted cleanup with persistent object caches.
* Fixed: Administrative write locks avoid scanning guest-avatar assignments.
* Fixed: The RESET confirmation field uses the native WordPress input height.

= 1.3.0 =
* New: Random content redirects are disabled by default on WordPress 7.2. A saved choice is preserved; turn off the SE restriction to allow the core feature.
* New: Optional content overview widget with selectable, ordered content types, published counts and direct list links.
* New: Optional technical content type keys and item counts on Tools → Export distinguish identical labels without changing the export.
* New: Parent/child theme labels identify the active child theme and its required parent. Enabled by default; saved choices are preserved.
* New: Optional comment conversations bring questions, replies and moderation together while keeping the native WordPress list available.
* New: Optional use of the site icon as the logo on the standard WordPress login screen.
* New: Optional published privacy and imprint pages remain accessible as formatted static text during maintenance.
* New: Five independent network login policies use each website’s icon, name and logo target while preserving local settings.
* New: Network policy to disable random redirects on every website or leave the choice to each website.
* New: Network policy to hide core update notices from users without update permission. Notices for authorized users remain.
* New: Optional user IDs with copying and numeric sorting in the network user list, independent of local user-list settings.
* Improved: Site Health dashboard with grouped information, clear update counts and a permanently visible configuration icon.
* Improved: More reliable identification of plugin sections in Site Health reports; ambiguous sources remain unmarked.
* Improved: Network choices describe their actual effect instead of generic on/off states.
* Improved: Related settings are grouped by purpose; hidden dependent controls retain their saved values.
* Improved: PDF preview settings are grouped with the Media Library tools.
* Improved: Documentation and changelog links appear in the left part of the admin footer.
* Fixed: Import stays visible while the official WordPress Importer is active; the saved hide choice is retained.
* Fixed: The maintenance notice uses a consistent page background in light and dark mode.
* Fixed: Toolbar greeting controls support the WordPress 7.2 user menu without replacing native SVG icons.
* Fixed: SE translation previews yield to the native detailed translation-update list when available.
* Fixed: Video-upload checks no longer trigger PHP 8.5 deprecation warnings.
* Fixed: Saving and validation errors keep the current settings section open; validation errors preserve unsaved inputs.
* Fixed: Settings controls remain stable while saving and regain their previous availability after an error.
* Fixed: System information includes the shared documentation and changelog footer.
* Fixed: Reset confirmations accurately describe the Site Essentials defaults.
* Fixed: Administrator maintenance previews keep the reduced legal-page view when following privacy, imprint and return links.

= 1.2.0 =
* New: Optional Site Health source labels, selected test exclusions and transparent omissions from copied diagnostic reports.
* New: Optional administrator dashboard overview using saved Site Health results and pending translation update preview.
* New: Built-in maintenance notice, selected staff access, expiring revocable private links and a separate optional anonymous REST restriction.
* New: Three read-only WordPress abilities explain settings, compare configurations and preview preset changes without applying them.
* Fixed: Renamed post types now include all featured-image actions and retain the current admin-language baseline.
* Fixed: Local reset now reports incomplete removal of maintenance access, Site Health choices and other local data.
* Fixed: Protected configuration writes stop after a lost MySQL session lock instead of continuing under stale state.
* Misc: Includes deckerweb Updater 2.4.0 and Library 1.3.0; minimum WordPress and PHP versions remain unchanged.

= 1.1.1 =
* Improved: Grouped system information and storage overview with section shortcuts, clear labels and upload diagnosis guidance when disabled.
* Fixed: Comment editing no longer fails when WordPress passes a comment object to the alternative-destination meta-box hook.
* Fixed: Simplified toolbar greeting also handles escaped display names on WordPress 7.1.4.

= 1.1.0 =
* New: Optional video upload restrictions, native media trash guidance and cached daily upload-storage diagnosis.
* New: Classic menu duplication and menu visibility for logged-in or logged-out visitors.
* New: Copyable content and user IDs, selected profile simplification and site-specific last-login timestamps.
* New: Optional WordPress environment indicator with priority for Brand Admin Schemes.
* New: Optional image-size overview, lowercase new upload filenames, visible title-only admin search and selected list columns.
* New: Optional dashboard information widget with site-local audience and explicit text transfer; configurable local default avatar with a documented developer filter.
* Improved: Separate feed discovery controls and WordPress/plugin/theme success-email choices, preserving existing behavior; clearer grouped settings and a direct shortcut to unapplied rules.
* Improved: Grouped media controls and guidance, administrator-only environment indicator on the right, clearer local-avatar help and consistent privacy-conscious diagnostics.
* Improved: Narrow two-line, sortable ID columns; sortable modified dates in the native WordPress date format; clearer avatar dependencies, update-email spacing and pending-change marker. Site Health and command-palette navigation cover the new modules.
* Improved: Dedicated Dashboard section, clearer editor lists and date-format examples, Favicon guidance and prioritized Site Health information.

= 1.0.1 =
* Fixed: Updated plugins use their bundled updater even when another plugin loaded an older copy first.

= 1.0.0 =
* New: Optional per-site maintenance with a native WordPress page, administrator preview, HTTP 503 and cache guidance.
* New: Optional local-avatar and user-ID columns, date/time examples and a wider Customizer CSS editor.
* New: Reviewed one-time takeover of supported Falcon and Unbloater settings with conflict selection and recovery.
* New: Read-only website addresses, public robots.txt, sitemap and feed links, plus an on-demand homepage response check.
* New: Four navigation commands and expanded Site Health details for maintenance and effective settings.
* Improved: Clearer navigation groups, option descriptions, save-button change indicator and separate pattern/font menu controls.
* Improved: Includes deckerweb Library 1.1.0 with the current local catalog, personal sorting and robust dialogs.
* Fixed: Avoid debug notices during startup and premature settings reads while new Multisite sites are being created.
* Fixed: Avatar handoff also recognizes compatible locally loaded providers with automatic class loading.
* Misc: Requires WordPress 7.1 or later and PHP 8.2 or later.

= 0.9.0 =
* New: Focused WordPress core controls with reusable presets, reviewed imports and independent site settings.
* New: Optional comment shutdown, local avatars, appearance access, media tools and alternative post destinations.
* Improved: Local avatars defer to a compatible active provider; controls and profile forms are hidden while saved settings and assignments are retained.
* Fixed: Update packages are checked against the plugin identity, offered version and WordPress/PHP requirements before replacement.
