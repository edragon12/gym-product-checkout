# HonorBox

HonorBox is a lightweight WordPress self-checkout and honor-system store for
gyms, studios, offices, farm stands, salons, clubs, and pop-ups. Customers pick
items, pay through a Venmo handoff, and staff confirm the payment on a simple
sales screen.

This repository is a reusable, sanitized edition of a checkout originally built
for a working gym. It contains no live Venmo username, discount code, customer
data, or third-party product photography.

## Features

- Fast product search, cart quantities, and a floating mobile pay button
- Venmo payment handoff with item names in the payment note
- Required buyer name with optional on-device remembering
- Unpaid, customer-submitted, confirmed, and refunded transaction states
- Staff-only sales access using the **Store Cashier** WordPress role
- Edit, delete, refund, and manually confirm payment controls
- Optional 30% staff or member discount code
- Test mode that never opens Venmo or transfers money
- Monthly collected total, confirmed-sale count, and top five best sellers
- Optional locally packaged product images
- No inventory enforcement; every configured product remains active

## Important payment limitation

This plugin uses a Venmo web handoff, not a Venmo merchant API. A customer's
return to the site does not prove that money moved. Staff must verify the
payment in Venmo before clicking **Payment received**. Refunds must also be sent
separately in Venmo; the plugin only records the refunded status.

The plugin never stores a Venmo password, access token, or other payment
credential.

## Requirements

- WordPress 6.2 or newer
- PHP 7.4 or newer
- HTTPS on the production site
- A Venmo account permitted for the intended business use

## Install from source

1. Clone this repository into `wp-content/plugins/honorbox`.
2. Activate **HonorBox** in WordPress.
3. Open **Settings → HonorBox** and enter the store name, Venmo username,
   support email, tax rate, and optional staff discount code.
4. Create a WordPress page and add `[honorbox]`.
5. Edit `config/catalog.php` for the store's products and prices.
6. Test the complete phone flow in staging before disabling Test Mode.

For a WordPress upload ZIP, run `./scripts/package.sh`, then upload the file
created in `dist/`.

## Shortcodes

- `[honorbox]` is the current shortcode.
- `[gym_venmo_checkout]` remains available so existing pages keep working.
- `[crossfit_second_wave_store]` also remains as a legacy alias.

## Upgrade notes

Version 2.3.0 renames the public plugin from Gym Venmo Checkout / Gym Product
Checkout to **HonorBox**. Existing sales, products, and settings stay in place.

Kept for compatibility:

- Database tables `csw_products`, `csw_sales`, and `csw_sale_items`
- Option keys such as `csw_gym_name` and `csw_coach_discount_code`
- REST namespace `csw-store/v1`
- Capability `csw_manage_store` and role slug `csw_cashier`
- CSS, JavaScript, and browser-storage prefixes that begin with `csw`
- Previous shortcodes listed above
- Compatibility loader `gym-venmo-checkout.php` for installs that still
  activate the previous plugin file. That loader has no plugin header, so
  WordPress lists only **HonorBox**.

Changed:

- Plugin display name, settings labels, and storefront copy
- Main plugin file is now `honorbox.php`
- Staff role display name is **Store Cashier**
- Default store name for new installs is **Your Store**
- Sample catalog uses general small-shop products

If WordPress deactivates the plugin after a file update, activate **HonorBox**
again. Sales history is stored in the existing custom tables and is not removed
by that reactivation.

## Documentation

- [Customization](docs/CUSTOMIZATION.md)
- [Deployment and testing](docs/DEPLOYMENT.md)
- [Security and operational notes](SECURITY.md)
- [Changelog](CHANGELOG.md)

## Privacy and assets

Buyer names and sales records are stored in the WordPress database. The
optional “remember my name” setting stores the buyer name only in that phone's
browser local storage. Review your own privacy, tax, record-retention, Venmo,
and consumer-disclosure obligations before production use.

Brand names and product images remain the property of their respective owners.
Add only assets you are authorized to use and redistribute.

## License

GNU General Public License v2.0 or later. See [LICENSE](LICENSE).
