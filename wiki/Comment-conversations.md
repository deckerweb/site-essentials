# Comment conversations

[Deutsch](Kommentar-Gespraeche) · [Home](Home)

![Desktop comment conversations](https://raw.githubusercontent.com/deckerweb/site-essentials/main/assets-github/screenshots/comment-conversations-en.png)

Enable **Offer a conversation view for comments** under **Comments and pingbacks** in Site Essentials. Open **Comments → Conversations**. This optional module starts off; enabling it does not replace everyone’s preferred view.

The left column lists 20 conversations per page by latest activity. Search matches the author, comment text or post title. The approval filter shows complete conversations with pending comments. The right column preserves reply relationships with limited indentation and parent links. Long conversations are split into pages of 100 comments, with the original question retained for context.

**Reply** opens a field; **Cancel reply** closes it while retaining the unsent text on that page. Navigation or reload discards it. WordPress processes actual replies and notifications using the logged-in account. Approve a pending comment before replying. More actions offers unapproval, spam and trash; destructive actions ask for confirmation when JavaScript is available. The native editor remains the editing route. Contact email is collapsed and IP addresses are not displayed.

The optional **Mark registered team replies** setting marks only comments associated with a registered account that has moderation permission on this website. Names and email matches are never treated as proof.

The view switch stores a personal, site-specific preference. Explicitly filtered native links still open the WordPress list, which remains available for bulk actions, spam/trash and special comment types. On mobile, the back link returns to the conversation list. Keyboard focus and labeled scroll regions are supported.

Personal read markers indicate new comments, not whether a question has been answered. Only fully displayed threads are automatically marked read; for long threads this is an explicit action. The latest 100 read positions are retained per moderator and site. These personal values are not exported in presets. Complete comment disabling pauses this module without clearing choices.

## Limits and data

The module uses native WordPress comments, not a duplicate content store. A derived topology cache contains IDs, relationships, dates and approval state, but no comment bodies, contact details or IPs. It expires after 60 seconds and is invalidated when comments change. List previews and the selected thread page load separately. Collections above **10,000 approved/pending normal comments** fall back to the native list with an explanation, rather than risk unbounded memory use. This limit does not limit WordPress itself. Search is performed only on request. Third-party comment types remain in their original interface.

Moderators need `moderate_comments` and the relevant content/comment permissions. Each operation verifies the native object permission and a nonce. Ordinary WordPress moderation and notification rules remain in force. Disabling/uninstalling retains personal view/read preferences; the explicit local SE reset removes them. Uninstall removes the derived cache. No public comment frontend is replaced.
