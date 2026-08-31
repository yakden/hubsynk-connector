=== HubSynk Connector ===
Contributors: hubsynk
Tags: woocommerce, integration, orders, analytics
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Companion plugin for the HubSynk integration platform: applies historical order dates and refreshes WooCommerce analytics instantly.

== Description ==
HubSynk Connector is a small companion plugin for the HubSynk integration platform (hubsynk.ru), which synchronizes WooCommerce stores with accounting systems.

The plugin does three things and nothing else:

* Applies the original (historical) creation date to orders created by the platform via the WooCommerce REST API. The date is passed in the `_hubsynk_date_created` order meta field and is strictly validated (ISO 8601, sane year range).
* Immediately rebuilds the WooCommerce analytics rows for such orders, so reports are accurate right away.
* Exposes a tiny status endpoint at `/wp-json/hubsynk/v1/status` that returns version numbers only (plugin, WooCommerce, WordPress), so the platform can warn the store owner when the plugin is missing or outdated.

The plugin sends no data anywhere. It only reacts to REST requests that were already authenticated with WooCommerce API keys with write permission.

== Frequently Asked Questions ==
= Does this plugin send any data to external servers? =
No. It only processes orders created on your own store and exposes version numbers locally.

= Do I need the HubSynk platform for this plugin to be useful? =
Yes, it is a companion plugin: without the platform it simply does nothing.

== Changelog ==
= 1.1.0 =
* Strict date validation, version status endpoint at /wp-json/hubsynk/v1/status.
= 1.0.0 =
* Initial release: historical order dates and instant analytics refresh.

== Updates ==
This self-hosted build receives updates directly from hubsynk.ru via the standard
WordPress update mechanism (Update URI header). Package integrity is verified by
the SHA-256 checksum published in the update manifest.
