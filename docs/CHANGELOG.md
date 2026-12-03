---
layout: default
---

# Changelog

[Deutsch](CHANGELOG-de.md)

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

### 0.1.0–0.8.0 · 2026-10-09–2026-10-12

- **Misc:** Core controls, administration layout, permissions and Multisite support developed and refined.
