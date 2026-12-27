# Customization

## Store settings

After activation, open **WordPress Admin → Settings → HonorBox**.

Configure:

- Store name shown in the checkout header
- Venmo username used by the payment handoff
- Support email shown in the footer
- Sales-tax percentage
- Optional staff or member discount code (30%)
- Test Mode

No real payment can be started until a Venmo username is configured. Test Mode
can run without one.

## Products and prices

Edit `config/catalog.php`. Each entry contains the display name and price in
cents:

```php
return [
    ['Bottled Water', 150],
    ['Coffee', 300],
];
```

The plugin sorts products alphabetically. On the next plugin version change or
reactivation, the configured catalog is synchronized into WordPress. Products
removed from the file become inactive; historical sale lines remain intact.

Replace the sample items with whatever the counter actually sells, such as
drinks, snacks, apparel, class packs, farm goods, or retail products.

## Product images

1. Add licensed JPEG, PNG, or WebP files to `assets/products/`.
2. Edit `config/product-images.php` using the exact catalog name:

```php
return [
    'Bottled Water' => 'bottled-water.webp',
];
```

Missing images automatically receive a visual placeholder.

## Styling

- `assets/app.css` contains the main interface styles.
- `assets/product-images.css` contains product-card and monthly-dashboard
  refinements.
- `assets/app.js` contains the storefront and staff sales interface.

The internal `csw_` database, option, REST, and CSS prefixes are retained for
compatibility with existing installs. They do not expose customer information.
The store-name setting still uses the `csw_gym_name` option key, and the staff
discount code still uses `csw_coach_discount_code`.

## Shortcodes

Place `[honorbox]` on the checkout page. Existing pages may keep
`[gym_venmo_checkout]`.

## Staff access

Create or edit a WordPress user and assign the **Store Cashier** role. That
user can see the Sales tab and manage transactions but does not need the full
Administrator role.
