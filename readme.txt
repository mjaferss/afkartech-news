=== AfkarTech News ===
Contributors: afkaralawlama
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: news, magazine, rtl-language-support, custom-colors, translation-ready

Professional Arabic/English news magazine theme by Afkar Alawlama.

== Description ==
* Mega "More" menu showing all sections and sub-sections.
* Breaking-news ticker, top 3 authors with their latest articles.
* Hero story grid: one large story beside one medium and two small.
* Updated news, caricature beside readers' mail, British documents, interviews.
* Subscriptions box, numbered most-read list, written/read article tabs.
* Video section: paste a YouTube or other platform URL in the post's
  "Video URL" field and it plays inside the site.
* Social media icons with placement choice: footer shown by default,
  side rail beside the screen hidden by default, optional topbar.
* Full Customizer control: every homepage section can be shown/hidden,
  reordered, pointed at a category, given a count and its own accent colour;
  global primary colour (red by default), corner radius, animation,
  Arabic and English professional self-hosted fonts, dark/light mode,
  and an Arabic/English interface language choice.

* Jobs: for posts in the jobs category, an application link, closing date
  and source link in the post editor. When the closing date passes or no
  application link is set, the apply button is hidden, an editable
  Arabic/English "This job is closed — better luck next time" message
  (Customizer > Jobs) is shown instead, and a Closed badge appears on the
  card. A scheduled check (WP-Cron, every 6/12/24 hours per job, on by
  default) visits the source link you entered and marks the job closed
  automatically if the page is gone (404/410 twice in a row or a redirect
  to the homepage) or says the job is closed. Posts are never deleted.

== Privacy ==

The theme sets two first-party cookies only: the visitor language choice
(afn_lang, one year) and a per-article view marker (afn_viewed_<id>, six
hours) so Most Read counts each visitor once. View counts are stored as
post meta on your own site. No data is sent to Afkar Alawlama or any
third party. Video embeds load from YouTube/Vimeo or the platform of the
URL the editor entered. Social icons can reuse profile URLs already saved
in your site settings or a previous theme; nothing is transmitted. If job
source tracking is enabled (Customizer > Jobs), the theme requests only
the job source links the editor entered, with a short timeout and
private-address (SSRF) protection, to detect closed jobs.

Bundled fonts (Almarai, Cairo, Tajawal, IBM Plex Sans Arabic, Inter) are
self-hosted under the SIL Open Font License; see assets/fonts/LICENSES.txt.

== Changelog ==

= 1.3.2 =
* Jobs: application link, closing date and source link fields for posts in
  the jobs category; past closing date, missing link or a closed mark hides
  the apply button and shows the editable Arabic/English closed message
  (Customizer > Jobs) with a Closed badge on cards.
* Scheduled job-source tracking (WP-Cron) marks a job closed automatically
  when its source page disappears (404/410 twice in a row or a redirect to
  the homepage) or says the job is closed, with SSRF protection and a short
  timeout. Nothing is deleted; tracking can be turned off.

= 1.3.1 =
* Full audit: security, duplication, WordPress recommendations.
* Skip link, visible focus, labelled search, localized aria labels, primary menu support.
* Lazy images (hero eager with fetchpriority), cached social-link import, no admin email exposure.
* Video oEmbed limited to known platforms; ad code requires unfiltered_html capability.
* English mode no longer alters REST/feeds or cached term objects; no hardcoded site name.
* Hiding Subscriptions/Most Read/Articles or Caricature no longer hides sibling sections.
* Top authors via WP_User_Query instead of direct SQL; atomic view counter.
* Customizer capability declared on every setting; missing English site/weather fields added.
* Editor styles, custom background, responsive embeds, wide alignment support.


= 1.3.1 =
* Optional decorative view counts starting from an admin-set base (e.g. 1200) with a stable per-article random-looking offset, plus a hide-views switch.
* Card hover animation choices in the Customizer: corner curve completing around the card with shadow, lift, image zoom, shine, or off. Most Read items animate on hover too.
* Interviews and plain cards (e.g. Updated News) show the image filling the card with the title inside it; on hover they return to the classic layout. Turning animation off keeps the classic layout.
* Article cards use a distinct accent colour from the hero card by default.
* Publish time becomes the article creation date after 48 hours.
* Author avatar shape (circle/square/rounded) with frame on/off, colour, thickness and corner radius in the Customizer.
* Footer in the theme colour with a gradient like the cards; gradient style and strength in the Customizer.

= 1.2.1 =
* Most Read always shows 10 items per page with working in-place pagination, even with many posts.
* Footer social icons can fall back to social URLs already saved in site settings; Customizer fields include clear examples.

= 1.2.0 =
* Most Read shows 10 topics per page with in-place pagination (no reload), subscriptions below it in the same column.
* Articles in a two-column div aligned with the Most Read/subscriptions column, never taller than it.
* Footer social icons appear by default (RSS feed icon until links are entered in the Customizer).

= 1.1.1 =
* Card corner arc thickness halved (13px to 6.5px desktop, 11px to 5.5px mobile).
* Default article font changed to Almarai (Arabic body and headings); Inter remains the English default. Font choices remain in the Customizer.
* English article version fields (title, excerpt, content) in the post editor: in English mode only articles with an English version appear, with English titles, excerpts, content, categories, authors and site name, and no Arabic mixed into the English interface.

= 1.1.0 =
* Social media: 12 platforms with Customizer links and placement choice
  (footer shown by default, side rail hidden by default, optional topbar).
* Pro build with flexible settings: layout width, sticky navbar, ticker
  speed, hero layout, excerpt/meta controls, social icon style/size/colours/
  side position/labels, reading progress, back-to-top, share buttons,
  author box, prev/next, related count, four ad slots, custom copyright.
* Security hardening: whitelisted Customizer choices, clamped ranges,
  sanitised URLs/colours, secure language cookie, throttled view counter
  that skips editors and bots, escaped site name/description.
* Full Arabic/English RTL/LTR responsiveness verified on desktop and mobile.

= 1.0.3 =
* Rounded (semicircular) ends for the corner arc on panels and cards, matching the reference design.

= 1.0.2 =
* كيرف بطاقة ناعم كبير وسميك بقوس CSS واحد مطابق للصورة المقترحة، لا شريطين حادين.

= 1.0.1 =
* حافة بطاقة بقوس زاوية سميك قصير بلون القسم مطابقة للتصميم المرجعي.
* خطوط نص وعناوين عربية وإنجليزية وحجم خط من المخصص.
* تقريب التخطيط والمسافات والأقسام من الصورة المرجعية وتاريخ يتبع لغة الواجهة.
