=== Björk ===
Contributors: Anlino
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_donations&business=anders%40andersnoren%2ese&lc=US&item_name=Free%20WordPress%20Themes%20from%20Anders%20Noren&currency_code=USD&bn=PP%2dDonationsBF%3abtn_donateCC_LG%2egif%3aNonHosted
Requires at least: 7.0
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: trunk
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A minimal block theme for blogs and personal websites.


== Description ==

Björk is a minimal theme for blogs and personal websites. It features a sticky sidebar menu on desktop for quick and easy navigation, and the clean design puts your content front and center. Björk comes with 12 color palettes and six font pairings that you can mix and match, and over 15 different block patterns that you can use to quickly build unique page layouts. Demo: https://bjork.andersnoren.se


== Installation ==

1. Make sure you’re running WordPress 7.0 or later.
2. Upload the theme.
3. Activate the theme.


== Copyright ==

Björk WordPress Theme, Copyright 2022-2026 Anders Norén
Björk is distributed under the terms of the GNU GPL.


== Licenses ==

Björk is derived from the Davis Blocks theme, Copyright (c) 2022 Anders Norén.
Davis Blocks is distributed under the terms of the GNU GPL version 2.0.

Björk bundles the following third-party resources:

Albert Sans font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Albert+Sans/

Geist Mono font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Geist+Mono

Literata font (instanced at the 12pt optical size)
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Literata

Newsreader font (instanced at the 18pt optical size)
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Newsreader

All illustrations in the theme files and screenshot.png by Anders Norén
License: Creative Commons Zero, https://creativecommons.org/publicdomain/zero/1.0/


== Frequently Asked Questions ==

= Where can I get support? =
Post your question in the Björk support forum on WordPress.org: https://wordpress.org/support/theme/bjork/

= Where can I request a feature or report a bug? =
Open an issue in the Björk GitHub repository: https://github.com/andersnoren/bjork


== Changelog ==

Version 1.1.0 (2026-12-11)
-------------------------
- Björk now requires WordPress 7.0 and PHP 7.4, and is tested with WordPress 7.2.
- Split the style variations into 12 color palettes and six font pairings that can be mixed and matched in the Site Editor. Sites that have already chosen a style keep it.
- Added six new color palettes (Paper, Night, Ingrid, Mono, Lilac and Forest) and three new font pairings (Paper, Mono and Forest), with Newsreader, Literata and Geist Mono included.
- Improved text contrast in the Simone, Helena and Burton palettes. All color palettes now meet WCAG AA contrast for text. Helena also has a lighter background, and Burton has dark pagination arrows.
- Cliff and Simone are now color palettes only, and Clayton is a font pairing only, since those settings were too close to the default to stand on their own.
- The site title is now only an H1 on a front page that lists the latest posts, and a paragraph everywhere else, so each page has one H1. A heading level chosen in the block settings is kept.
- Changes to templates and template parts, on sites where they haven't been modified in the Site Editor:
	- The mobile menu now uses the new navigation overlay, with the same page menu and social icons as the desktop sidebar. Both come from shared Menu and Social Icons template parts, so a change to one shows up in both.
	- Child pages are now always shown in the sidebar menu.
	- Added a main landmark to single posts, pages and the No Title template, so the skip link works there.
	- Made the text in templates translatable. The front page content now comes from a hidden pattern, so its text can be translated too.
	- The hero on the front page now has one H1 instead of two, with no visual change.
	- The copyright year in the footer now updates automatically, through a block binding.
- Updated the block patterns to current block markup, with translatable text, new testimonials, real copy instead of placeholder text, X instead of Twitter, and descriptions.
- The wide hero patterns now have one H1 instead of two, with no visual change.
- Removed a repeated ID from the featured items pattern.
- Fixed the full height hero pattern being hidden by the wide version, which used the same slug.
- Trimmed the Literata and Geist Mono font files, and recompressed an illustration.
- Updated the license header and the stylesheet version.

