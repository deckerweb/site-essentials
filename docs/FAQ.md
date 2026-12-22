# FAQ by topic

[Deutsch](FAQ-de.md)

## Getting started and configuration

### Does activation immediately change WordPress?

The shipped configuration enables three administrator-only website reminders and disables WordPress random content redirects on WordPress 7.2. The random restriction also applies after an update if no explicit choice was saved. You can turn it off under WordPress features. Visual parent/child theme labels are also enabled by default. Other optional behavior changes remain off until selected or a preset is applied. An explicitly configured startup preset can change these choices.

### How do presets and imports work?

Built-in and named local presets use the same review flow. Custom presets snapshot saved local settings only and can be exported individually. Review the differences, select changes and transfer them into the draft. Save to apply. Merge keeps unspecified draft values; replace uses defaults for unspecified settings.

### How do preset collections work?

Export selected custom profiles, then review the collection on a target site. Choose copies and their unique names. The import uses one confirmed preset-store write after full validation; existing presets, active settings and configuration history are retained. Collections allow up to 20 profiles and 256 KiB; each site stores up to 20 custom presets. Avatars and media assignments are not transferred.

### What do the rule filters show?

The overview displays saved local, draft local, effective draft and reference values with state/source. Active includes enabled default reminders; stored but not applied means a known dependency or site-context restriction, not an automatic conflict diagnosis. Compare either saved or draft values with plugin defaults or a selected builtin/custom preset. Search and state filters combine across sections; section navigation or a setting shortcut clears the search/state filter. References and filters never change settings and are not persisted. All settings remain available without JavaScript.

### What should I check before sharing an export?

Configuration, preset and collection exports can contain configured contact and comment-notification email addresses. Review the JSON before sharing it. Rollback history and private recovery records are not exported.

## Login, editor and core behavior

### What do the login logo and favicon options change?

The logo link can point to this site’s home URL, and its link text can use the site name. The logo image and login redirects are unchanged. Favicon normalization removes only exact core blue/gray W fallbacks and preserves configured site icons and other URLs. The core favicon request returns empty HTTP 204 if no icon remains. Physical favicon files, theme markup and browser caches are not removed.

### Can I keep my own patterns?

Yes. Bundled patterns marked as core and remote directory suggestions have separate controls. Locally registered user, theme and plugin patterns remain available. Remote theme.json directory suggestions are also affected by the remote-pattern switch.

### Does the classic editor convert existing blocks?

No. Selection changes the editor interface only. Existing block markup stays stored, and block content receives a warning on the classic screen. Complex blocks should be reviewed before saving.

### Does this disable Heartbeat?

No. Select initial intervals or keep existing behavior, with optional content-type rules in the post editor.

### Which automatic embeddings are disabled?

Only automatic URL conversion in content and text widgets without block markup. Any content containing blocks keeps existing embedding behavior; explicit embed shortcodes remain enabled. This is not a general external-request blocker.

### What does disabling own embeddings do?

Core embed pages and public oEmbed responses for this site return HTTP 404, including embeds within the same site. Ordinary post links remain public. Previously cached external embeds may persist; manual iframes and copying are not prevented.

### Does Dashicons cleanup break stylesheet dependencies?

Only the direct enqueue for signed-out public visitors is removed. Dashicons remains registered and loads when another stylesheet depends on it. Login, admin, Customizer and signed-in sessions retain it.

### What does public search and author archive shutdown cover?

Native frontend search pages, search feeds, author archives and author feeds return HTTP 404. Core search forms and blocks are hidden. Native REST search returns 404 to visitors; authenticated users with edit_posts retain editor lookup. Admin search and normal posts remain available. Author archive URLs and the native users sitemap are suppressed. Custom forms, other REST listings, hard-coded links and cached pages need separate review.

### Can the large dashboard welcome panel be disabled?

Yes. Select Welcome panel under the core dashboard widgets. The native callback is removed without rewriting the user preference. Custom third-party welcome callbacks remain outside this core option.

## Comments and avatars

### Does complete comment shutdown delete existing comments?

No. The option suppresses core public comment features, management screens, templates, blocks, feeds, ordinary REST/XML-RPC access and dedicated assets. The narrower comment settings remain stored. Private editor notes retain native authorization, and shared WordPress styles remain usable. Direct custom queries and third-party comment interfaces need verification.

### What does local avatar mode protect?

