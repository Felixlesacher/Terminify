=== KonstAnth – Einrichtungen, Veranstaltungen & Rundmails ===
Contributors: konstanth
Tags: events, institutions, newsletter, brevo, blocks
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.8.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Events, jobs, institutions and news as blocks and shortcodes, with institution-scoped accounts and optional Brevo newsletters.

== Description ==

KonstAnth supports the collaboration of anthroposophic institutions on an existing WordPress website. It provides content components that you place on pages you design yourself. It does not replace your theme: header, navigation, footer and fonts stay with the theme. The administration interface and public texts are in German.

**Components as blocks and shortcodes**

* Gutenberg blocks in the block category "KonstAnth", each with a live preview in the editor and settings in the sidebar: Events (with filters, list and month calendar), Upcoming events (the next events side by side for the home page, with a button to all events), Jobs, Institutions, News, Donations and Newsletter signup.
* Settings: institution (all or one), items per page (1-100), layout (list or grid) and an optional heading.
* Shortcodes keep working: [konstanth_events], [konstanth_aktuelle_veranstaltungen], [konstanth_jobs], [konstanth_institutions], [konstanth_news], [konstanth_donations], [konstanth_spendenaufruf] and [konstanth_newsletter], plus German aliases for events, jobs, institutions and donations. The earlier name [konstanth_termine] still works.

**Design**

* The design "Farbstimmungen" in the "Goldlicht" colours (gold, cream and dark brown for light beige pages) uses one pastel colour per category, inherits the font of your theme and adapts to the width of its column (on narrow columns the calendar becomes a list of days with events).
* Event pages show a wide banner with a card for date and title, picture and flyer on the left, the description on the right, an "In den Kalender" button (ICS file) and a link back to all events. Buttons and backgrounds use the "Goldlicht" colours.
* Colour contrast follows WCAG 2.2 AA. The animation of the selection chips is switched off when the system setting "reduce motion" is active.

**Institution-scoped accounts**

* A dedicated user role "Institution". An administrator assigns each account to one fixed institution. Several accounts can share one institution.
* Institution accounts can only edit the content and profile of their own institution and cannot see the sending settings. Administrators can edit everything.
* On public pages the name of the institution is shown instead of the account name.
* A role "Netzwerk" for the account of the network behind the platform: everything an institution account can do, plus network meetings (visible only to institution accounts, with an optional invitation by e-mail) and the donation appeal of the network on "Fördern" and the start page. It does not manage accounts, institutions or settings.

**Categories with colours**

* Administrators manage topic categories (for events) and institution types, each with its own colour. Text colours are calculated automatically for a minimum contrast of 4.5:1.
* An event needs one to three topics.

**Events**

* Start and end in the site time zone, location, optional registration link, "cancelled" status, public visitor information and internal notes that are never public (not on the website, not in the calendar export, not in emails).
* One-click duplicate of an event as a draft, calendar download (ICS), schema.org Event data, short permalinks such as /termin/, and noindex for filter pages and past events.

**Newsletter (optional, via Brevo)**

* Readers subscribe by topic (events from all institutions), to everything from chosen institutions, or to everything from all institutions ("Alles erhalten"), with double opt-in confirmed by a button.
* Institutions send a newsletter by ticking a box on an event, job or news item. The public content and featured image are reused, no second text is needed.
* Protection: administrators can require approval of institution newsletters, each institution may send at most one newsletter per calendar day, and an institution can be blocked.
* After activation the plugin is in test mode: no emails are sent and there is no connection to Brevo.

**Updates (via GitHub)**

* New versions are published as releases in the plugin's public GitHub repository and appear under Plugins like any other update. Content, accounts and settings are kept.
* For this, the website asks GitHub for the latest release about every 12 hours, and more often while an administrator has the Plugins or Updates screen open (see External services).
* Set `define( 'KN_DISABLE_UPDATES', true );` in wp-config.php to switch this off.

== Installation ==

1. Upload the plugin ZIP via Plugins > Add New > Upload Plugin and activate it. From version 1.2.0 on, updates appear under Plugins; before that, upload the new ZIP and choose "Replace current with uploaded".
2. Under Settings > General, choose a city time zone (for example Berlin or Zurich). Under Settings > Permalinks, "Post name" is recommended. Set the site language to German (Settings > General) so that month and weekday names appear in German.
3. Edit a page and add a block from the category "KonstAnth" (or use a shortcode).
4. Open the menu "KonstAnth" for the overview, categories and colours, and the sending settings (administrators only).
5. Optional: enter your Brevo details under KonstAnth > Brevo & Versand (sending settings), then switch on newsletters and switch off test mode.

