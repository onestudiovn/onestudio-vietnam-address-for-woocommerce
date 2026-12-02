=== OneStudio Vietnam Address for WooCommerce ===
Contributors: onewpstudio
Tags: woocommerce, vietnam, address, checkout, provinces
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Integrates the latest Vietnamese administrative addresses into WooCommerce. Supports converting old addresses to new addresses.

== Description ==

OneStudio Vietnam Address for WooCommerce integrates the Vietnamese administrative address system into the WooCommerce checkout form. All Province/City, District, and Ward data is bundled with the plugin - no API key required, no dependency on an external service, no risk of interruption.

This is an independent plugin, not affiliated with, endorsed by, or sponsored by WooCommerce or Automattic. WooCommerce is a trademark of Automattic Inc.

= Key features =

* **Vietnamese address integration**: Replaces or extends WooCommerce's default address fields with the Province/City - District - Ward system
* **Supports both structures**:
  - Old structure (before 1 July 2025): 63 provinces with 3 levels (Province - District - Ward)
  - New structure (after 1 July 2025): 34 provinces with 2 levels (Province - Ward)
* **Both Classic Checkout and Block Checkout supported**: see "Block Checkout support" below
* **Searchable dropdowns**: Province/City, District, and Ward fields are searchable (type to filter) on Classic Checkout, using the Select2 library already bundled with WooCommerce - toggleable in settings if it ever conflicts with a theme
* **Bundled data**: The full list of Provinces/Cities, Districts, and Wards (both structures) ships inside the plugin - works immediately after installation, no external API calls, no internet connection or API key required
* **Optional data server**: By default the plugin uses only its bundled data and makes no outside requests. To receive administrative changes without waiting for a plugin update, you can point it at a data server you run (the server is open source). If that server is unreachable, the plugin falls back to the bundled data, so checkout is never interrupted
* **Automatic conversion**: Converts existing orders from the old address structure to the new one, using a bundled conversion table
* **Friendly interface**: A complete, easy-to-use settings page inside WooCommerce Admin
* **Admin display**: View detailed address information on the order edit screen

= Requirements =

* WordPress 5.8 or later
* WooCommerce 5.0 or later
* PHP 7.4 or later

= Block Checkout support =

The plugin supports both **Classic Checkout** (shortcode) and **Block Checkout** (the default for new stores since WooCommerce 8.3+):

* **Classic Checkout**: full support for both address structures (new: Province/City → Ward, and old: Province/City → District → Ward).
* **Block Checkout**: new structure only (Province/City → Ward) with a real-time ward-search autocomplete field. Requires WooCommerce 8.9 or later. The old structure (with District) is currently only available on Classic Checkout.

If your WooCommerce version is older than 8.9 and you're using Block Checkout, the plugin shows a notice in the admin area, and you can enable "Cart and checkout shortcodes" under WooCommerce > Settings > Advanced > Features to switch to Classic Checkout.

= Languages =

Vietnamese and English are supported out of the box. When your site language is set to Tiếng Việt, WordPress installs and updates the Vietnamese translation automatically, with nothing to configure. Translations into other languages are welcome at https://translate.wordpress.org/projects/wp-plugins/onestudio-vietnam-address-for-woocommerce/

= Usage =

1. Install and activate the plugin
2. Go to WooCommerce > Vietnam Address
3. Choose the default address structure (new or old)
4. To convert existing orders, scroll to the "Old-to-new address conversion tool" section and click "Convert Now"

== Installation ==

= Automatic =

1. Log in to your WordPress Admin
2. Go to Plugins > Add New
3. Search for "OneStudio Vietnam Address for WooCommerce"
4. Click "Install Now" and then "Activate"

= Manual =

1. Download the plugin file
2. Unzip and upload the `onestudio-vietnam-address-for-woocommerce` folder to `/wp-content/plugins/`
3. Activate the plugin from WordPress Admin > Plugins
4. Configure the plugin under WooCommerce > Vietnam Address

= After installation =

1. Go to WooCommerce > Vietnam Address
2. Choose the appropriate default address structure
3. Save settings

No account registration or API key is required at any step - the address data already ships with the plugin.

