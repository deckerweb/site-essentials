# Site Essentials

![Site Essentials](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/banner-en-github-1280x640.png)

[Deutsch](README-de.md)

## About

Site Essentials makes everyday work with WordPress easier. It brings useful tools together, clearly presents important website information, and helps you focus on the essentials of site management. You choose which features to use, saving steps and shaping the WordPress interface around the way you work.

**1.4.0 · WordPress 7.1+ · PHP 8.2+**

[Plugin website](https://deckerwebplugins.com/en/plugins/site-essentials/) · [Documentation](https://deckerweb.github.io/site-essentials/) · [FAQ by topic](FAQ.md)

[Who it is for and how it helps](https://github.com/deckerweb/site-essentials/wiki/Plugin-profile)

## Contents

- [At a glance](#at-a-glance)
- [Installation](#installation)
- [Video walkthroughs](#video-walkthroughs)
- [Feature highlights](#feature-highlights)
- [WordPress features](#wordpress-features)
- [Configuration](#configuration)
- [Behavior and limits](#behavior-and-limits)
- [Multisite](#multisite)
- [Preconfigured installation](#preconfigured-installation)
- [Stored data](#stored-data)
- [Components and connections](#components-and-connections)
- [Site Health and maintenance](#site-health-and-maintenance)
- [Administration conveniences](#administration-conveniences)
- [Screenshots](#screenshots)
- [FAQ](#faq)
- [Changelog](#changelog)
- [Project](#project)
- [Issues and security](#issues-and-security)
- [Support](#support)
- [License and credits](#license-and-credits)

## At a glance

- Optional controls for login, editors, admin screens, headers and feeds.
- Comments, avatars, Heartbeat and revisions configured per site.
- Media file sizes, sorting and document-type filters.
- Focused appearance access by role with local personal exceptions.
- Alternative post destinations and selected Page Links To migration.
- Presets, draft review, import/export and configuration recovery.
- Website checks, system information and an optional Dashboard overview.
- Site Health sources, check selection and transparent copied-report omissions.
- Pending translation previews and three read-only WordPress abilities.
- Single-site and Multisite; English and both German locales.

[Browse features by task](https://github.com/deckerweb/site-essentials/wiki/Features), including requirements and limitations.

![Site Health dashboard with grouped status information](assets-github/screenshots/health-dashboard-en.png)

## Content and core controls

**Content overview:** Choose and order content types under Dashboard, with separate Content and Templates groups. The dedicated widget shows published counts and direct list links according to user permissions.

**Export:** Technical keys and item counts distinguish content types with identical names. Counts apply before export filters; WXR export behavior remains unchanged.

**WordPress 7.2:** Random content redirects are restricted by default. Turn off the SE restriction to allow them. Multisite supports explicit network policies. [Details and limits](https://github.com/deckerweb/site-essentials/wiki/WordPress-72).


## Comment conversations

Read and moderate questions and replies together under **Comments → Conversations**. The native WordPress list remains available for bulk actions. The feature is optional; each moderator chooses their own view.

![Comment conversations with moderation actions](assets-github/screenshots/comment-conversations-en.png)

[Usage and limits](https://github.com/deckerweb/site-essentials/wiki/Comment-conversations)


## Video walkthroughs

### Plugin tour: A better WordPress client handover

[![Plugin tour: A better WordPress client handover](assets-github/video-preview-tour-en.svg)](https://www.youtube.com/watch?v=Nx0ZDHw-Bko)

### Maintenance mode: Set up and reopen

[![Maintenance mode: Set up and reopen](assets-github/video-preview-maintenance-en.svg)](https://www.youtube.com/watch?v=SKJvTB9bM8E)


## Installation

Upload the ZIP through Plugins → Add Plugin → Upload Plugin and activate it. Open Settings → Site Essentials. Choose a preset, review the changes and save all settings. Three administrator-only reminders and the WordPress 7.2 random-redirect restriction are enabled by default.

## Feature highlights

### Your WordPress. Your settings.

Set up WordPress to suit your website. Clear options and prepared presets make configuration easier. You decide which settings apply and which features are active. Review a preset before applying it, save your choices and reuse proven configurations through import and export.

### Bring your existing settings along.

Already using Unbloater, Falcon or both? The guided one-time takeover previews matching settings and highlights conflicts before you confirm changes. Configuration recovery remains available until a later settings save replaces the previous snapshot. You deactivate and remove the old plugins yourself. Recognizable stored settings from Disable Comments and One User Avatar are also supported; image assignments have a separate review.

### Administration your clients can work with.

Hide rarely needed areas and make important settings easier to understand. Control access to menus, widgets and the Customizer by role, with local exceptions for individual users. These personal exceptions stay on the website and are excluded from exports.

### Maintenance with a notice or your own page.

Design your maintenance page in the configured Block or Classic Editor. Visitors receive the maintenance page with HTTP 503 while administrators retain access. Preview the page before enabling maintenance; an orange toolbar indicator reminds administrators when it is active. Active Bricks, Elementor and Breakdance maintenance modes take precedence. Full-page caches may need to be cleared or bypassed.

### Site Health with understandable results.

Identify reliable sources, choose individual checks and limit copied diagnostic reports. The optional Dashboard widget shows saved results with a timestamp and links to both health views. Disabling a check does not fix its cause.

![Site Health at a glance](assets-github/screenshots/health-dashboard-en.png)

### Local avatars instead of external Gravatar requests.

Use profile images from the Media Library or local initials and geometric patterns as replacements. Optional, separately authorized Gravatar takeover imports user or guest-comment images once; images are then served locally. Admin toolbar images and the SE user column can remain visible while frontend avatars are disabled. A supported active local-avatar provider pauses SE output and retains its saved choices.

### Keep important website settings in view.

Get administrator reminders when search indexing is discouraged, and confirm an intentional decision. Also check for missing, unpublished or detectably empty privacy and imprint pages. These checks do not assess legal compliance or the quality of legal text.

### Several tasks. One shared place.

Depending on the functions you need, Site Essentials can replace additional individual plugins:

| Task | In Site Essentials |
| --- | --- |
| Disable Comments or similar plugins | Disable comments completely or restrict them selectively |
| One User Avatar or similar plugins | Use local user images and prevent Gravatar requests |
| Page Links To | Set alternative post destinations; selectively copy existing Page Links To targets |
| Simple maintenance-mode plugins | Use your own WordPress page as a maintenance page |

This does not promise full feature parity. Settings from Falcon, Unbloater and Disable Comments have an explicit takeover review. One User Avatar assignments and Page Links To targets use separate selected-copy helpers. Nothing is migrated automatically.

## WordPress features

- Login language selector, administrator email confirmation and optional site-specific login logo link/text.
- Classic editor by content type, classic widget interface and a warning for existing block content.
- Separate automatic URL conversion and own oEmbed provider controls, preserving authored embeds and ordinary post links.
- Post editor fullscreen, welcome guide, block directory, bundled core patterns, remote pattern suggestions and template editing.
- Selected core dashboard widgets, toolbar entries and plain-text admin footer.
- Core fallback favicon removal preserves custom site icons.
- Generator, RSD, WLW, shortlinks and feed discovery; feed endpoints can return HTTP 404.
- Complete core comment shutdown with admin, templates, blocks, feeds, REST/XML-RPC and dedicated assets covered; private notes retained.
- Local avatars with site-specific assignments and bounded authorized profile uploads; no Gravatar fallback.
- Portable collections of selected custom presets; protected review, fresh local copies and collision-safe names.
- Comments by content type, optional hiding of existing frontend comments, conditional reply script and self-pingbacks.
- Emoji assets, public-visitor jQuery Migrate removal and XML-RPC HTTP 403.
- Heartbeat intervals by area and content type, revision limits and selective notifications.
- Four native command-palette shortcuts for settings, reports, website checks and maintenance; administrator Site Health information includes maintenance state and known overridden rules.
- Separate REST and oEmbed discovery controls; optional single-site file-editor permission protection.
- On-demand data-minimal diagnostics, read-only printable handover and separate local/network clearing.
- Documented presets contain explicitly entered names and notes plus an opaque export identifier. Do not enter private data.
- Five built-in presets, up to 20 named local presets, saved-state comparison, settings search, selective change previews, JSON merge/replace, export and one-step configuration rollback.
- Optional public Dashicons cleanup, PDF preview suppression, original WordPress spelling, simplified toolbar greeting, public search and author archive restrictions, capability-based core update notices, comment URL auto-link control and selected classic core widgets.
- Administrator-only website checks for discouraged indexing, assigned privacy pages and explicit or automatically detected imprint pages. Three reminder switches are enabled by default; they never change visibility or publish pages automatically.
- Separate native post management and public blog shutdown; optional plural/singular post names, with stored content and technical post type retained.
- Read-only administrator PHP information under Tools, expandable cache/extension/Suhosin support and optional PHP/memory footer.
- Optional native media list file-size display and sorting, with bounded site-local indexing; PDF, Word, Excel, PowerPoint, ZIP, OpenDocument, CSV and text filters in list and grid views.
- Optional native Widgets and Customizer admin-screen restrictions, preserving saved theme/sidebar settings and frontend output. Classic Bricks themes automatically hide native Site Editor menu links.
- Role-based native Widgets, Customizer and classic-menu access policies with local personal allow/block exceptions. Classic-menu delegation uses scoped native screen/AJAX permissions without changing stored role capabilities.
- Optionally hide selected core Tools menu links; direct access, Site Health, privacy tools and plugin pages remain available.
- Optional core AI opt-out with Connectors page restriction; credentials retained and independent plugin AI outside scope.
- Hide post-by-email and update-service settings independently, retaining configured values and their runtime behavior.
- Optional alternative post destinations for selected public content types; HTTP(S) and root-relative targets, reversible HTTP 302 redirects and retained editor/preview addresses.
- Administrator-only, paginated Page Links To destination preview and selected copying, preserving source metadata and skipping occupied, stale, unauthorized, unsafe or looping records.
- Optional website-wide native menu-field policies and removal of Bricks templates/taxonomies from navigation offers, retaining underlying user preferences and existing link values.
- One-time Falcon and Unbloater settings takeover with explicit source choices, conflict review and configuration recovery.
- Optional per-site maintenance with a native WordPress page, administrator preview, HTTP 503 and cache guidance.
- Optional local-avatar and user-ID columns, date/time examples and a wider Customizer CSS editor.
- Clearer navigation groups, option descriptions, save-button change indicator and separate pattern/font menu controls.
- Administrator test links for missing pages and searches without results, with theme-specific guidance.
- Read-only public robots.txt, sitemap and feed links, plus an explicit anonymous homepage-response check.

## Configuration and network conveniences

Choose an automatic-save interval and trash retention under the relevant settings. Zero retains the existing configuration; explicit server constants take precedence. A shorter trash period can permanently delete existing trash sooner. You can also prevent installation of newly bundled themes during core upgrades and hide only the command palette toolbar entry.

New upload filenames offer WordPress standard, lowercase only or consistent hyphenated names. Existing lowercase settings keep their effect; existing files and URLs are not renamed. Native upload validation and uniqueness checks remain in place.

Comment settings can hide the native website field and author-name website link. Optional recipient addresses affect native comment/moderation notifications; an optional account-change contact address changes only the contact placeholder. Email addresses entered here are included in configuration exports: review exports before sharing.

Network administrators can select a start preset for newly created sites and offer shared support information by role. A separately saved local information widget takes precedence, including local disabling. The paginated network overview reads stored diagnostic information and native upload quotas; it does not scan files or establish legal compliance.

The settings takeover reviews recognizable database structures from Falcon, Unbloater and Disable Comments independently of exact version numbers. Source plugins may be inactive or removed. Missing values are interpreted only when their meaning is established. One User Avatar image assignments and the default image can be reviewed and copied separately, with explicit replacement choices and object-permission checks. Source files and settings remain unchanged. Review source-only functions before deactivating a source plugin.

German translations include native `.l10n.php` files alongside PO/MO resources.

## Configuration

Presets and configuration-file imports modify the draft, not the site. Save all settings applies that draft. The separate Falcon/Unbloater takeover saves explicitly selected settings after confirmation. Export downloads saved local settings, not unsaved changes. WordPress defaults can be reviewed as a preset. Apart from the default WordPress 7.2 random-redirect restriction, behavior changes require an explicit selection. Manual changes have an optional read-only review before saving. Preset names and notes are explicitly entered and included in exports; no site domains or user data are gathered automatically. Diagnostics omit preset notes and custom footer text. Clearing local data removes local avatar assignments, presets and rollback history while keeping SE defaults, including the random-redirect restriction, to prevent startup presets from returning; network clearing releases only the current network policy.

## Behavior and limits

[Deliberate choices and a focused scope](https://github.com/deckerweb/site-essentials/wiki/Deliberate-choices)

Template editing is blocked, but existing templates still render. jQuery Migrate removal applies only to signed-out frontend visitors. Heartbeat intervals are initial polling settings; WordPress or another script can subsequently adjust them. Revision limits do not run an immediate cleanup; core may prune older revisions on later saves. Existing comment hiding applies to ordinary frontend comment templates, not arbitrary custom database queries. XML-RPC blocking occurs after WordPress loads; it is not a web-server firewall.

## Multisite

Activate on one site or network-wide. Sites retain independent settings. Network Admin → Settings → Site Essentials offers five independent login policies: hide the language selector, skip regular administrator email confirmation, use the site icon as logo, use the site name as logo text, and link the logo to the site. Each option can be inherited, enabled or disabled across this network. Local choices stay stored; each website supplies its own icon, name and link. Existing language-only policies are preserved.

In addition, the network can govern the SE random-redirect restriction and core update-notice suppression. Enabling the random restriction disables native random redirects; disabling that SE option does not override restrictions from other plugins. Update notices are hidden only from users without core update permission. A separate checkbox enables IDs in Network Admin → Users, with copying and native numeric sorting; local user-list settings are unchanged. Clearing network policies releases all seven enforced choices and disables the network ID column.

## Preconfigured installation

For a deliberately preconfigured deployment, set startup-preset.json to {"preset":"builder"}, "comfort", "head", "classic" or "defaults" before installation. The selected configuration initializes each unconfigured site on first use. Existing configurations are retained. The shipped file uses null.

## Stored data

Local options: site_essentials_settings, site_essentials_previous and site_essentials_presets. Site-scoped user metadata: `site_essentials_avatar_SITE_ID`, containing local attachment IDs. Avatar media remain normal WordPress uploads. Network option: site_essentials_network. Deactivation and uninstall retain these values. The embedded Library removes its own temporary data only under its final-host cleanup contract; shared settings are retained by default. No content or other plugin data is deleted. Local option site_essentials_checks retains local imprint assignment and content/indexing confirmations. It is not part of configuration exports; explicit local RESET removes it without changing native visibility/privacy assignments. The optional media sorting index stores only derived byte counts (or an unavailable marker) in site-local attachment metadata _site_essentials_file_size. Local plugin-data clearing removes the index without touching attachments or files. Site-local option site_essentials_access_users contains personal appearance exceptions. It is excluded from all exports, preset snapshots and diagnostic output. Content metadata _site_essentials_target stores explicit destination URL and new-tab/nofollow flags. It is retained by configuration clearing and plugin uninstall and excluded from configuration/preset exports. Local option site_essentials_maintenance stores activation, pause state and the selected page. It is excluded from all configuration transfers and recovery, preserved at uninstall, and removed by explicit local RESET. The page itself remains content.

Site Health choices, the optional reason, cached results and maintenance access remain in separate local options. Personal widget extra rows are user-specific. These values and visitor links are not preset contents. A local reset verifies removal of its own data; partial failures identify remaining areas instead of reporting success.

## Components and connections

Includes deckerweb Library 1.3.0 and deckerweb GitHub Release Updater 2.4.0, GPL-2.0-or-later, by David Decker. Library online catalog access is optional and initially off. The updater checks the configured GitHub repository through normal WordPress update checks; request metadata such as your server IP is sent to GitHub. No analytics or remote fonts are included. This direct-distribution package is not a WordPress.org build.

## Site Health and maintenance

Optional published privacy/imprint text pages remain accessible during maintenance. The active official WordPress Importer keeps Tools → Import visible while preserving your hide choice.

![Source labels on native WordPress checks](assets-github/screenshots/release120-health-status-en.jpg)

- **Site Health:** Identify reliable origins, disable selected checks and omit selected information only from copied reports. Optional and transparent.
- **Dashboard website overview:** Stored WordPress results, update notices, maintenance and indexing preferences, with timestamps and no live monitoring.
- **Maintenance:** Use the built-in notice or your own page. Optionally allow staff roles and expiring private links; restrict anonymous REST requests only by explicit choice. HTTP 503 is preserved.
- **Translation updates:** Inspect pending packs through WordPress 7.1.x. WordPress 7.2 supplies the detailed list itself; SE avoids duplicate output.
- **WordPress abilities:** Explain settings, compare configurations and preview preset changes. Read-only, for authenticated administrators only.

[Site Health guide](https://github.com/deckerweb/site-essentials/wiki/Site-Health) · [Maintenance mode](https://github.com/deckerweb/site-essentials/wiki/Maintenance)

## Administration conveniences

### One dashboard information widget.

Under Dashboard, configure one optional dashboard widget with a title, simple formatted text and an audience of roles plus additional site users. A matching role OR a selected user grants visibility; an empty audience grants nobody access. Users can hide it in Screen Options. Save this widget separately. Generic configuration and preset exports never include its text or personal grants. A separate, explicitly confirmed text export/import transfers only the saved title and text; it never transfers activation or audience. Disabling or uninstalling preserves the local configuration; resetting Site Essentials clears it.

### A local default avatar.

Enable local avatars first. The optional user-list column and a separate default-image card then appear below the master setting. The card previews the current default and offers local media selection, raster upload or return to the shipped SE image. Save the image separately. A missing, deleted, private or externally served selection falls back to the shipped image. No media files are copied, locked or deleted when resetting the selection. Personal profile images still take priority. Image IDs are local to each website and are excluded from configuration, preset and support exports.

### Media and list conveniences.

Optionally inspect generated image sizes in the attachment editor without changing files. New upload filenames can retain WordPress behavior, use lowercase only or use consistent hyphenated names; existing files stay unchanged. Native content lists can offer a visible title-only search choice, with full search as the default. Featured-image, modified-date and administrator-only user-registration columns can be enabled separately. All four helpers start off.

### Clear status, minimal diagnostics.

Known reasons for paused settings are shared across the rule overview, handover and Site Health. Support diagnostics use a reviewed allowlist: custom text, personal assignments and custom role or content-type names are omitted; lists disclose counts only. Storage diagnosis distinguishes no measurement, an incomplete measurement and an unavailable result.

### Menus, without rebuilding them.

Enable menu duplication under Admin interface. The copy keeps native link properties, hierarchy and Site Essentials visibility, but receives no menu location. Third-party metadata is not copied. Visibility choices apply only to classic menus and do not protect target pages. Hidden parents also hide their descendants; page caches must distinguish login status.

### User information, kept small.

User and content IDs offer a copy button with selectable-text fallback. Optional last-login collection stores only one successful interactive-login timestamp per user and website. Existing sessions do not update it. No IP address or history is stored. Only administrators with user-list permission see timestamps. WordPress personal-data tools can export and erase them; disabling collection retains existing timestamps, uninstall removes them.

### Media trash: inspect before changing configuration.

The optional status card reads MEDIA_TRASH and EMPTY_TRASH_DAYS without editing wp-config.php. Enable native media trash only through server configuration before WordPress loads, respecting existing definitions and retention. A zero retention disables trash. Files in trash remain stored and may remain directly accessible; this is not a backup or privacy barrier. Explicit permanent deletion can bypass trash. On Multisite, constants normally apply across the installation.

### Storage diagnosis without a live scan.

Enable daily local upload-storage diagnosis under Media library and view the cached result in Tools → System information and storage. Requests never scan directories while displaying the result. Measurements stop at 10,000 entries, 512 directories or two seconds. An incomplete or unavailable result is labeled without a partial total. Manual refresh queues a task, limited to fifteen-minute intervals. Traffic-dependent WordPress cron may run late. Remote media, the database and hosting quota are not measured.

### One environment indicator.

Site Essentials shows the WordPress environment on the right of the toolbar for administrators only, without changing it. When an active Brand Admin Schemes implementation provides its environment callback, BAS owns presentation and Site Essentials pauses, even if BAS hides its own badge. Site Essentials keeps its choice and resumes after BAS deactivation. The settings status explains which provider is responsible. No BAS files or settings are changed.

[New administration conveniences with examples](wiki/Administration-conveniences.md)

## Screenshots

The key views already appear above alongside their features. More illustrated guides: [Site Health](https://github.com/deckerweb/site-essentials/wiki/Site-Health), [Dashboard](https://github.com/deckerweb/site-essentials/wiki/Dashboard), [maintenance](https://github.com/deckerweb/site-essentials/wiki/Maintenance), [translation updates](https://github.com/deckerweb/site-essentials/wiki/Translation-updates), [site icons and date formats](https://github.com/deckerweb/site-essentials/wiki/General-settings) and [list columns](https://github.com/deckerweb/site-essentials/wiki/Administration-conveniences).

## FAQ

### Does activation immediately change WordPress?

The shipped configuration enables three administrator-only website reminders and disables WordPress random content redirects on WordPress 7.2. The random restriction also applies after an update if no explicit choice was saved. You can turn it off under WordPress features. Visual parent/child theme labels are also enabled by default. Other optional behavior changes remain off until selected or a preset is applied. An explicitly configured startup preset can change these choices.

### How do presets and imports work?

Built-in and named local presets use the same review flow. Custom presets snapshot saved local settings only and can be exported individually. Review the differences, select changes and transfer them into the draft. Save to apply. Merge keeps unspecified draft values; replace uses defaults for unspecified settings.

### How do preset collections work?

Export selected custom profiles, then review the collection on a target site. Choose copies and their unique names. The import uses one confirmed preset-store write after full validation; existing presets, active settings and configuration history are retained. Collections allow up to 20 profiles and 256 KiB; each site stores up to 20 custom presets. Avatars and media assignments are not transferred.

### Does complete comment shutdown delete existing comments?

No. The option suppresses core public comment features, management screens, templates, blocks, feeds, ordinary REST/XML-RPC access and dedicated assets. The narrower comment settings remain stored. Private editor notes retain native authorization, and shared WordPress styles remain usable. Direct custom queries and third-party comment interfaces need verification.

### What does local avatar mode protect?

Core avatar HTML and URLs use locally served profile images or a local placeholder. Gravatar HTTP requests and connection hints are blocked; other remote requests during avatar filters are blocked as well. Independent update traffic is unchanged. User assignments are per site and are not exported. Previously cached pages and custom avatar HTML that bypasses core need verification.

### Does it support Multisite?

Yes. Independent site settings remain available with local or network activation. Network policies cover five login choices, random redirects and core update notices. New-site start presets, shared support information and an overview of stored network diagnostics complement these policies without changing existing sites.

### What happens when I uninstall it?

Own settings, named local presets, previous configuration and network policy remain stored. Runtime changes stop when the plugin is inactive.

[FAQ by topic](FAQ.md)

### Additional controls

**Site Health → Help for this section** offers short answers and relevant links. Independent binary settings use switches: On selects the named action, applied only after saving. Selection groups and confirmations remain checkboxes. Configure the Site Health dashboard widget to enable the personal **Website time and time zone** display. It shows website time when the dashboard loaded and changes no time settings. **Editor → Allow short descriptions for pages** adds native excerpts; the theme or builder controls their output. Saved excerpts remain after disabling this option.

## Changelog

### 1.4.0 · 2026-12-22

- **New:** Independent post-author and moderation-team labels for the admin conversation view and frontend, with site defaults and administrator-controlled profile overrides.
- **New:** Optional Gravatar takeover for registered users and guest comment authors, with separate authorization and local storage.
- **New:** Local initials and geometric patterns as avatar replacements; personal images retain priority.
- **New:** Optional native page excerpts without automatic frontend output.
- **New:** Concise section help in Site Health.
- **New:** Optional website time and time zone in the Site Health dashboard widget.
- **New:** Start presets for newly created network sites.
- **New:** Shared network support information with local overrides.
- **New:** Paginated overview of stored network diagnostics and native upload quotas.
- **New:** Optional automatic-save interval.
- **New:** Optional trash retention period.
- **New:** Prevent installation of newly bundled themes during core upgrades.
- **New:** Hide only the command palette toolbar entry.
- **New:** Optional controls for the native comment website field and author link.
- **New:** Choose recipients for native comment notifications.
- **New:** Optional contact address in account-change messages.
- **New:** Consistent new upload filenames with preserved existing settings and files.
- **New:** Remove only empty cron containers during native schedule writes.
- **New:** Disable Comments settings takeover.
- **New:** Review and copy One User Avatar assignments and default image.
- **Improved:** On/off switches for independent binary settings; selection and confirmation checkboxes retain their purpose.
- **Improved:** Comment labels share one responsive group with separate admin/frontend choices and paired label fields.
- **Improved:** Website-check notices are compact and personal, with reminders; work screens stay clear and full results remain on the review page.
- **Improved:** The narrow featured-image column appears before the title, links to the editor and preserves native mobile row actions.
- **Improved:** Compact conversation entries with a bounded scrolling list, persistent page controls and direct page selection.
- **Improved:** Conversations link to native spam review when Antispam Bee is active.
- **Improved:** Settings takeover recognizes stored data independently of exact source versions.
- **Improved:** Clearer XML-RPC integration warnings.
- **Improved:** German translations include native PHP translation files.
- **Fixed:** FluentComments direct comment queries, shortcode and block respect SE comment visibility rules.
- **Fixed:** Automatic conversation read marking uses the form action URL reliably.
- **Fixed:** Local avatars in the admin account toolbar and optional SE user column remain visible when frontend avatars are disabled.
- **Fixed:** Dashboard widget settings retain appropriate inner spacing.
- **Fixed:** Conversation spam and trash actions preserve native moderation hooks and restore metadata.
- **Fixed:** Legacy Antispam Bee 2 spam reasons remain readable with Antispam Bee 3.
- **Fixed:** Conversation replies report pending or spam status instead of a generic success message.
- **Fixed:** Avatar replacement settings fit narrow screens, including long translated choices.
- **Fixed:** Automatic maintenance pausing preserves concurrent administrator changes.
- **Fixed:** Failed configuration saves preserve the active settings and previous rollback state, with recovery after interrupted writes.
- **Fixed:** Update package verification uses the active WordPress filesystem adapter.
- **Fixed:** Gravatar import jobs and attempts are indexed for targeted cleanup with persistent object caches.
- **Fixed:** Administrative write locks avoid scanning guest-avatar assignments.
- **Fixed:** The RESET confirmation field uses the native WordPress input height.

### 1.3.0 · 2026-12-04

- **New:** Random content redirects are disabled by default on WordPress 7.2. A saved choice is preserved; turn off the SE restriction to allow the core feature.
- **New:** Optional content overview widget with selectable, ordered content types, published counts and direct list links.
- **New:** Optional technical content type keys and item counts on Tools → Export distinguish identical labels without changing the export.
- **New:** Parent/child theme labels identify the active child theme and its required parent. Enabled by default; saved choices are preserved.
- **New:** Optional comment conversations bring questions, replies and moderation together while keeping the native WordPress list available.
- **New:** Optional use of the site icon as the logo on the standard WordPress login screen.
- **New:** Optional published privacy and imprint pages remain accessible as formatted static text during maintenance.
- **New:** Five independent network login policies use each website’s icon, name and logo target while preserving local settings.
- **New:** Network policy to disable random redirects on every website or leave the choice to each website.
- **New:** Network policy to hide core update notices from users without update permission. Notices for authorized users remain.
- **New:** Optional user IDs with copying and numeric sorting in the network user list, independent of local user-list settings.
- **Improved:** Site Health dashboard with grouped information, clear update counts and a permanently visible configuration icon.
- **Improved:** More reliable identification of plugin sections in Site Health reports; ambiguous sources remain unmarked.
- **Improved:** Network choices describe their actual effect instead of generic on/off states.
- **Improved:** Related settings are grouped by purpose; hidden dependent controls retain their saved values.
- **Improved:** PDF preview settings are grouped with the Media Library tools.
- **Improved:** Documentation and changelog links appear in the left part of the admin footer.
- **Fixed:** Import stays visible while the official WordPress Importer is active; the saved hide choice is retained.
- **Fixed:** The maintenance notice uses a consistent page background in light and dark mode.
- **Fixed:** Toolbar greeting controls support the WordPress 7.2 user menu without replacing native SVG icons.
- **Fixed:** SE translation previews yield to the native detailed translation-update list when available.
- **Fixed:** Video-upload checks no longer trigger PHP 8.5 deprecation warnings.
- **Fixed:** Saving and validation errors keep the current settings section open; validation errors preserve unsaved inputs.
- **Fixed:** Settings controls remain stable while saving and regain their previous availability after an error.
- **Fixed:** System information includes the shared documentation and changelog footer.
- **Fixed:** Reset confirmations accurately describe the Site Essentials defaults.
- **Fixed:** Administrator maintenance previews keep the reduced legal-page view when following privacy, imprint and return links.

### 1.2.0 · 2026-11-10

- **New:** Optional Site Health source labels, selected test exclusions and transparent omissions from copied diagnostic reports.
- **New:** Optional administrator dashboard overview using saved Site Health results and pending translation update preview.
- **New:** Built-in maintenance notice, selected staff access, expiring revocable private links and a separate optional anonymous REST restriction.
- **New:** Three read-only WordPress abilities explain settings, compare configurations and preview preset changes without applying them.
- **Fixed:** Renamed post types now include all featured-image actions and retain the current admin-language baseline.
- **Fixed:** Local reset now reports incomplete removal of maintenance access, Site Health choices and other local data.
- **Fixed:** Protected configuration writes stop after a lost MySQL session lock instead of continuing under stale state.
- **Misc:** Includes deckerweb Updater 2.4.0 and Library 1.3.0; minimum WordPress and PHP versions remain unchanged.

### 1.1.1 · 2026-10-29

- **Improved:** Grouped system information and storage overview with section shortcuts, clear labels and upload diagnosis guidance when disabled.
- **Fixed:** Comment editing no longer fails when WordPress passes a comment object to the alternative-destination meta-box hook.
- **Fixed:** Simplified toolbar greeting also handles escaped display names on WordPress 7.1.4.

### 1.1.0 · 2026-10-28

- **New:** Optional video upload restrictions, native media trash guidance and cached daily upload-storage diagnosis.
- **New:** Classic menu duplication and menu visibility for logged-in or logged-out visitors.
- **New:** Copyable content and user IDs, selected profile simplification and site-specific last-login timestamps.
- **New:** Optional WordPress environment indicator with priority for Brand Admin Schemes.
- **New:** Optional image-size overview, lowercase new upload filenames, visible title-only admin search and selected list columns.
- **New:** Optional dashboard information widget with site-local audience and explicit text transfer; configurable local default avatar with a documented developer filter.
- **Improved:** Separate feed discovery controls and WordPress/plugin/theme success-email choices, preserving existing behavior; clearer grouped settings and a direct shortcut to unapplied rules.
- **Improved:** Grouped media controls and guidance, administrator-only environment indicator on the right, clearer local-avatar help and consistent privacy-conscious diagnostics.
- **Improved:** Narrow two-line, sortable ID columns; sortable modified dates in the native WordPress date format; clearer avatar dependencies, update-email spacing and pending-change marker. Site Health and command-palette navigation cover the new modules.
- **Improved:** Dedicated Dashboard section, clearer editor lists and date-format examples, Favicon guidance and prioritized Site Health information.

### 1.0.1 · 2026-10-22

- **Fixed:** Updated plugins use their bundled updater even when another plugin loaded an older copy first.

### 1.0.0 · 2026-10-21

- **New:** Optional per-site maintenance with a native WordPress page, administrator preview, HTTP 503 and cache guidance.
- **New:** Optional local-avatar and user-ID columns, date/time examples and a wider Customizer CSS editor.
- **New:** Reviewed one-time takeover of supported Falcon and Unbloater settings with conflict selection and recovery.
- **New:** Read-only website addresses, public robots.txt, sitemap and feed links, plus an on-demand homepage response check.
- **New:** Four navigation commands and expanded Site Health details for maintenance and effective settings.
- **Improved:** Clearer navigation groups, option descriptions, save-button change indicator and separate pattern/font menu controls.
- **Improved:** Includes deckerweb Library 1.1.0 with the current local catalog, personal sorting and robust dialogs.
- **Fixed:** Avoid debug notices during startup and premature settings reads while new Multisite sites are being created.
- **Fixed:** Avatar handoff also recognizes compatible locally loaded providers with automatic class loading.
- **Misc:** Requires WordPress 7.1 or later and PHP 8.2 or later.

### 0.9.0 · 2026-10-13

- **New:** Focused WordPress core controls with reusable presets, reviewed imports and independent site settings.
- **New:** Optional comment shutdown, local avatars, appearance access, media tools and alternative post destinations.
- **Improved:** Local avatars defer to a compatible active provider; controls and profile forms are hidden while saved settings and assignments are retained.
- **Fixed:** Update packages are checked against the plugin identity, offered version and WordPress/PHP requirements before replacement.

## Project

By David Decker – DECKERWEB. Site Essentials focuses on WordPress core behavior and a small set of everyday administration tools.

## Issues and security

Report ordinary bugs in [Issues](https://github.com/deckerweb/site-essentials/issues); ask questions in [Discussions](https://github.com/deckerweb/site-essentials/discussions). 

Report vulnerabilities privately through [GitHub private vulnerability reporting](https://github.com/deckerweb/site-essentials/security/advisories/new). Include the plugin and component versions, WordPress/PHP versions, reproduction steps and impact. Do not include credentials or publish exploit details in issues. Reports are reviewed privately and fixes and disclosure are coordinated with the reporter.

## Support

[Ko-fi](https://ko-fi.com/deckerweb) · [Buy Me a Coffee](https://buymeacoffee.com/daveshine) · [PayPal](https://paypal.me/deckerweb)

## License and credits

Copyright © 2026 David Decker – DECKERWEB. [GPL-2.0-or-later](LICENSE.txt). Embedded deckerweb Library and Updater: David Decker, GPL-2.0-or-later. Artwork uses DejaVu Sans; its redistribution license is included in [FONT-LICENSE-DejaVu.txt](assets/images/FONT-LICENSE-DejaVu.txt). Feature references are independently implemented; no premium plugin code is included.

[Newsletter (English)](https://deckerwebplugins.com/newsletter/?source=site-essentials&platform=github&lang=en)
