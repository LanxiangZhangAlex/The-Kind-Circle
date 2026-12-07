# Website maintenance

Updated 2026-11-24. [完整中文手册](MAINTENANCE-ZH.md) · [PDF](The-Kind-Circle-Maintenance-ZH.pdf)

## Editing ordinary pages

Use **Pages → Edit** and the visual block editor. Save, then open the public page and check it on a phone. English and Estonian are separate linked pages: update both versions. Avoid deleting and recreating an existing page because its ID may be used in menus, forms or site configuration.

## Team

Edit **Our team** for English and **Meie meeskond** for Estonian. In Document Overview, expand Columns and a member Group. Each member has an Image, Heading and Paragraph blocks for role, languages, personal message and LinkedIn link, in that order. Use Image → Replace to change the portrait. To add someone, duplicate a member column and replace every field, including the link target and image alternative text.

Portraits use a 4:5 display frame with scoped CSS crops. Replacing the image keeps the original file in the media library; preview the face position after replacing it. The current crop classes are defined in `team-page.css`. Keep two columns in each row; the six current profiles form three rows. Duplicate a two-column row for additional people rather than adding a third column to an existing row. Desktop uses columns; phones stack members vertically. Team is a separate page between About us and Resource in the main menu.

## Partners

Use the relevant **Pages** entries in each language to edit the partner page with native blocks. Add or duplicate an existing partner group, upload a logo or photograph, and edit its text and external link. If the same partner appears on the homepage, update that separate page section too. Partner entries are not currently a separate structured post type. KCC was added after Chamber Teahouse and before the enquiry section in both languages on 2026-11-24.

## In-person activities

Use **Events** as the source for the activity description, featured image, dates, location and booking settings. Use **Events → Bookings** to review participants. The upcoming/past lists use event data rather than copied frontend cards. Galleries belong in the event body; select images at an appropriate resolution and preview the lightbox.

Before emailing registrants, confirm the event, booking status, recipients and message. Do not expose attendees’ email addresses in a group’s To/CC field. Exported participant lists are private operational data and must stay outside Git.

## Online activities

**City Surprise:** create or edit a round, set its independent featured picture, clue image, hint, task and deadline. The featured picture appears in listings; the clue appears in the round details. Check-ins are shown publicly according to the round’s submission flow, with email kept private. Manage submissions and the selected participant in the City Surprise admin screens.

**Online projects:** maintain projects such as The Sky, The City and My Pet Family. Pet Family is ongoing with no deadline; Open/Paused/Ended controls its availability. Its form requires nickname, private email, pet name, one JPG/PNG/WebP photo up to 5 MB, a story up to 1,000 characters and public-display consent. Review photo submissions in the moderation screen before publishing them. Participant emails and unpublished photographs must not be committed to this repository.

Sky detail pages show the introduction, submission form/status, then the photo feed at the bottom. Both desktop and mobile show one submission per row; photos fit within a 560px maximum height and retain the lightbox.

The homepage shows in-person activities above online activities. The Activities page groups in-person and online activities in separate columns on desktop. Listings are generated from activity records; editors should not duplicate them manually in page HTML.

## Shared settings and newsletter

Use **Website content** for shared contact and social links, footer text, and form wording. Use **Appearance → Menus** for the EN/ET header and footer menus. Use **Newsletter** for subscribers and campaigns. An installed form or a successful submission is not proof that email was delivered: verify the actual mailbox when testing delivery.

## Routine upkeep

- Before updates, take a full database and media backup plus the current theme/plugin files. A WXR export or Git repository is not a full backup.
- Apply updates in staging first; check plugin compatibility, bookings, form validation, private data access and uploads.
- After changes, verify EN/ET, menu links, desktop/mobile, image sizes and activity status/deadlines.
- Periodically test restoration, review administrative access and remove obsolete private exports from operational storage according to the organisation’s retention decisions.
- Keep code changes in Git; keep live content, registrations, uploads and server configuration in the separate backup process.

## Guest likes and discussion replies

Every public City Surprise check-in and approved Sky or Pet Family photo has a red heart and shared like count. A signed, HttpOnly, SameSite=Lax cookie remembers a browser for 180 days, set on its first like; the server stores a derived visitor hash. Repeat requests for the same desired state do not add duplicate votes. Clearing cookies or using another browser creates another visitor identity, so this is not a one-person-one-vote mechanism.