== Frequently Asked Questions ==

= Does the plugin require an API key or an external account? =

No. All Province/District/Ward data is bundled with the plugin and works immediately after installation, with no registration or connection to an external service required.

= Can I use both address structures at the same time? =

No, you can only choose one of the two structures (old or new) at a time.

= How does old-to-new address conversion work? Is it reliable? =

When you click "Convert Now" in the Old-to-new address conversion tool section of the settings page, the plugin looks up each order against a bundled old-to-new mapping table (built from administrative mapping data officially published by VietMap, not a live API). The lookup happens entirely locally on your own server - **no network requests are made during conversion**, even if you have an API Server configured, so the speed and reliability of conversion never depend on any external service.

About 97% of old wards convert automatically with an exact 1-to-1 match. A small number (~3%) were split into multiple new wards after the administrative merger; those cases are flagged as "needs manual review" instead of being guessed, so you can confirm the correct address yourself for those orders. The original address the customer entered is never overwritten or deleted - the converted result is saved to separate fields, entirely apart from the original data, so it can always be cross-checked if needed.

= Is the plugin compatible with my theme? =

The plugin is designed to be compatible with most WooCommerce themes. If you run into a display issue, please reach out via support.

= What is the "API Server" field on the settings page? =

It is blank by default, and that is all most stores need: the plugin then uses only the address data bundled with it, which is updated with each plugin release. Administrative data comes from VietMap (https://github.com/vietmap-company/vietnam_administrative_address).

If you want administrative changes (renamings, province/ward mergers, etc.) without waiting for a plugin update, you can run your own data server from the open-source code at https://github.com/onestudiovn/onestudio-vietnam-address-api-server and enter its address here. If that server is ever unreachable, the plugin falls back to the bundled data immediately, so checkout is never interrupted.

== External services ==

By default this plugin connects to no external service: all address data is bundled with it.

It only connects to a server if a site administrator enters one in the "API Server" setting, normally a copy of the open-source data server (https://github.com/onestudiovn/onestudio-vietnam-address-api-server) that they run themselves. The plugin then fetches Vietnamese administrative address data (provinces, wards, and old-to-new mapping tables) from that server so administrative changes arrive without a plugin update.

What is sent: only administrative lookup codes (e.g. a province or ward code) as GET request query parameters. No personal data, customer information, or order data is ever sent.

When it is used: when a customer loads the checkout page (to look up province/ward lists for the address fields), when the administrator clicks "Test Connection" on the plugin's settings page, and via a background cache-warming job that runs shortly after the API Server setting is saved.

If the configured server is unreachable, the plugin falls back to the bundled data, so checkout is never interrupted. The plugin author operates no data server of its own.

== Screenshots ==

1. Plugin settings page
2. Checkout form with Vietnamese address fields
3. Address information on the order admin screen
4. Bulk address conversion tool

== Changelog ==

= 1.1.7 =
* Fixed the Province/City and Ward dropdowns being rebuilt after every checkout refresh. A dropdown the customer had open closed, keyboard focus was lost, and what they typed next (for example the street address right after picking a ward) went nowhere. Each refresh also bound the field events again, so every province change sent one more request than the last. Fields are now only rebuilt if a theme or plugin actually re-rendered them
* Fixed picking a Province/City, District or Ward with the keyboard (type to search, then Enter) on Classic Checkout after switching between the old and new address structures: the pick did not register and the browser console showed a JavaScript error. A replaced dropdown could reopen itself on Space or Enter typed elsewhere on the page
* Checkout fields no longer get fixed 48% widths from the plugin's stylesheet and inline styles. They use WooCommerce's own form-row-first/form-row-last/form-row-wide classes, so themes that lay out the checkout in a grid no longer show them squeezed into a quarter of the form
* The plugin no longer has a default data server and makes no outside requests unless an administrator enters a server address. The onestudio.vn domain behind the previous default no longer exists. Sites where an older version saved `https://api.onestudio.vn` (or, before 1.1.6, `https://api.jungdev.com`) switch to the bundled data automatically on update; any other address is kept. A blank "API Server" field now really means bundled data only, as the readme always said
* Plugin URI, Author URI and the settings page's "Learn more", "Contact Support" and "Website" links now point to WordPress.org and GitHub instead of onestudio.vn

= 1.1.6 =
* Renamed the plugin to "OneStudio Vietnam Address for WooCommerce" and updated the slug/Text Domain to `onestudio-vietnam-address-for-woocommerce`, per WordPress.org plugin review feedback that the previous name was too generic/descriptive to be sufficiently distinctive in the directory (an initial "OneWPStudio" choice was also rejected by the automated checker for containing the restricted term "wp")
* Updated the Author/Author URI to OneStudio / https://onestudio.vn to match the new plugin identity
* Fixed the "Tested up to" header, which had fallen behind the current WordPress version
* Fixed the Contributors field, which listed a username that didn't match the actual WordPress.org account for this plugin
* Scoped the Block Checkout compatibility notice to this plugin's settings page and the WooCommerce settings/Plugins screens only, instead of showing on every admin page
* Limited the "WooCommerce is required" admin notice to users who can actually act on it (install/activate plugins), instead of showing it to every logged-in admin user on every screen
* Moved translation loading from the `plugins_loaded` hook to `init`, per WordPress 6.7+ guidance (calling translation functions before `init` now triggers a `_doing_it_wrong()` notice)
* The WordPress.org submission package no longer bundles compiled .po/.mo translation files (WordPress.org generates and serves these automatically via translate.wordpress.org); the .pot template is still included. The GitHub-distributed version is unaffected and still ships with all bundled translations

= 1.1.5 =
* Fixed a critical text domain mismatch: this plugin was renamed to "Vietnam Address for WooCommerce" in 1.1.0, but its Text Domain and translation files were never updated to match - WordPress.org derives the plugin's slug from the Plugin Name, which would have been `vietnam-address-for-woocommerce`, not the `vn-address-for-woocommerce` used everywhere in the code since. All translation calls, the Text Domain header, and the language files (.po/.mo/.pot) are now renamed to `vietnam-address-for-woocommerce` to match. This is required for translations to work correctly once hosted on WordPress.org
* Fixed stale `Project-Id-Version` and `X-Domain` headers in the language files, left over from the very first 1.0.0 release under the old plugin name

= 1.1.4 =
* Fixed uninstall.php not removing the "Searchable Dropdowns" setting, left over from a plugin uninstall
* Removed two unused converter methods left over from an earlier version of the admin UI (no behavior change - they were never called from anywhere)
* Final pre-submission code review: fresh pass with the official Plugin Check tool, full manual read-through of every file for escaping/sanitization/nonces, and a check for leftover debug code - none found beyond what's already fixed above

= 1.1.3 =
* Added searchable dropdowns (type to filter) for Province/City, District, and Ward on Classic Checkout, using Select2 already bundled with WooCommerce - no extra scripts loaded. New setting to turn this off if it ever conflicts with a theme
* Fixed a real Block Checkout display bug: on stores where the default country isn't Vietnam, WooCommerce's own Country/State/City/Postcode fields weren't being hidden and visibly overlapped this plugin's own Province/Ward fields. These are now always hidden regardless of the store's configured country
* Fixed the Ward field on Block Checkout showing two overlapping pieces of text (its own label plus a redundant placeholder) in the empty state
* Removed INSTALLATION.md - its content was already duplicated (and, in a few places, outdated) in this readme's Installation and FAQ sections
* Verified checkout rendering across 10 of the most-used free WooCommerce themes (Storefront, Astra, OceanWP, GeneratePress, Neve, Kadence, Hello Elementor, Blocksy, Woostify, Sydney), on both Classic and Block Checkout and both address structures

= 1.1.2 =
* Fixed the "Convert Now" button staying stuck on "Converting..." after a conversion finished
* Address conversion now runs in small batches (50 orders per request) instead of one single request, so stores with a very large number of orders can no longer hit a PHP timeout or memory limit during conversion; the progress bar now reflects real progress instead of a simulated animation
* Fixed orders that can't be matched to a new ward being re-processed on every conversion run instead of being marked as a final "failed" state
* Fixed several WordPress.org plugin-guideline items: missing output escaping, missing input unslashing, missing sanitization callback on a registered setting, and a few code-quality warnings from the official Plugin Check tool
* readme.txt is now written in English (WordPress.org's directory-wide requirement since July 2025); the plugin's own admin interface is unaffected and still defaults to Vietnamese

= 1.1.1 =
* Fixed the "API Server" field showing empty for some customers (it displayed a placeholder instead of the actual value in use), which made "Test Connection" fail with a confusing error; it now always shows the value actually in use, defaulting to the plugin's own server
* Removed the "Enable Conversion" checkbox and its separate Save Settings step - the address conversion tool is now always available with a single "Convert Now" button
* The plugin no longer automatically contacts the API Server immediately on activation; it only connects once an administrator actively saves settings, clicks "Test Connection", or a customer actually visits checkout
* Added an "External services" section to the readme describing exactly what data is sent and when
* Added uninstall.php to clean up options, cache, and the scheduled cron event when the plugin is uninstalled
* Removed leftover console.log/console.error debug statements from the checkout script
* Updated the Vietnamese admin text per user feedback

= 1.1.0 =
* Renamed the plugin to "Vietnam Address for WooCommerce"
* Added a "Settings" link directly on the Plugins list screen
* API Server: defaults to https://api.jungdev.com, automatically warms the cache on activation or when the server is changed (runs in the background, non-blocking)
* Address conversion tool: switched entirely to local data, no more network calls during bulk conversion, even with an API Server configured
* Added a note about the VietMap data source and self-hosting instructions directly on the settings page
* Updated the Vietnamese admin text

= 1.0.0 =
* Initial release
* Vietnamese administrative address integration with bundled data, no API key required
* Support for both address structures (old and new)
* Classic Checkout and Block Checkout support
* Automatic address conversion using a bundled conversion table
* Full admin settings page
* Multilingual: English (default), Vietnamese, Français, Deutsch, 日本語
* HPOS (High-Performance Order Storage) compatible

== Upgrade Notice ==

= 1.1.7 =
Fixes lost typing and duplicate requests on Classic Checkout after picking a ward, and squeezed fields on themes with a grid checkout layout. The plugin no longer contacts any server by default (the old onestudio.vn server is gone); a saved default switches to the bundled data automatically.

= 1.1.6 =
Plugin renamed to "OneStudio Vietnam Address for WooCommerce" (slug/text domain updated to match) per WordPress.org review feedback. No functional changes; just update normally.

= 1.1.5 =
Important internal fix: the plugin's text domain and translation files are renamed to match the current plugin name (required for WordPress.org translations to work). No visible change if you're using the English or Vietnamese fallback text - just update normally.

= 1.1.4 =
Minor cleanup: fixes uninstall.php missing one setting, removes unused code. No behavior change for existing sites.

= 1.1.3 =
Adds searchable Classic Checkout dropdowns (toggleable), fixes a real Block Checkout display bug where the native Country/State/City/Postcode fields could overlap this plugin's own fields on stores not defaulting to Vietnam, and fixes an overlapping-text bug on the Block Checkout Ward field.

= 1.1.2 =
Fixes the "Convert Now" button getting stuck after conversion, makes address conversion safe for stores with very large order counts, and fixes several WordPress.org plugin-guideline items.

= 1.1.1 =
Fixes the API Server field appearing empty and causing confusion, simplifies the address conversion tool (removes the checkbox, adds a Convert Now button), and stops the plugin from automatically contacting the server on activation.

= 1.1.0 =
Renamed the plugin, added a default API Server for automatic data updates, and made the converter independent of the network during bulk conversion.

= 1.0.0 =
Initial release of the plugin.

== Support ==

Please use the plugin's support forum on WordPress.org: https://wordpress.org/support/plugin/onestudio-vietnam-address-for-woocommerce/

== Credits ==

* Developed by OneStudio (https://github.com/onestudiovn)
* Vietnamese administrative address data provided by VietMap (https://github.com/vietmap-company/vietnam_administrative_address), used under the VietMap Administrative Data License
* Built for WooCommerce