Core avatar HTML and URLs use locally served profile images or a local placeholder. Gravatar HTTP requests and connection hints are blocked; other remote requests during avatar filters are blocked as well. Independent update traffic is unchanged. User assignments are per site and are not exported. Previously cached pages and custom avatar HTML that bypasses core need verification.

### Can subscribers upload their avatars?

Yes, through the separately authorized local-avatar form in their own WordPress profile. This does not grant general media-library upload permissions. Direct uploads accept JPEG, PNG, GIF, WebP and AVIF up to 4 MiB and 4096 by 4096 pixels, subject to stricter native upload limits and permitted file types. Ordinary media capabilities govern existing image selection. Images remain public WordPress media; removing an assignment does not delete the image.

## Blog, menus and appearance access

### Does disabling post management delete content?

No. Native post menus, New Post, dashboard offerings, direct screens, object editing/deletion and native REST management are restricted. Pages/media and other content types retain their rights, including shared taxonomy screens. Remote XML-RPC management and custom server-side writers are outside this administrative UI/native REST control; use the separate XML-RPC control if needed.

### What does public blog shutdown do?

Exclude native posts from ordinary frontend queries and public native REST reads/searches, comments, own embeds and the posts sitemap. Blog-only routes and feeds return HTTP404. Shared taxonomy archives can still show other content types. A latest-posts homepage becomes404: select a static page first. Authenticated native previews and permitted editor REST management remain available when management is enabled. Independent feed settings remain unchanged. Hard-coded custom queries/output, foreign APIs and caches need separate review.

### How do custom post names work?

Enable renaming and supply plural and singular text (up to80characters each). Native labels, classic result messages and dashboard counts use these names. Technical post type post, URLs, IDs and taxonomy names remain unchanged. Fixed third-party text is not translated. Stored names remain available after re-enabling post management. The naming checkbox and both fields share one card. Names appear only while renaming is enabled; turning it off retains the stored names without applying them.

### What happens to disabled classic widgets?

Selected native classic widgets are unavailable and do not render. Their saved instances and sidebar assignments are not deleted by Site Essentials. Re-enable them to restore output; check assignments after changing widget layouts. Block equivalents and third-party widgets are outside this option.

### What do the Widgets and Customizer restrictions cover?

Their native admin screens are hidden and direct access returns HTTP 403. The Customizer toolbar shortcut and native Header/Background links are also removed. Saved widgets, sidebar assignments and theme settings remain intact, and frontend output is unchanged unless separate widget controls are enabled. Third-party editors and REST management are outside these screen restrictions. The classic-widget-editor switch changes the interface only; selected Core widgets are a separate behavior control. A classic Bricks parent/child theme automatically loses native Site Editor menu links, including query-string variants. Bricks templates and other plugin menus remain available.

### How do appearance access policies and personal exceptions work?

Choose native permissions, block everyone, or select allowed roles. In selected-role mode an explicit personal block wins, followed by a personal allow, then any matching role. Multisite super administrators remain eligible unless personally blocked. Widgets and Customizer retain native capabilities; the policy only narrows access. Explicit classic-menu delegation permits the native menu screen and its known menu AJAX handlers without granting general Theme, Widgets, Customizer or Site Editor permissions. Native object/nonce checks and protected-content lookup gates still apply. Excluded widget/menu areas are protected in native Customizer settings and editing REST routes; public navigation reads remain unchanged. Third-party editors are outside scope. All rules are site-local. Role policies travel with settings/presets; personal exceptions are stored separately, excluded from every export and retained across preset/import/rollback operations. Save all settings saves both role rules and local exceptions after validation and stale-state checks. Local own-data clearing removes exceptions. Lookup and export notices are administrator-only. For comprehensive capability management, use a dedicated plugin such as Members.

### How do fixed menu-field policies work?

Choose each field independently: show link target, CSS classes or XFN; hide title attribute or description. All policies are off by default. They override native screen-option visibility for all menu editors while retaining their underlying personal choices, including when other screen options are saved. Hidden menu value inputs still submit unchanged values. Turning policies off restores personal choices. Bricks navigation cleanup is separate and optional; templates, template tags and bundles disappear from native menu/Customizer offers while existing links and template administration remain intact.

## Media and post destinations

### Are existing PDF thumbnails or content deleted?

