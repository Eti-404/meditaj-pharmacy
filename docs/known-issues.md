# Known Issues & Cleanup Backlog — Meditaj Pharmacy

1. **Missing Homepage `<h1>` & SEO Meta Description**
   - Homepage (`https://pharmacy.meditaj.com/`) has `H1: []` and no `<meta name="description">`.
   - No SEO plugin (Rank Math / Yoast) is currently installed.

2. **Leftover Woodmart "Vegetables" Demo Content & Slugs**
   - Homepage title is `Home Vegetables` (`slug: home-vegetables`).
   - Blog page slug is `/ideas-for-breakfest/` (with typo from Woodmart demo).
   - Storefront still exposes leftover demo category **`Burgers`** (`/product-category/burgers/`) and **`Demo test product`** (`ID 1900`).
   - `Store Locations` (`ID 27`) and `Promotions` (`ID 21`) still display UK/London grocery demo copy (`31 - 39 Mitcham Rd, London SW17 9PA`, `"Get Discounts on Frash Vegetables & Fruits"`).
   - `About Us` contains typo `"Welcome to Meditaj Phermacy"`.

3. **Catalog & Product Readiness**
   - Only 3 products are `publish` (one is `Demo test product`), while 36 pharmacy products sit in `archived` status.

4. **Security & Admin Tooling Hygiene**
   - `WP File Manager` (`8.0.7`) and `Temporary Login Without Password` (`1.9.12`) are active in production.
   - 5 draft WPCode snippets remain in DB (`upload-prescription. for mobile` duplicated twice, `Shop by Category — compact cards`, etc.).
   - `Privacy Policy` (`ID 3`) and `Refund and Returns Policy` (`ID 16`) are still in `draft`.
