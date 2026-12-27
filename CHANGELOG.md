# Changelog

## 2.3.1

- Improved storefront and cashier readability after an Impeccable detect pass:
  higher contrast, Atkinson Hyperlegible type, larger tap targets, and clearer
  headings.
- Removed decorative heading labels, product index numbers, and nested product
  image cards that made the counter harder to scan.
- Kept `[honorbox]`, `[gym_venmo_checkout]`, internal `csw_` storage, and the
  Venmo verification flow unchanged.

## 2.3.0

- Renamed the public plugin to **HonorBox**, a lightweight self-checkout and
  honor-system store for gyms, studios, offices, farm stands, salons, clubs,
  and pop-ups.
- Added the `[honorbox]` shortcode. `[gym_venmo_checkout]` and
  `[crossfit_second_wave_store]` remain as backward-compatible aliases.
- Updated display copy, settings labels, sample catalog, and staff role name
  from gym-only wording to general store wording.
- Kept internal `csw_` prefixes, REST namespace `csw-store/v1`, option keys,
  table names, and the cashier capability so existing installs keep their data.
- Added `honorbox.php` as the main plugin file and kept
  `gym-venmo-checkout.php` as a compatibility loader for older activations.
- Removed a leftover catalog rename for a branded gym product.
- Let the storefront use the full page width so product names stay readable
  inside constrained WordPress content layouts.

## 2.2.0

- Added current-month collected total and confirmed-sale count.
- Added top-five best sellers by quantity.
- Excluded test, unpaid, submitted, and refunded transactions from analytics.
- Added optional local product-image support.
- Added a sanitized public template with configurable store name, Venmo account,
  catalog, product images, and discount code.

## Earlier functionality

- Mobile checkout, product search, Venmo handoff, and floating pay button.
- Buyer-name capture and optional 30% staff discount.
- Staff transaction verification, editing, deletion, and refund tracking.
- Test mode, staff role, and payment-return confirmation flow.
