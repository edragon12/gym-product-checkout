=== HonorBox ===
Contributors: community
Requires at least: 6.2
Requires PHP: 7.4
Stable tag: 2.3.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight self-checkout and honor-system store for gyms, studios, offices,
farm stands, salons, clubs, and pop-ups, with a Venmo handoff, manual staff
verification, discounts, transaction management, and monthly sales reporting.

== Installation ==

1. Upload and activate the plugin.
2. Open Settings > HonorBox and complete the setup fields.
3. Add [honorbox] to a WordPress page. Existing pages that use
   [gym_venmo_checkout] continue to work.
4. Enable Test Mode and test the full flow before production use.

== Important ==

This plugin does not use a Venmo merchant API and cannot independently verify
payment. Staff must verify each payment in Venmo before marking it received.
A customer returning from Venmo is not treated as proof of payment.

== Changelog ==

= 2.3.1 =
* Improved storefront contrast, type, tap targets, and heading hierarchy.

= 2.3.0 =
* Renamed the plugin to HonorBox and generalized the sample catalog and
  staff-facing copy.
* Added [honorbox] while keeping earlier shortcodes working.