Discussion replies need only a required nickname (80 characters maximum) and comment (2,000 characters maximum). No login or email is required. Replies are public, load 10 at a time, and use basic rate limiting, duplicate prevention, a honeypot and WordPress's disallowed-comment list. They do not trigger subscription or email notifications. No email, IP or user-agent field is stored in the reply object.

Manage replies in **Comments → Online activity comments / 线上活动评论**. Edit, Unapprove or Trash a reply without withdrawing its parent photo. If a parent entry or activity is no longer public, guest interaction reads and writes are rejected; restoring publication preserves previous reactions and approved replies.

Back up the complete database, including the prefixed `tkc_online_likes` table and WordPress `comments`/`commentmeta`. WXR and photo-export ZIPs alone do not restore likes. Updating Site Tools creates the likes table through an administrator-only schema upgrade. Rolling back plugin files leaves interaction data in the database; a full rollback may also require restoring the database.

## City Surprise description layouts

The task editor accepts either mission-only text or a complete formatted description. A complete description with a **Hint** or **Vihje** heading is rendered as authored, including its headings, gesture and instructions; automatic task sections are not added again. Use the editor heading menu, without editing code. Mission-only rounds retain the automatic hint/mission/gesture layout. Maintain each language separately. The area-hint field still supplies list cards; deadline and clue/cover images remain in their own settings.

## Cloudflare Turnstile and enquiry form validation

Maintain the native integration at **Contact → Integration → Turnstile**. The expected state is **Turnstile is active on this site**. The Cloudflare widget is named **The Kind Circle – WordPress forms**, uses Managed mode and permits **thekindcircle.ee**. Keep site/secret keys in runtime settings only; never copy them into Git or screenshots. Configure fresh keys after migration, and update allowed hostnames when changing domain. CF7 uses its native integration. Site Tools 1.9.2 reuses these runtime keys for the separate booking, newsletter and community-comment forms; keep both plugins active.

On 2026-11-24, all 12 enquiry forms were resaved after integration; the complete 19-form list showed zero configuration errors. As of 2026-12-07, Mail (2) autoresponders are disabled on all 12 enquiry forms to prevent confirmation mail being sent to arbitrary submitted addresses. The on-page success message remains. Organiser notification recipient remains info@thekindcircle.ee, with the submitter in Reply-To. Never use a visitor address as From.

EN/ET Contact pages generated valid client-side challenge responses. No real form was submitted and actual mailbox delivery remains unverified. Turnstile is not an SMTP service. Continue checking Flamingo as well as email; photo-submission forms retain skip_mail. Booking fields are unchanged. Site Tools 1.9.2 separately protects new public Events Manager bookings, Newsletter subscriptions and anonymous community-comment writes with Turnstile.

If validation fails, inspect the visible error, allowed hostname and whether challenges.cloudflare.com scripts are blocked. Check Flamingo before asking someone to resubmit. Do not disable protection just to silence an error.

## Site Tools 1.9.0 image compatibility

Newsletter's missing contract_key option receives an empty default without editing vendor files or adding a paid license. This prevents its PHP warning from corrupting protected image responses. Sky previews fall back to the full image if only the thumbnail is missing, while retaining publication checks. A rejected or withdrawn image being inaccessible is expected. Do not move private photos into public uploads to work around this.

The original setup files are seed content, not current team/partner exports. Do not rerun setup to update native pages.

## Mail queue and hosting block (2026-12-06)

Site Tools 1.9.1 queues WordPress `wp_mail` notifications in the private database table `{prefix}tkc_mail_queue`. Maintain it at **Tools → Mail queue / 邮件队列**. New messages are saved while sending is paused. The queue was deliberately left **PAUSED** pending Zone's removal of the web-server sending restriction; do not treat deployment as restored delivery.

When running, one worker hands off at most one message per 60 seconds, protected by a MySQL named lock. A hosting HTTP cron calls `https://thekindcircle.ee/wp-cron.php` at minutes 00, 05, 10, …, 55; site traffic can trigger WordPress cron between these checks. Low traffic can therefore delay multiple notifications by several minutes. No fixed delivery time is guaranteed.

`queued` means saved; `handed_off` means the transport accepted the send request, **not mailbox delivery**. A Zone `discard` can still follow an accepted PHP mail call. Check Zone logs and the actual recipient mailbox after unblocking. Transport errors retry after five minutes, at most three attempts; `failed` needs technical review. A killed/exceptional worker leaves `uncertain` for investigation rather than automatic resending. Successful payloads and private attachment copies are cleared; brief subject/state metadata is retained for seven days.