No. PDF preview suppression applies to new fallback preview generation. Text options remove native output filters without rewriting stored content. Comment auto-link suppression leaves explicitly authored links intact.

### How does media file-size sorting work?

Enable the optional controls in Media library. Size display and sorting apply to the native list view; document-type filters extend both list and grid. Sorting implies column visibility. A local numeric index is prepared in batches of at most 50 attachments while an authorized user has the media screen open. Indexing can be paused; reopening resumes it. Reload the list after completion. Missing, external or remote-only files remain in the list and sort last. Only local attached files inside this site’s uploads are measured, without HTTP requests or thumbnail totals. Native metadata/file updates refresh the index while sorting is enabled. Direct filesystem changes without native attachment updates can leave old index values. No upload types are enabled. File replacement is not provided.

### How do alternative post destinations work?

Enable the module and select public content types under Alternative post destinations. Each supported content editor gains a native meta box (in the block editor, open Meta Boxes). Choose the normal address or an HTTP(S)/root-relative destination. Original public GET/HEAD singular URLs use temporary HTTP 302 redirects without redirecting previews, embeds, feeds, REST or editing. Native public permalinks use the target. Draft/private links stay native. Returning a content item to Normal WordPress address removes its own destination record. Disabling the module/type retains records and restores native behavior. No general redirect manager or URL history is provided. Destination fields appear only after selecting the alternative address. Stale destination forms are rejected; reload to see the current value.

### How is Page Links To migration controlled?

Save selected content types, then open Review Page Links To destinations or Tools → Alternative post destinations. Review pages of at most 25 records; nothing is preselected. Select the records to copy. Sources changed after preview, existing Site Essentials targets, unauthorized objects, unsafe URLs and local loops are skipped. Current underscore metadata and pre-v3 legacy keys are supported. New-tab intent is copied; nofollow is not invented. Original provider metadata is never deleted. While Page Links To is loaded, Site Essentials processing and editing pause. Deactivate Page Links To manually before using the replacement; no plugin is switched automatically. Select all available destinations on this page is optional and starts unchecked. Empty or truncated selections cannot copy data. Untitled content receives an ID label.

### What are the link and sitemap limits?

New-tab/noopener and optional nofollow attributes apply to native navigation-menu and wp_list_pages links. Arbitrary theme, builder and query-loop link renderers need their own attributes; no global frontend script rewrites links. Destination-only items are excluded from the native WordPress posts sitemap while enabled. Third-party sitemap/canonical behavior and cached pages require site-specific verification. The module makes no HTTP requests to check remote destinations.

### Are destinations exported or deleted with settings?

Configuration/preset exports contain only module activation and selected content types, never per-content URLs. The _site_essentials_target post metadata is part of the content itself. Configuration rollback/clearing, deactivation and uninstall retain it; clearing configuration disables processing. Edit the content destination directly to change/remove it. WordPress content export or backups may naturally contain this metadata.

## Website checks and diagnostics

### Why do reminders appear immediately?

Indexing, privacy and imprint checks are enabled by default. A compact, administrator-only first or changed-results notice appears on the Dashboard and SE settings, while work screens remain clear. Dismiss it personally or request a reminder in seven days. The full results and indexing decisions stay on Website checks; the Site Health dashboard widget keeps a short link available. No visibility setting is changed and no page is published automatically.

### How do indexing decisions work?

When blog_public discourages indexing, keep and acknowledge that decision or explicitly confirm allowing indexing. Acknowledgements belong to this site and are invalidated when native visibility changes. Reset confirmations to review again. This setting is a request to search engines, not an access block.

### How are legal pages checked?

Use the native WordPress privacy page assignment. An imprint is detected by exact Impressum/Imprint title or slug, unless explicitly assigned. Ambiguous results require assignment. Missing, unpublished, password-protected and empty pages produce reminders. Stored content is inspected without execution or external requests; no legal text quality assessment is performed.

### What about builder pages?

Known stored builder data, shortcodes and unsupported dynamic blocks are marked for manual review rather than declared empty. An authorized editor may confirm content for a published page. The confirmation is bound to the page/content fingerprint and is invalidated when relevant data changes. Template-only content or other builders may require separate checking.

### What can the PHP page reveal?

Only selected safe values for the current web request: PHP version, memory targets/current limit, upload/input/time limits, useful extensions, cache support and exposed Suhosin directives. No phpinfo, environment dump, paths, credentials or external connections. Configured targets are not reserved/available RAM. Missing directives are unavailable, not unlimited. Cache extension presence is not proof of connection or working page caching. The optional admin footer links to this page.