Version 1.0.0 (2026-11-03)
-------------------------
- Björk is now version 1.0.0, reflecting its status as a stable theme. No breaking changes.
- Tested with WordPress 7.1.
- Replaced the deprecated Comments Query Loop block name with the Comments block in the comments template part.
- Bumped copyright year in the footer to 2026.
- Updated the demo URL.
- Added the Requires at least header to style.css, and Description, FAQ, Copyright and Upgrade Notice sections to the readme.

Version 0.2.4 (2024-10-21)
-------------------------
- Improved styling of footnotes.
- Bumped copyright year in the footer to 2024.
- Bumped "Tested up to" to 6.6.

Version 0.2.3 (2024-05-03)
-------------------------
- Updated stylesheet enqueue to make sure the parent theme stylesheet is loaded even when a child theme is active.

Version 0.2.2 (2023-08-21)
-------------------------
- Removed opt-in of the opinionated wp-block-styles, since it causes issues with pull quote styles in 6.3.
- Updated styles to account for removal of wp-block-styles.

Version 0.2.1 (2023-02-24)
-------------------------
- Fixed local files being referenced in frontpage.html.
- Fixed the body margin being different in 0.2.

Version 0.2 (2023-02-10)
-------------------------
- Added WordPress 6.1 support.
	- Theme.json: Added spacingSizes.
	- Theme.json: Added element styles for button, heading, caption, and link, and removed the CSS it replaces.
	- Enabled fluid font sizes in theme.json.
	- Enabled useRootPaddingAwareAlignments in theme.json.
	- Reworked and reduced custom alignment styles to still support full alignments on mobile.
	- Enabled blockGap in theme.json.
- Removed some custom styles for the search form and tables from style.css.
- Bumped copyright year in the footer to 2023.

Version 0.1.10 (2022-10-07)
-------------------------
- Removed index.php, since it's no longer needed to pass the WordPress.org automatic theme review.

Version 0.1.9 (2022-09-28)
-------------------------
- Added the `left-sidebar` style.css theme tag (thanks, Justin).

Version 0.1.8 (2022-09-27)
-------------------------
- Updated <!-- wp:template-part --/> to omit the "theme":"bjork" code, fixing issues when modifying template parts in child themes (thanks, @janboddez).

Version 0.1.7 (2022-09-26)
-------------------------
- Cleaned up style.css.
- Updated inputs to only have buttons be set to -webkit-appearance: none, fixing checkboxes (thanks, Stanislav).

Version 0.1.6 (2022-09-15)
-------------------------
- Updated theme description in style.css with a link to the demo site.
- Set inputs to -webkit-appearance: none, fixing button display in iOS.

Version 0.1.5 (2022-09-09)
-------------------------
- Updated Albert Sans to use woff2 files, reducing file size and fixing font weight display in Firefox.

Version 0.1.4 (2022-09-09)
-------------------------
- Another stab at the blockGap issue, now by removing spaces around the values inside var() which seem to trip up Gutenberg.

Version 0.1.3 (2022-09-09)
-------------------------
- Fixed a blockGap issue causing missing gutters in columns when running the Gutenberg plugin.

Version 0.1.2 (2022-09-08)
-------------------------
- Removed a leftover line of CSS targeting the button in the Search Form block.

Version 0.1.1 (2022-09-07)
-------------------------
- Changed the loop.html template part to use the blog-grid-cols-2.php pattern by default, matching the demo site.
- Fixed the height of the sidebar being incorrect when the user admin bar is displayed (thanks, @JeroenRotty).
- Adjusted the theme description.

Version 0.1 (2022-09-02)
-------------------------


== Upgrade Notice ==

= 1.1.0 =
Requires WordPress 7.0. Separate color palettes and font pairings, six new palettes, a new mobile menu and translatable templates. Sites keep their chosen style.

= 1.0.0 =
Tested with WordPress 7.1, with an updated comments template.