The queue captures temporary HTML/from filters and copies attachments to protected storage before form cleanup. Include the queue table and protected `mail-queue` attachment subdirectory in backups. Do not deactivate Site Tools or roll back to 1.9.0 with pending mail: the old version sends new messages immediately and does not drain the queue. Do not use independent SMTP/API newsletter transports or run bulk campaigns while relying on this limiter.

After Zone confirms unblocking: review pending messages and any expired links, resume in Tools, verify the controlled test and Zone `sent` status plus real receipt, and then review missed bookings separately. Messages discarded before 1.9.1 are not automatically recovered; avoid duplicate confirmations when resending them.

Organiser notifications now go to the organisation mailbox. Mailbox forwarding delivers administrator copies while retaining the original; the extra Events Manager event-owner copy was disabled to avoid duplicates. Personal forwarding targets belong in Zone settings, not this public repository.

## Form abuse incident and protection (2026-12-07, Site Tools 1.9.2)

Zone identified a Contact enquiry auto-reply to a blacklisted submitted address as the trigger for the 2026-11-24 restriction. The incident preceded the Turnstile installation later that day. A rate-limited queue controls volume; it does not prevent this abuse or remove the provider block.

All 12 enquiry Mail (2) auto-replies are now off; organiser notification and Reply-To remain. New setup defaults also keep auto-replies off. Photo submissions retain skip_mail. Do not re-enable visitor auto-replies merely to acknowledge receipt: use the existing on-page success message.

CF7 natively verifies its challenge on the server. Site Tools also fails closed if that integration is inactive. Separate Site Tools guards verify public event bookings, Newsletter subscriptions and comment writes before their records/notifications are created. They require a successful Cloudflare Siteverify response, matching hostname and matching form action. Missing, malformed, expired/reused or invalid tokens and verification-service failures are rejected. Reading comments and liking posts retain their existing nonce/rate limits. Administrator booking edits, cancellation and reminders remain separate from public new-booking validation; trusted Newsletter imports/cron remain available.

Maintain keys only at Contact → Integration → Turnstile. Never publish the secret. Tools → Form protection / 表单防护 shows integration status and offers no-mail rejection checks and a real challenge verification. A successful diagnostic verifies the challenge chain only; it is not proof of mailbox delivery. Test the public EN/ET forms after changes and inspect Flamingo/bookings/subscribers as appropriate. Do not bypass challenges to fix a submission error.

The queue remains paused until Zone confirms unblocking. Review pending recipients and expired links before resuming; then verify Zone logs and actual mailboxes. Software update status and the live challenge/rejection checks must be verified independently from GitHub tests. Existing forwarded-mail configuration is independent of website sending.

Deployment verification on 2026-12-07: Siteverify returned HTTP 200 and rejected the invalid diagnostic token; a real browser challenge passed server hostname/action validation without creating mail or records. EN/ET event and newsletter forms generated tokens, and the opened community-comment form did too. GitHub checks passed: 25 protection, 41 interaction, 23 queue and 22 description checks. WordPress reported core/plugins/themes up to date. The sending queue was still PAUSED with its existing single test notification; no delivery restoration is claimed.

## Sending restored and receipt verified (2026-12-07, 15:10 EET)

Zone support confirmed removal of the restriction. The queue was reviewed and resumed: its only retained message was a diagnostic Events Manager test, with no accumulated attendee messages. That message was handed off at 15:07 EET and independently found in the administrator Gmail inbox, with SPF/DKIM/DMARC passing.

A second controlled enquiry was submitted through the public Contact form with native Turnstile verification. It generated only the organiser notification. At 15:10 EET, the queue handed it off and its copy arrived in the administrator Gmail inbox addressed to the organisation mailbox. Received headers identify ZoneMTA Forwarder, confirming the organisation-mailbox forwarding path. SPF/DKIM/DMARC passed. The queue remains RUNNING, at most one handoff per 60 seconds; both diagnostic rows are handed_off and no messages remain queued.

This supersedes the earlier PAUSED status above. The other administrator's personal mailbox and the retained original in the organisation webmail were not directly inspected in this check. Zone dashboard authentication had expired, so delivery was verified through actual Gmail inbox messages and forwarding headers rather than a fresh Zone log review. Old messages discarded before the queue existed are not automatically resent. Review those separately and avoid duplicate confirmations. Keep the form-abuse protections and disabled enquiry auto-replies in place.