## Multisite and stored data

### Does it support Multisite?

Yes. Activate per site or network-wide. Site settings stay independent. Network administrators can enforce seven login/core choices, enable IDs in the network user list, choose a start preset for new sites and provide shared support information. The network overview reads stored diagnostic results and native upload quotas. Local support-widget settings take precedence. Existing sites are not reconfigured when you select a start preset.

### How are overlapping settings handled?

Site Essentials preserves comment restrictions from earlier filters and stricter incoming revision limits. It does not rewrite other providers’ network policies. If a supported provider already supplies local avatars, Site Essentials pauses its own avatar output, profile controls and uploads. Saved settings and image assignments remain available when that provider no longer supplies the function.

### What happens when I uninstall it?

Own settings, named local presets, the previous configuration, image assignments and network policies remain stored. Runtime changes stop when the plugin is inactive. Own temporary import jobs, attempts, expiry indices and scheduled cleanup are removed without flushing unrelated cache data; media files remain. The local RESET action is a separate, explicit operation with a confirmation field.

## Maintenance and editor helpers

### How does maintenance work?

Choose the built-in notice or a published WordPress page without a password. Save maintenance separately and preview the saved selection before enabling it. Visitors receive HTTP 503 with Retry-After; administrators retain access. Optionally allow selected logged-in staff roles. A private visitor link can last 1, 24 or 72 hours; its browser grant lasts no longer than 24 hours or the link expiry. Replacing or revoking the link invalidates existing grants. A link is not a login. It may appear in server logs or browser history; share over HTTPS with trusted reviewers only. The link is shown briefly only to the creating administrator. Access choices and links stay local and are not exported. Active Bricks, Elementor or Breakdance maintenance takes precedence. Clear or bypass page caches, including hosting/CDN caches, and check signed-out visitors and granted visitors separately. Anonymous REST restrictions are a separate option, off by default; they can interrupt forms, shops, webhooks and headless clients. Authenticated REST requests and valid private-link visitors retain native API access. AJAX and XML-RPC remain unchanged. This is not a complete privacy barrier and not a Coming Soon mode.

Maintenance shows its activation time when recorded, using the website time zone. Existing activations without a recorded time are explicitly marked. A normal save retains the time; disabling clears it and explicitly resuming after a provider pause starts a new period. Public checks show when they ran and distinguish failed requests from missing declarations or uninspected HTML. Their compact copyable summary omits remote bodies and URL query strings. Save or discard unsaved configuration changes before separate maintenance or public-check actions.

### Do editor helpers change my CSS or formats?

No. Format examples are read-only explanations. The width control resizes the existing Customizer editor; its CSS data, live preview, drafts and publishing remain native.

## Settings and avatar takeover

### Can I replace Falcon or Unbloater with Site Essentials?

Open Settings → Site Essentials → Import and export and review the settings takeover. Recognizable stored settings from Falcon, Unbloater and Disable Comments can be reviewed independently of an exact plugin version, even after deactivation or removal. With an active source plugin, its current configuration is the starting point. Unknown or ambiguous data is not guessed. Every setting starts with Keep current; select a source explicitly and review conflicts and behavior differences. No source code is loaded and no source plugin is changed or removed. One User Avatar image assignments and its default image have a separate, selected-copy review.

### How can I undo a settings takeover?

The confirmed takeover retains the full preceding Site Essentials configuration in its existing single previous-configuration snapshot. Review and restore that snapshot on the main settings page. A later settings save replaces the snapshot; export first for a lasting copy. Unselected settings, per-content-type overrides, personal exceptions and content are retained. Source or local changes since the preview require a new review. This does not synchronize plugins; after verification, deactivate and remove the source plugins yourself.

### Does a takeover change every site in Multisite?

No. Falcon settings are read from the current site. Network-active Unbloater uses its network option; only a network administrator can review that source, and selected settings are applied solely to the current website. Network policy is unchanged. File-editor restrictions are not imported into Multisite, and a network-locked login language setting is not offered for local takeover. Existing source plugins can continue controlling overlapping behavior until deactivated.



## What do the optional 1.1.0 conveniences change?

They remain off by default. See the administration conveniences guide for classic menus, last-login privacy, profile fields, environment ownership, video restrictions, media trash setup and bounded storage measurement.

