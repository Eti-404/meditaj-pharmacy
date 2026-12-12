# Meditaj Pharmacy

WordPress, WooCommerce, and WCFM Multivendor Pharmacy project repository, live WPCode custom codebase, and site audit for **https://pharmacy.meditaj.com**.

## Current Status (2026-12-13)
- **Live URL:** https://pharmacy.meditaj.com (`HTTP 200`, ~377 KB homepage HTML)
- **CMS / Runtime:** WordPress `7.2`, PHP `8.3.37` (Hostinger)
- **Active Theme:** Woodmart `8.3.7` + Woodmart Core `1.1.5` (with Elementor `4.4.3`)
- **Commerce & Marketplace:** WooCommerce `11.3.2` (`BDT`), WCFM Frontend Manager `6.8.2`, WCFM Multivendor Marketplace `3.8.4`, WCFM Membership `2.12.1`, Bangladeshi Payment Gateways `4.1.0`
- **Custom Code:** 14 published WPCode snippets (bKash TrxID duplicate checks, Woodmart/WooCommerce crash guard, Taj-style product page, simplified checkout, WCFM vendor category lock, Bangla category names, Upload Prescription CF7 modal)
- **Management:** WPVibe plugin `1.25.2` connected (verified read access)

## Repository Contents
- `ANALYSIS.md` — Architecture, storefront, multivendor, checkout, and UX audit
- `STATUS.md` — Current production snapshot (2026-12-13)
- `docs/platform-and-plugins.md` — WordPress environment, theme, and 25 installed plugins
- `docs/content-and-catalog.md` — Pages, menus, products, and taxonomy findings
- `docs/companion-meditaj-plugin.md` — Relationship to `kamrulhasan2/Meditaj` (`EG Care` doctor calling/appointment plugin)
- `docs/known-issues.md` — Missing H1/SEO meta, leftover Woodmart Vegetables demo slugs/categories
- `snippets/wpcode/` — All 14 live published WPCode customizations (PHP/CSS/HTML)
- `forms/cf7-forms.md` — Contact Form 7 definitions exported from the live database
