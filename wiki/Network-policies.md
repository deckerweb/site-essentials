# Multisite: clear network policies

[Deutsch](Netzwerkvorgaben)

Under **Network Admin → Settings → Site Essentials**, seven settings can be enforced across every website in this network. Site Essentials must be network-active.

![Multisite: clear network policies](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/screenshots/network-policies-en.png)

## Disable random redirects across the network

For **Disable random content redirects**, choose **Disable random redirects on every site** and **Save network policies**. This blocks the WordPress random feature on every website in this network. It requires WordPress 7.2; older versions retain the choice without applying it.

- **Use the site setting:** Each website uses its saved choice.
- **Disable random redirects on every site:** SE blocks the feature everywhere.
- **Allow random redirects on every site:** SE removes its restriction everywhere. Other restrictions still apply.

## Login and update notices

Five login policies cover the language selector, administrator email confirmation, site icon, logo text and logo link. The icon, name and homepage always come from the respective website. The update policy hides only core update notices for users without update permission.

## User IDs and saved choices

The separate ID option adds copying and numeric sorting to the network user list. It changes neither roles nor local user-list choices.

Network policies do not overwrite local settings. They determine the effective result and lock the local control. Releasing a policy restores the saved local choice. Network reset removes all seven policies and disables the network ID column; local settings remain stored.

## New sites, support information and diagnostics

Network administrators can choose a start preset for newly created sites. Existing sites and their settings are not changed. Shared support information can be offered to selected roles; a separately saved local information widget has priority, including local disabling. The paginated network overview reads stored diagnostic results and native upload quotas. It does not scan files, change quotas or assess legal compliance. These conveniences are separate from enforced login/core policies.
