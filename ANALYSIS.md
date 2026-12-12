# Comprehensive Site Analysis — Meditaj Pharmacy

**Target:** https://pharmacy.meditaj.com  
**Analyzed:** 2026-12-13

## 1. Architecture Overview
Meditaj Pharmacy is a Bangladesh-focused (`BDT`) multivendor online pharmacy built on **WordPress `7.2`** (PHP `8.3.37`), **Woodmart `8.3.7`**, **WooCommerce `11.3.2`**, and the **WCFM Multivendor** suite (`Frontend Manager`, `Multivendor Marketplace`, `Multivendor Membership`). Local payments are handled via **Bangladeshi Payment Gateways `4.1.0`** (bKash/Nagad/Rocket QR).

Rather than using a child theme or custom plugin, all bespoke business logic and UI styling have been implemented via **14 published WPCode snippets** (`wpcode` CPT, exported in `snippets/wpcode/`).

## 2. Custom Business Logic (WPCode Snippets)
- **Payment Integrity (`2023`):** `Meditaj Pharmacy - bKash TrxID checks (no duplicates)` enforces uniqueness on bKash transaction IDs at checkout.
- **Stability Guard (`2021`):** `Guard — Woodmart crash when WooCommerce is off` prevents fatal Woodmart errors if WooCommerce is temporarily disabled.
- **Streamlined Checkout (`2009`, `2010`):** Restricts checkout fields to Name, Address, Division, Phone, and Email, and hides empty WCFM map containers.
- **Vendor Governance (`1899`):** `WCFM vendors — allowed categories (admin controlled)` restricts which categories multivendor sellers can list under.
- **Bilingual Category System (`1878`, `1991`):** Bilingual English + Bangla category grid (`Shop by Category grid + Bangla name field`) and 2-column mobile category layout.
- **Prescription Upload Flow (`1902`, `1991`):** Toolbar modal + styled Contact Form 7 (`ID 2012`) for uploading medical prescriptions (`Upload Rx`).
- **Taj-Style Product Page (`1998`, `1999`, `2001`, `2011`):** Custom save badge, trust strip, quantity row, stock/delivery line, rating stars under title, and tabs.
- **NAFTU Integrations (`1817`, `1818`):** Custom snippets `NAFTU` and `NAFTU 2`.

## 3. Gaps & Technical Debt
- **Woodmart Demo Leftovers:** Homepage slug `home-vegetables`, blog slug `ideas-for-breakfest`, demo category `Burgers`, demo product `Demo test product`, and uncustomized `Store Locations` / `Promotions` pages from the Woodmart Vegetables demo.
- **SEO & Accessibility:** Missing homepage `<h1>` and meta description; no SEO plugin installed.
- **Catalog State:** 36 pharmacy products are `archived` while only 3 products (including `Demo test product`) are `publish`.

## 4. Recommended Next Steps
1. Install Rank Math / SEO plugin, add a proper `<h1>` and meta description on `/`, and rename slugs (`home-vegetables`, `ideas-for-breakfest`).
2. Delete/unpublish Woodmart demo leftovers (`Burgers` category, `Demo test product`, London `Store Locations`, `Vegetables` promotions).
3. Review and publish the 36 archived pharmacy products once pricing/stock are verified.
4. Consolidate the 14 WPCode snippets into a version-controlled mu-plugin or child theme.
