# Local avatars

[Deutsch](Lokale-Avatare) · [Home](Home)

## Set up local images

1. Enable **Local avatars** in Site Essentials. A supported active avatar provider can pause SE output without removing saved assignments.
2. Assign profile images from the local Media Library. An administrator can separately choose a default image, initials or a geometric pattern; personal images have priority.
3. Enable the optional SE avatar column if needed. The admin account toolbar and this column can show local images while WordPress frontend avatars remain disabled.

## Copy existing images deliberately

- **One User Avatar:** Review saved assignments and the default image, select records and explicitly decide whether to replace an existing SE assignment.
- **Gravatar users:** Choose profile self-import or central administrator import. Central import removes the profile import action. Imports require active local avatars and explicit confirmation of external requests.
- **Guest comment authors:** Enable the separate guest import for eligible approved comments. Guest images are stored under the current site’s uploads; no user account is created.

Gravatar takeover sends an email-derived identifier and the server IP to Gravatar. It is an optional one-time transfer, not ongoing synchronization or a live fallback. Existing local assignments are retained. User images are normal media; guest images and their site-local matching data also belong in backups. Disabling import does not delete images.

[Import permissions, privacy and cleanup details](FAQ#can-i-take-over-existing-gravatar-images) · [Local replacement images](FAQ#can-i-generate-replacement-avatars-locally) · [Admin and frontend visibility](FAQ#can-i-show-local-avatars-in-the-admin-area-while-hiding-them-on-the-frontend)
