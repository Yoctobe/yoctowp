# Yoctowp

A light, elegant WordPress theme for product and company sites, by [Yoctobe](https://yoctobe.com). Built for yoctobe.com, promedhis.com and prolablis.com, and free for anyone to use.

- **Pages keep their own design.** A page that carries its own style sheet is shown edge to edge and left exactly as written. Plain text pages get a title and a reading column.
- **Articles** get a calm reading layout: breadcrumb, category, title, cover, related articles, previous and next.
- **Fast.** One inlined stylesheet (about 5 KB compressed), one inline script of under 1 KB, no jQuery, no frameworks, no requests to other sites. Public Sans is served from the theme.
- **Images.** Pictures served from the site's own uploads go out as WebP. The copies are made on the server, beside the originals, the first time a page shows them. No image plugin and no outside service.
- **Light and dark mode**, light by default, without a flash on reload.
- **Polylang.** A menu per language, a language switch in the header, theme texts in English and French.
- **SEO.** One `h1` per page, breadcrumbs, clean headings. With Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework active, the plugin owns the tags; without one the theme prints description, social tags and structured data.
- **Security.** Safe response headers, no version numbers, private user names, one message for failed logins, no code editor in the dashboard, no pingbacks.
- **Moving from a heavier theme.** Menus are brought over (also per language), "latest articles" short codes of the old theme are answered with the theme's own cards, and shop, slider and page-builder plugins stop adding their files to pages that do not use them.

Requires WordPress 6.1 and PHP 7.4 or newer. Licence: GPL-2.0-or-later. Public Sans: SIL Open Font License 1.1. Social icons: Simple Icons, CC0.

## Shop

With WooCommerce active and a `shop` part in the site's settings (`inc/presets.php`), the theme becomes a shop: header with product search, phone and basket, product lists, product pages, basket, a checkout without distractions, and account pages. WooCommerce keeps doing the selling.

- One inlined stylesheet (about 7 KB compressed) and one small script. jQuery loads only on products with a choice (colour, size), the basket and the checkout.
- Add to basket without leaving the page, "Buy now", pictures that slide with a finger, colour buttons, stars chosen without a script.
- Delivery and returns are added to the product data that Google reads.

`inc/shop.php` holds the logic, `inc/shop/` the header, the footer and the updates, `woocommerce/` the templates, `assets/shop.css` and `assets/shop.js` the look and the script. On a site without WooCommerce none of it is loaded.

### Two editions, one theme

- `main` is Yoctowp, for company sites. It holds nothing of the shop.
- `shop` is Yoctowp plus the shop. Sites on it install only what is on `shop`; sites on `main` never see it.

To bring a Yoctowp release into the shop: open [main into shop](https://github.com/yoctobe/yoctowp/compare/shop...main), create the pull request and merge it. Merge in that direction only. The shops install the result within the hour.

To release a change of the shop alone, raise `Shop build` in the header of `style.css`. Leave the `Version` line as it is: it belongs to Yoctowp.

Settings of a shop live in `inc/shop/mintgear.php`, the layout in `assets/shop.css`, and shadows, movement and the dark theme in `assets/shop-look.css`.

## Settings

Appearance > Customise > Yoctowp: accent colour, light and dark switch, contact band, plugin file diet, hardening.

What a site shows around its pages (logo, contact line, footer lists) is in `inc/presets.php`, by domain, and can be changed with the `ywp_site` filter. Footer lists can also be WordPress menus: assign them to "Footer, first list" and so on.

A page can force its layout with the custom field `ywp_layout`: `canvas` (edge to edge, no title) or `prose` (reading column).

## Releases update live sites

Sites running this theme read the version number in `style.css` on the `main` branch once an hour. When it is higher than theirs, they download `main` and install it.

To release, raise the version in **both** `style.css` (`Version:`) and `functions.php` (`YWP_VER`), test, then push `main`. Do unfinished work on another branch.

To make a site look straight away, open `/wp-json/yoctowp/v1/update` on it.

Because `main` is installed on live sites, whoever can push to it controls those sites. Keep two-step sign-in on for every account with write access, and protect the `main` branch.
