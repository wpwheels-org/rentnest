=== RentNest ===
Contributors: wpwheels
Tags: full-site-editing, block-patterns, one-column, wide-blocks, custom-colors, editor-style
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Full-screen, floor-by-floor block (FSE) theme for a house with three rental flats.

== Requires ==
FlatRent Core plugin (flats post type, availability fields, booking inquiries, dynamic blocks).

== Setup ==
1. Upload and activate the FlatRent Core plugin, then the RentNest theme.
2. Settings → Reading: "Your homepage displays" → "Your latest posts" or a static page.
   The theme's front-page template is used either way.
3. Flats → Add flat (three times). For each flat set:
   - Title: Flat 1 / Flat 2 / Flat 3
   - Flat details → Floor: First / Second / Third floor
   - Availability status (+ "Available from" date for Available soon)
   - Featured image = full-screen slide background (until set, an illustration is used)
   - Description in the editor, rent, specs, utilities, rules, gallery
4. Settings → Permalinks → Save once (registers /flats/).
5. Font: Appearance → Editor → Styles → Typography → Manage fonts → install
   "Plus Jakarta Sans" (Google Fonts) — it is downloaded to your site, no external calls.

== Templates ==
front-page    Full-screen slider: house → 1st → 2nd → 3rd floor → contact
single-flat   Flat detail: gallery, status, key facts, utilities, rules, inquiry form
archive-flat  /flats/ listing as cards
page, index, 404

== Slider ==
Snap scrolling, parallax, auto-slide (6 s, with pause button), up/down arrows,
right-hand floor navigator, hamburger full-screen menu (core Navigation, overlay "always").
Change timing/strength:
  add_filter( 'rentnest_slider_settings', function ( $s ) { $s['autoplay'] = 8; $s['parallax'] = 0.4; return $s; } );
Set autoplay to 0 to turn auto-slide off. Visitors with "reduce motion" get no parallax or auto-slide.

== Editing ==
Header, footer, hero slide and contact slide are patterns you can edit in the Site Editor.
Replace the [bracketed placeholders] (address, phone, neighbourhood) with your details.

== Copyright ==
RentNest WordPress Theme, (C) 2026 wpwheels.
RentNest is distributed under the terms of the GNU GPL v2 or later.