## Site Health and updates

### What do source labels mean?

They identify who supplies the check or information, not its subject. A native section about plugins still comes from WordPress Core. Unambiguously matching additional plugin sections receive a Plugin label. Uncertain sources remain unlabeled; this is not a security rating.

### Why are Dashboard results missing?

After enabling the widget, open Tools → Site Health and let all native checks finish. The widget uses saved counts with a timestamp; it runs no checks itself. Missing, stale or invalidated results after check-selection changes are identified. A zero count is not a substitute for a completed check.

### Is a disabled check resolved?

No. It no longer runs or contributes to the assessment. Its underlying cause remains. Clear the selection, save Site Health choices and run the checks again to reactivate it.

### Do report omissions hide information in the admin?

No. They affect only copying the diagnostic report. All information remains visible. The text discloses omissions; review it before sharing. This is not complete anonymization.

### When does the translation preview appear?

The SE preview is available through WordPress 7.1.x when enabled under Admin interface, pending language packs exist and the account can update. WordPress 7.2 provides its own detailed translation-update list; SE keeps the saved choice without adding a duplicate. Automatic updates may already have installed pending packs. Native combined updating remains unchanged, with no individual selection added by SE.

## Maintenance access and abilities

### What do allowed roles and private links permit?

Selected logged-in roles and temporary private visitor links can view the website during maintenance. They gain no editing permissions. Links last 1, 24 or 72 hours; browser grants at most 24 hours and never beyond link expiry. Replacement or revocation also invalidates existing browser grants. Share only over HTTPS with trusted reviewers; URLs can appear in logs.

### Does maintenance also block REST?

Not by default. The separate anonymous REST option can interrupt forms, shops, webhooks and headless clients. Authenticated requests and valid private-link visitors retain native permissions. AJAX and XML-RPC remain unchanged. Maintenance is neither complete access protection nor Coming Soon.

### Can abilities change settings?

No. The three abilities only explain settings, compare configurations and preview presets. An authenticated user needs manage_options for the current site. Free text, personal access exceptions, maintenance links and secrets are excluded. No MCP adapter or external AI service is installed.

### What happens when resetting does not fully succeed?

Site Essentials reports an error rather than complete success and identifies remaining data areas. Already removed areas are not automatically restored. Investigate the error and retry if appropriate; export first. Media and WordPress content remain intact.

## Focused content and core controls

Enable Content at a glance under Dashboard to choose content types, arrange them with the arrow buttons and split them into Content and Templates. Only published items are counted; counts and links respect each user’s permissions. Types without a native list and unavailable types are omitted, while saved choices remain. Under Admin interface, Show content type keys on the Export screen makes duplicate labels distinguishable without changing WXR exports. Under WordPress features, Disable random content redirects is enabled by default, including on upgrade when no choice exists. Turn it off to allow the core feature. The WordPress defaults preset allows random redirects; Reset Site Essentials returns to the SE default restriction. WordPress versions before 7.2 retain the choice without applying it. On WordPress versions with a native detailed translation-update list, SE retains its preview setting and avoids showing a duplicate.

## Network policies, exports and maintenance access

### How do I disable random redirects across a Multisite network?

Network-activate Site Essentials, open Network Admin → Settings → Site Essentials, choose Disable random redirects on every site and save. This applies the SE restriction to every website in that network. Other restrictions are not overridden when you allow redirects.

### What do export counts include?

Counts describe the content type before export filters and exclude automatic drafts. Related media may also be exported. The count is not an XML file-size estimate.

### Can I keep legal pages accessible during maintenance?

Yes, optionally. Assign published privacy and imprint pages without passwords and enable the maintenance exception. SE serves their supported static text and formatting separately. Dynamic shortcodes and theme layouts are not executed. This is not a legal compliance assessment.

## Configuration and network conveniences

Choose an automatic-save interval and trash retention under the relevant settings. Zero retains the existing configuration; explicit server constants take precedence. A shorter trash period can permanently delete existing trash sooner. You can also prevent installation of newly bundled themes during core upgrades and hide only the command palette toolbar entry.

New upload filenames offer WordPress standard, lowercase only or consistent hyphenated names. Existing lowercase settings keep their effect; existing files and URLs are not renamed. Native upload validation and uniqueness checks remain in place.

