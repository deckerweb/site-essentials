# WordPress 7.2 and random redirects

[Deutsch](WordPress-72-de)

Under **Settings → Site Essentials → WordPress features**, **Disable random content redirects** is enabled by default, including after an upgrade without a saved choice. Saved choices are preserved. Turn the SE option off and save to allow the core feature. The WordPress defaults preset allows it; an SE reset restores the SE default restriction.

The restriction covers the public random feature, its variants and query parameter. It is independent of the maintenance REST restriction. Other plugins can impose their own restrictions.

Before WordPress 7.2, the choice is retained without taking effect. Prerelease checks used WordPress 7.2 RC4; stable-version testing remains outstanding.

Where WordPress already provides a detailed list of pending translation updates, SE avoids adding a duplicate preview. The saved choice is retained.

[Control random redirects across the network](Network-policies) · [Translation updates](Translation-updates)
