# Site Analysis - Meditaj Pharmacy

Checked `https://pharmacy.meditaj.com` on Dec 13, 2026.

## How it's built

The store uses WordPress 7.2 (PHP 8.3.37 on Hostinger), Woodmart 8.3.7, Elementor 4.4.3, WooCommerce 11.3.2 (`BDT`), WCFM Multivendor, and Bangladeshi Payment Gateways 4.1.0.

All custom behavior lives in 14 published WPCode snippets (`snippets/wpcode/`):
- **bKash TrxID validation (`2023`):** blocks duplicate bKash transaction IDs during checkout.
- **Woodmart crash guard (`2021`):** stops Woodmart from throwing fatal errors if WooCommerce is deactivated.
- **Checkout cleanup (`2009`, `2010`):** trims checkout down to Name, Address, Division, Phone, and Email, and hides the empty WCFM map block.
- **Vendor category control (`1899`):** restricts which product categories WCFM vendors can pick.
- **Category grid and Bangla names (`1878`, `1991`):** adds Bangla category names and a 2-column mobile layout.
- **Prescription upload (`1902`, `1991`):** adds an Upload Rx toolbar modal wired to Contact Form 7 (`ID 2012`).
- **Product page layout (`1998`, `1999`, `2001`, `2011`):** adds the save badge, trust strip, quantity row, stock/delivery line, rating stars under the title, and custom tabs.
- **NAFTU (`1817`, `1818`):** two site-specific custom snippets.

## Issues to clean up

1. **Woodmart demo leftovers:** The front page is still slugged `home-vegetables`, the blog page is `/ideas-for-breakfest/`, the `Burgers` category and `Demo test product` (`1900`) are still live, `Store Locations` still has a London address, `Promotions` still mentions vegetables, and `About Us` has the typo "Meditaj Phermacy".
2. **SEO gaps:** Homepage has no `<h1>` and no `<meta name="description">`, and no SEO plugin is installed.
3. **Product catalog:** 36 real pharmacy products are sitting in `archived` status while only 3 products are published.
4. **Admin cleanup:** `WP File Manager` and `Temporary Login Without Password` are active, `Privacy Policy` and `Refund and Returns Policy` are still drafts, and 5 draft WPCode snippets are unused.