== External services ==

This plugin can connect to the email service Brevo (https://www.brevo.com/). The connection is made only when an administrator has enabled newsletter delivery and switched off test mode. In test mode the plugin makes no calls to Brevo.

What it is used for: sending confirmation and subscription-management emails, keeping the subscriber lists up to date, and creating and sending email campaigns.

Endpoint: https://api.brevo.com/v3/

Data sent to Brevo: email addresses, subscription scopes (institution and content type, content type of all institutions, or topic), sender details, and the public campaign content including the URL of the featured image. Internal notes are not sent.

* Brevo website: https://www.brevo.com/
* Privacy policy: https://www.brevo.com/legal/privacypolicy/
* Terms of use: https://www.brevo.com/legal/termsofuse/

The plugin also asks GitHub (https://github.com/) for updates, but only when an update repository is configured and updates are not switched off with `KN_DISABLE_UPDATES`.

What it is used for: finding the latest release of the plugin and downloading its ZIP when an administrator updates.

Endpoints: https://api.github.com/ and https://github.com/ (release downloads, which GitHub redirects to a githubusercontent.com host)

Data sent to GitHub: the request itself, with the server's IP address, the plugin repository name and the WordPress user agent (WordPress version and website address). No content, accounts or visitor data.

* GitHub terms of service: https://docs.github.com/site-policy/github-terms/github-terms-of-service
* GitHub privacy statement: https://docs.github.com/site-policy/privacy-policies/github-general-privacy-statement

PDF flyers on event pages are drawn with pdf.js, which comes with the plugin (assets/vendor/pdfjs). Visitors' browsers load it from the website itself; no other server is contacted.

== Bundled components ==

* Plugin Update Checker 5.7 by Jānis Elsts (MIT license), lib/plugin-update-checker.
* pdf.js 6.4.299 by Mozilla (Apache License 2.0) with its decoders for JPEG 2000 (OpenJPEG, BSD), JBIG2 (PDFium, BSD) and ICC colour profiles (qcms, MIT) and a CMYK profile (CC0), assets/vendor/pdfjs. Licences and origin are in that folder (LICENSE, wasm/LICENSE_*, iccs/LICENSE, HERKUNFT.md).

The plugin's own code is licensed GPLv2 or later. The Apache License 2.0 is compatible with GPL version 3, so the plugin together with pdf.js is distributed under GPLv3 or later.

== Data retention ==

* Deactivating the plugin keeps all data and stops sending.
* Uninstalling (deleting) the plugin keeps all data, unless the administrator has enabled "Remove all KonstAnth data on uninstall" in the sending settings (German label: "Beim Löschen des Plugins alle KonstAnth-Daten entfernen"). In that case events, jobs, news, institutions, network meetings, categories, subscriptions, settings (including the donation appeal of the network) and the roles "Institution" and "Netzwerk" are removed. Images in the media library, user accounts and data stored at Brevo are not removed.
* Subscriptions are included in the WordPress privacy tools "Export Personal Data" and "Erase Personal Data". Data held by Brevo must be checked in the Brevo account separately.

== Frequently Asked Questions ==

= Does the plugin change my theme, header or navigation? =

No. It provides blocks and shortcodes only. You build the pages, the theme provides header, navigation, footer and fonts.

= Are emails sent right after activation? =

No. After activation the plugin is in test mode and sends no emails. Live sending needs a Brevo account and the settings described in the installation guide. Open test-mode jobs, including those awaiting approval, are closed as test runs when you go live and are not sent. They can only be scheduled again explicitly under "Rundmails" (newsletters).

= Can I create recurring events? =

Not in this version. Use "Veranstaltung kopieren" in the step "Prüfen" (or "Duplizieren" in the list) to copy an event as a draft and adjust the date.

== Changelog ==

= 1.8.3 =
* Changed: the choice fields for institutions and topics (Rundmail subscription and event filter) no longer divide words. Names break between words and after a slash, hyphenated names stay together while they fit into the line. The fields are wider, and institutions have room for two lines, so nearly all fields have the same height.
* Changed: in the event filter the topics stand above the institutions, both over the full width.

= 1.8.2 =
* Fixed: Rundmails failed on Brevo's free plan with HTTP 405 ("You are not allowed to avail tag option for your campaign"). Campaigns are now created without the "tag" field; the campaign name ("KonstAnth #<entry> Auftrag #<job>") still identifies the job.

= 1.8.1 =
* Changed: confirmation, management and result pages of the Rundmail subscription open at their box. Links in confirmation and management mails carry the anchor "#kn-rundmail", and the page scrolls to the box by itself (instantly, and only if the box is not already in the upper half of the window), also for links from older mails and when the form sits far down the front page. Without a box the general form carries the anchor, so "Zurück zur Anmeldung" returns to it.
* Changed: when Brevo refuses a request or the connection fails, "Rundmails" shows the error message next to the failed job, and the list of failed service mails shows it too. E-mail addresses in it are masked, also URL-encoded ones. Other HTTP answers of Brevo get a readable text instead of the bare error code; answers from 500 up are called an error at Brevo. A new attempt starts without the message of an earlier one.
* Changed: the "Rundmail" step of the input assistant and the Rundmail box name the readers who chose "Alles erhalten".

= 1.8.0 =
* New: subscription "Alles erhalten" in the general subscription form: all events, jobs and news of all institutions, including institutions added later. It is stored as three subscriptions (one per content type) that can be ended one by one; other choices in the same request are dropped because they are covered. Every Rundmail also goes to the matching "Alle Einrichtungen" list in Brevo; an address on several lists of one campaign still gets the mail once.
* Changed: confirmation and management links lead to a page of its own with the general subscription form instead of the front page, if there is one; the front page remains the fallback, and a page with the form of one institution is never chosen. The Rundmail footer names all institutions as a possible reason for the mail.

= 1.7.0 =
* New: contact persons for institutions ("Ansprechpersonen"): name, phone and e-mail per person, up to 12, with "Weitere Person hinzufügen" in the form and a live preview. The page of the institution lists them under "Kontakt". Empty rows are dropped on saving.
* Changed: phone numbers become separate call links when several are separated by "/" or ";", and "(0)" after the country code is left out of the dialled number.

= 1.6.1 =
* Changed: the name is written "KonstAnth" everywhere it is visible: menu, headings, notices, block names, help, mails (header, sender "… über KonstAnth", subjects, footer, invitations) and the donation box ("Das Netzwerk KonstAnth unterstützen"). Technical names (plugin folder, shortcodes, block IDs, admin page address, settings) stay the same.
* Changed: Brevo lists and campaigns are named "KonstAnth …"; the calendar file is called "KonstAnth-Veranstaltung-….ics". A saved sender name "Konstanth" becomes "KonstAnth" with the update, a name of your own stays.
* Fixed: with Yoast SEO, Yoast's sitemap leaves out what the WordPress sitemap leaves out: events that are over or have no end, and events, jobs and news of institutions that are not public (Yoast reads the database directly, past the visibility rules of the plugin).

= 1.6.0 =
* New: role "Netzwerk" for the account of the network. It can do everything an institution can (events, jobs, news, mails) and in addition enter network meetings and keep the donation appeal of the network. It does not manage accounts, institutions or settings.
* New: donation appeal of the network ("Spenden für das Netzwerk" in the backend): account (holder, IBAN with checksum, BIC, bank, purpose), an optional link for online donations, a general text and an appeal with heading, text, goal, amount received so far (entered by hand) and an end date. On "Fördern" the appeal, or without one the general text, stands above the institutions automatically, with a progress bar and the account or "Das Spendenkonto folgt in Kürze." The new block "konstanth: Spendenaufruf des Netzwerks" (shortcode [konstanth_spendenaufruf], alias [konstanth_network_donation]) shows it on other pages with a button to "Fördern"; the button appears once an IBAN or a donation link is entered. On a page the box above the list can be switched off in the block "konstanth: Fördern" ("Spendenaufruf des Netzwerks darüber zeigen") or with network="0".
* New: network meetings. They never appear on the website; institutions see the next one on their start page ("Nächstes Netzwerktreffen", next to the tiles) with place, online link and agenda. The network can invite all institutions by e-mail when saving a meeting: one mail per institution through Brevo to the contact e-mail in "Unsere Einrichtung", answers go to the network. Institutions without an address are named; nothing is sent in test operation. A second click or a running invitation never sends twice, an unclear answer from Brevo is noted, meetings in the past get no invitation, and online links (Teams, Zoom) are kept as entered.
* New: "Was wir anbieten" in the profile of an institution, one line per offer, shown as a list on the page of the institution.
* Changed: the sender of institution mails reads "… über Konstanth" with a capital K. The help explains meetings, the donation appeal and the offers.

= 1.5.1 =
* Fixed: the status line above the lists of events, jobs and news counted the entries of all institutions for institution accounts, for example "Entwurf (1)" for a draft of another institution, and the numbers did not match the list. Institutions now count only their own entries. The link "Meine" is gone for them, because entries belong to the institution and the list always shows all of them. Administrators see the counts of WordPress as before.

= 1.5.0 =
* New: institution accounts get a plain backend. After logging in they land on a start page "Was möchten Sie tun?" with large tiles (Veranstaltung eintragen, Stelle eintragen, Nachricht schreiben, Unsere Einrichtung, Hilfe) and lists of their next events (drafts without a date first) and open jobs (without expired ones). Accounts without an institution see a note and the help only. The start page replaces the WordPress dashboard; media library and import page leave their menu, the WordPress footer is hidden; the menu is short and in a fixed order (Startseite, Veranstaltungen, Stellen, Nachrichten, Unsere Einrichtung, Rundmails, Hilfe).
* New: events, jobs and news are entered with an assistant, one question per step (nine steps for events, eight for jobs, five for news). The preview stays on the right on wide screens and moves below on narrow ones. "Zurück" and "Weiter" lead through the steps, every step can be clicked directly, and "Prüfen" shows all entries with "Ändern" links and "fehlt noch" for missing required entries. After saving, a confirmation says in words where the entry stands and links to the website, a new entry and the start page. Errors and hints from the server open the step that needs a change and are read out by screen readers. A web address typed without "https://" gets it added; an invalid entry in another step opens that step with a message instead of blocking silently. "Zwischendurch speichern" keeps everything filled in so far, including a date without a time, and reports missing required entries only when publishing. The publish button follows a later publication date ("Veröffentlichung planen"). Administrators keep the "Klassische Ansicht".
* New: date, start and end are separate fields; without an end the event lasts two hours, and an end on another day needs the tick "Endet an einem anderen Tag"; over several days without an end time it lasts until 23:59 on the last day (the end field then stays empty, and the preview shows both days). Older forms with one date-time field keep working. Events can take over the address of their institution with one click.
* New: the help page is rewritten as short task chapters in plain language, with screenshots and numbered marks, "Mehr dazu" for details and a print button.
* Changed: all backend texts address the reader as "Sie". The editor shows a calm toolbar (bold, italic, lists, link, undo) and drops boxes konstanth does not use (custom fields, comments, revisions, theme settings; for institutions also excerpt, slug and author). Larger text and fields with a clear focus ring; buttons in normal size. The backend uses the colours of the website (Goldlicht), also for the buttons, links, checkboxes and focus rings of WordPress on all konstanth screens (lists and mail pages included) and, for institutions, on every backend screen including the WordPress menu and toolbar. Delete links stay red.
* The frontend and all e-mails are unchanged.

= 1.4.0 =
* New: a search bar above the lists of jobs, institutions and donations ("Stellen suchen", "Einrichtungen suchen", "Einrichtung suchen"). It finds title and text, the place, the institution and its category, so "Gesundheit" also finds the jobs of health institutions; every word must appear somewhere. Results are counted, "Suche zurücksetzen" clears the search, and paging keeps it. Works without JavaScript; search pages are not indexed. On by default, also on existing pages; the blocks have a switch "Suchleiste anzeigen", the shortcodes take search="0".
* Changed: the preview notice and a newsletter heading no longer use a dash.

= 1.3.3 =
* Changed: a PDF flyer on event pages now appears exactly as uploaded: its first page in its own format (A4 or any other size), without viewer frame, dark margins or round corners, also on phones. Picture flyers have no round corners either. "Flyer herunterladen" stays below and offers the whole file. Without JavaScript, or if the PDF cannot be read, only the button is shown.
* Changed: the banner of an event page reaches from window edge to window edge and sits directly below the site header (in Kadence without the theme's space above the content).
* Bundles pdf.js 6.4.299 by Mozilla (Apache License 2.0) to draw PDF flyers, with its decoders for JPEG 2000 (OpenJPEG, BSD), JBIG2 (PDFium, BSD) and ICC colour profiles (qcms, MIT) and a CMYK profile (CC0). It is loaded only on event pages with a PDF flyer and from the website itself, never from another server.

= 1.3.2 =
* Changed: event pages show the flyer next to the description, each taking half the width on larger screens: a PDF in the browser's own PDF viewer, a picture as picture. "Flyer herunterladen" stays below it. Browsers without a PDF viewer show only the button.
* Changed: the card with date and title, the event picture and the flyer on event pages have round corners (10 px).
* Fixed: a single upcoming event in the "Aktuelle Veranstaltungen" block no longer fills the whole row; the cards keep the width set by the number of events to show (one in three by default).

= 1.3.1 =
* Changed: every konstanth button has round corners (10 px), now also on event pages ("Zur Anmeldung", "In den Kalender", "Flyer herunterladen", "Alle Veranstaltungen") and the button of the "Aktuelle Veranstaltungen" block. The preview in the editors matches.
* Fixed: in German, the date in the "Aktuelle Veranstaltungen" block showed a double full stop after the weekday ("Sa.., 7. November").

= 1.3.0 =
* New: "Aktuelle Veranstaltungen" block and shortcode [konstanth_aktuelle_veranstaltungen] for the home page: the next events side by side, with a theme-styled button to all events. Past and cancelled events are left out.
* New: event pages with a wide banner, a card for date and title, picture and flyer on the left, the description on the right, "In den Kalender" and "Alle Veranstaltungen". Administrators set a default banner under konstanth → Darstellung; each event can have its own.
* New: a flyer for every event (PDF or image), offered as "Flyer herunterladen".
* New: all editors (events, jobs, news, institutions) open in a focus view with a toolbar, a live preview and picture format hints. The classic WordPress view stays one click away.
* New: konstanth → Anleitung, a step-by-step guide for institution accounts; administrators also see the platform chapters.
* Changed: the overview shows shortcodes only to administrators; institution accounts get quick actions instead.
* Changed: "Veranstaltung" instead of "Termin" throughout the backend, the website, the blocks and the newsletters. [konstanth_veranstaltungen] and [konstanth_aktuelle_veranstaltungen] join the existing shortcode names, which keep working. Addresses of event pages stay /termin/….
* Changed: the newsletter choice is a three-way switch: Keine, Sofort, Nach 24 h.
* New: addresses of events and institutions in separate fields: street and number, postcode, town, country (Germany, Switzerland, Austria) and the matching state or canton. Events keep an optional name of the place. Institution entries of the form "CH-8280 Kreuzlingen" are split into postcode, town and country once during the update.
* New: admission for events: no information, free, or a price as text (for example "15 €, ermäßigt 10 €"), shown on the event page, in the calendar file and in newsletters.
* New: "Brevo & Versand" (formerly "Versand-Einstellungen") explains the Brevo setup step by step, lists what is still missing and offers "Verbindung prüfen", which only reads account, sender and folder at Brevo and sends nothing.
* Changed: the website components and the newsletter use the fixed "Goldlicht" colours (gold, cream, dark brown) instead of violet; category colours stay. Own colours can still be set with the CSS variables on .kn-portal.
* Changed: duplicating an event also copies address, admission, flyer and banner.
* Changed: the focus view of the editors also works on phones; the toolbar grows with its buttons instead of covering the form.
* Fixed: institution accounts could not open "Neu hinzufügen" for events, jobs and news, because WordPress checked the page against "Posts → Add New".

= 1.2.1 =
* Fixed: deleting an event, job, news item, institution or account now removes all of its data, also when WP-Cron empties the trash, when WP-CLI deletes it or when an institution account deletes its own entry. Before, some internal fields could remain in the database. Data of other entries stays protected as before.

= 1.2.0 =
* New: one-click updates. New versions are published as releases in the public GitHub repository and appear under Plugins like any other update. Content, accounts and settings are kept.
* Bundles Plugin Update Checker 5.7 by Jānis Elsts (MIT license).

= 1.1.0 =
* New: Gutenberg blocks for events, jobs, institutions, news, donations and newsletter signup, with live preview and sidebar settings. Shortcodes still work.
* New: categories and colours (topics and institution types) managed by administrators.
* New: topic subscriptions in addition to institution subscriptions.
* New: approval switch for newsletters from institutions, a limit of one newsletter per institution and calendar day, and a block switch per institution.
* New: sender name in the form "Institution name über konstanth".
* New: newsletter steps (confirmation, management, messages) are shown inside the theme on the page with the signup block.
* New: subscriptions are confirmed with a button instead of automatically.
* New: "cancelled" status and registration link for events.
* New: duplicate events.
* New: short permalinks such as /termin/, /stelle/, /institution/ and /nachricht/.
* New: schema.org Event data, and noindex for filter pages and past events.
* New: design "Farbstimmungen".
* Fixed and hardened: draft preview, test jobs are never sent when going live, rate limits for signups, protection against sending from copied staging sites, WebP images are provided as JPEG in emails, upgrade routine for tables, schedule and permalinks.

= 1.0.0 =
* Initial release.
