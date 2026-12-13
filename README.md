# Meditaj Pharmacy

WordPress/WooCommerce storefront backup, WPCode custom snippets, and site notes for [pharmacy.meditaj.com](https://pharmacy.meditaj.com).

The store runs on Woodmart (8.3.7) with WooCommerce (11.3.2, `BDT`), WCFM Multivendor (Frontend Manager, Marketplace, and Membership), and Bangladeshi Payment Gateways (QR code checkout). Instead of a child theme or custom plugin, the custom checkout rules, product page layout, Bangla category grid, and prescription upload flow are all implemented as 14 WPCode snippets in `snippets/wpcode/`.

## Inside this repo

- `snippets/wpcode/` - all 14 live WPCode PHP/CSS/HTML snippets (bKash TrxID duplicate checks, Woodmart/WooCommerce safety guard, Taj-style product page, simplified checkout, WCFM category restrictions, Rx upload modal)
- `forms/cf7-forms.md` - Contact Form 7 forms (`Upload Prescription` and contact forms)
- `docs/platform-and-plugins.md` - WordPress, theme, and active plugin list
- `docs/content-and-catalog.md` - pages, menus, and product catalog state
- `docs/related-meditaj-portal.md` - boundary note for the main `meditaj.com` doctor portal
- `docs/known-issues.md` - demo leftovers and SEO items to clean up
- `ANALYSIS.md` and `STATUS.md` - site review and current state

## Current state

The storefront loads (`HTTP 200`, maintenance screen is turned off). Only 3 products are currently published (one of them is `Demo test product`) while 36 pharmacy items are `archived`. There are also a few Woodmart "Vegetables" demo leftovers (`home-vegetables` slug, `/ideas-for-breakfest/`, `Burgers` category, UK demo text on Store Locations) and no homepage `<h1>` or meta description yet.