Comment settings can hide the native website field and author-name website link. Optional recipient addresses affect native comment/moderation notifications; an optional account-change contact address changes only the contact placeholder. Email addresses entered here are included in configuration exports: review exports before sharing.

Network administrators can select a start preset for newly created sites and offer shared support information by role. A separately saved local information widget takes precedence, including local disabling. The paginated network overview reads stored diagnostic information and native upload quotas; it does not scan files or establish legal compliance.

The settings takeover reviews recognizable database structures from Falcon, Unbloater and Disable Comments independently of exact version numbers. Source plugins may be inactive or removed. Missing values are interpreted only when their meaning is established. One User Avatar image assignments and the default image can be reviewed and copied separately, with explicit replacement choices and object-permission checks. Source files and settings remain unchanged. Review source-only functions before deactivating a source plugin.

German translations include native `.l10n.php` files alongside PO/MO resources.


### Additional controls

**Site Health → Help for this section** offers short answers and relevant links. Independent binary settings use switches. Save the relevant form to apply changes.  Configure the Site Health dashboard widget to enable the personal **Website time and time zone** display. It shows website time when the dashboard loaded and changes no time settings. **Editor → Allow short descriptions for pages** adds native excerpts; the theme or builder controls their output. Saved excerpts remain after disabling this option.


### Does the conversation view work with Antispam Bee?

Conversations use native WordPress comments and moderation functions. Antispam Bee remains responsible for its spam detection. When it is active, Review spam opens the native WordPress spam list with available detection reasons. Spam stays outside conversations. Replies by authorized moderators follow the installed filter’s rules; SE does not force a spam exemption. Pending or spam replies report their actual status. A disabled WordPress trash does not cause permanent deletion through this view.

Known legacy Antispam Bee 2 reasons receive readable labels through Antispam Bee 3’s extension hook while conversations are enabled. Stored metadata and detection rules stay unchanged; existing labels take precedence.

### Can I take over existing Gravatar images?

With local avatars enabled, open Site Essentials → Local avatars → Review Gravatar takeover. Imports are off by default. Allow an import in each user’s own profile, or choose central administrator import; central mode removes profile import. Existing local assignments are retained. The separate optional guest import considers approved ordinary comments without a registered email identity. Confirm the external requests before starting; batches run while the page is open and can be paused/resumed. Each request sends an email-derived SHA-256 identifier and the server IP to Gravatar; these identifiers are not anonymous. Images are served locally afterward, without synchronization. User images are ordinary public media. Guest images use opaque, site-specific filenames under the site’s uploads/site-essentials/avatars/ directory; internal matching records include the email address. Cleanup removes only imported guest files with no eligible approved comments. Disabling imports retains images; a local SE reset removes assignments and permissions but retains files. Guest images and assignments should be included in site backups.

### Can I generate replacement avatars locally?

Yes. Under local avatars, choose initials or a geometric pattern in the existing default-image panel and save the default avatar separately. Existing choices stay unchanged until saved. Personal uploads and imported images take priority. Initials use the public display name, never the email address; missing usable names receive the SE placeholder. Patterns use a secret, site-specific derivation and stay consistent for the same identity; rotating WordPress security salts changes them. SVG images are generated locally as data URIs, without external services, fonts or additional media files. An existing default-image assignment is retained when changing styles. The preview uses Site Essentials as its example. Strict Content Security Policies must permit data images for these generated avatars.

### Can I show local avatars in the admin area while hiding them on the frontend?

Yes. Enable local avatars in Site Essentials and optionally its separate user-list avatar column. The account toolbar in the admin area and this SE column display local images independently of WordPress → Settings → Discussion → Show Avatars. That native setting continues to govern normal frontend avatar output, including the frontend toolbar. No global setting is changed, and the native user-name column is not forced to display an avatar.

### Which comments receive an author label?

![Comment labels with separate admin and frontend settings](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/screenshots/comment-labels-140-en.png)

The optional frontend label identifies the author of the respective post by their registered WordPress user ID, for both top-level comments and replies. The separate moderation-team label identifies users with comment moderation rights. Both labels can be enabled independently for the admin conversation view and the frontend. Administrator-controlled profile text overrides the site default; empty values fall back to the translated standard. If both apply, the author label takes priority unless both labels are explicitly enabled together. Neither option matches names or email addresses. FluentComments uses the frontend label in its initial output and AJAX comment list.
