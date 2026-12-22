# Maintenance mode

[Deutsch](Wartungsmodus) · [Home](Home)

Explain a short interruption and selectively allow the people maintaining the website to view it.

![Maintenance display, allowed roles and temporary visitor links](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/screenshots/release120-maintenance-en.jpg)

## Video walkthrough

[![Maintenance mode: Set up and reopen](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/video-preview-maintenance-en.svg)](https://www.youtube.com/watch?v=SKJvTB9bM8E)


## 1. Choose and preview the display

Under **Settings → Site Essentials → Maintenance mode**, choose the **built-in maintenance notice** or your **own WordPress page**. The built-in notice needs no page. A custom page must be published and have no password; use the Block Editor or Classic Editor to design it.

Use **Save maintenance mode** separately, then **Preview saved maintenance page**. Preview does not activate maintenance. After previewing, select **Enable maintenance** and save separately again.

Visitors receive HTTP **503 Service Unavailable** with `Retry-After`. Administrators retain access. A subtle orange Toolbar indicator highlights active maintenance. Active Bricks, Elementor and Breakdance maintenance modes take precedence.

## 2. Allow access deliberately

Administrators remain allowed. Select additional logged-in staff under **Additional staff roles** and **Save maintenance access** separately. This grants no additional editing permissions.

A **private visitor link** allows temporary viewing without signing in. It lasts 1, 24 or 72 hours; the browser grant lasts at most 24 hours and never beyond the link expiry. A new link is shown briefly only to the creating administrator. Replacing or revoking it invalidates existing browser grants too.

Share only over HTTPS with trusted reviewers. The URL can appear in server logs or browser history. Maintenance status, page assignment, roles and visitor links stay local and are excluded from presets and configuration transfers.

## 3. Restrict REST only when appropriate

**Restrict anonymous REST requests during maintenance** is separate and off by default. It can interrupt forms, shops, webhooks and headless clients. Authenticated requests and valid private-link visitors retain their native WordPress permissions. AJAX and XML-RPC remain unchanged.

## 4. Check visitors and caches

After enabling or disabling maintenance, use a private browser window. Test signed-out visitors, allowed roles and any visitor link separately. Hosting or CDN page caches may require clearing or bypassing even without a cache plugin. Caches must respect the maintenance cookie for allowed visitors.

## Deliberate boundaries

Maintenance is not complete access protection or a Coming Soon mode. HTTP 503 is intended for a temporary interruption. A long-term announcement page has different availability and search-engine requirements. [Why we keep these workflows separate](Deliberate-choices).

## Public legal pages during maintenance

Under **Maintenance → Public legal pages during maintenance**, optionally keep the existing privacy and imprint pages available. Save with **Save maintenance mode**. Page assignments stay in **Website checks**; there is no second selection here.

Only published, password-free pages with stored text qualify. They return HTTP 200 in a reduced view with text formatting, links and a system font; other visitors receive HTTP 503. Theme templates, builder rendering, shortcodes and embedded services are not executed. Review the complete text in the signed preview before activation. Empty or unavailable pages are not exempt. This is a technical aid, not an assessment of legal compliance.

The built-in notice adds available links automatically. For your own maintenance page, copy the public links shown in the option into its content yourself. They deliberately use the native `page_id` address so alternative destination settings do not rewrite them. The option only affects Site Essentials maintenance, remains local and is excluded from presets and configuration exports. Clear or bypass hosting/CDN page caches and test without an administrator login.

[Site Health](Site-Health) · [Website checks](Website-checks) · [FAQ](FAQ)

## Preview and website layout

Administrators normally bypass maintenance and see the full website. Use **Preview saved maintenance page** or **Preview saved exception** to see the visitor-facing reduced view. The built-in notice keeps this preview context when navigating to privacy/imprint pages and back. The built-in notice and reduced legal pages do not load theme head/footer hooks; your authored maintenance page keeps its normal content hooks.
