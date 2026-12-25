# Deployment and testing

## Recommended workflow

1. Back up the WordPress database and plugin directory.
2. Install or update the plugin on a staging site.
3. Enable **Settings → HonorBox → Test Mode**.
4. Test checkout on iPhone and Android browsers, including Safari, Chrome, and
   privacy-focused browsers used by customers.
5. Verify buyer name, purchased items, discount, transaction status, and
   monthly reporting in the staff Sales tab.
6. Confirm staff permissions with a Store Cashier account.
7. Enter the production Venmo username and disable Test Mode only after the
   staging checks pass.
8. Deploy the same tested build to production and clear host/CDN caches.

## Upgrade from Gym Venmo Checkout

1. Back up the site.
2. Replace the plugin files. Keep using the existing plugin folder if that is
   how the site was installed, or install the new `honorbox` folder.
3. If WordPress shows the plugin as inactive, activate **HonorBox**.
4. Confirm that `[honorbox]` or the existing `[gym_venmo_checkout]` shortcode
   still renders the store.
5. Confirm that previous sales, the Venmo username, tax rate, and discount code
   are still present.
6. Confirm **Settings → HonorBox** still opens and the cashier role is named
   **Store Cashier**.

Internal table names, option keys, and the REST namespace are unchanged, so
this upgrade does not require a data export.

## Test checklist

- Search and add multiple products
- Change quantities and remove a cart line
- Apply a valid and invalid staff discount code
- Start a test checkout and complete the return confirmation
- Confirm that returning from Venmo does not mark the sale paid
- Confirm the payment as staff
- Edit a transaction and verify recalculated totals
- Mark a paid sale refunded
- Delete a test transaction
- Confirm that test, unpaid, submitted, and refunded sales are excluded from
  the monthly collected total and best-seller rankings
- Check the layout on a phone and tablet
- Confirm that both `[honorbox]` and `[gym_venmo_checkout]` load the storefront

## Creating the upload ZIP

From the repository root:

```bash
chmod +x scripts/package.sh
./scripts/package.sh
```

Upload `dist/honorbox-2.3.0.zip` through **Plugins → Add New Plugin → Upload
Plugin**. When updating, WordPress may ask whether to replace the current
plugin with the uploaded version. A ZIP whose folder name changed can install
as a second plugin; deactivate the old copy after confirming the new one works.

## Cache troubleshooting

If an update is installed but the old interface remains visible, clear the
WordPress/hosting cache, purge any CDN cache, and reload the page in a private
browsing window.
