# Cedar Hollow

![CI](https://github.com/Taje-P-A-Thomas/cedar-hollow-wordpress/actions/workflows/ci.yml/badge.svg)

WordPress theme files and design code for the Cedar Hollow site.

## Contents

- `neve/` - the Neve theme, version 4.2.21 (the base theme)
- `mu-plugins/zz-cedar-hollow-refresh.php` - the site's refreshed look, layered on Neve: deep-green gradient hero with high-contrast cream text, Fraunces + Inter type, a one-line navigation menu, rounded phone-friendly buttons, polished feature cards, contrast fixes and a green-house favicon

## Install

Copy `neve` into `wp-content/themes/` and activate **Neve** under Appearance > Themes, then copy `mu-plugins/zz-cedar-hollow-refresh.php` into `wp-content/mu-plugins/`. WordPress loads the mu-plugin automatically; it hooks late so its styles win, and touches no theme file.

## Note

The base Neve theme carries no Cedar Hollow files; the site's design now lives in the mu-plugin above (plus any customizer settings in the WordPress database, which is not in this repo).

## Site enhancements (mu-plugin)

`mu-plugins/cedar-hollow-enhancements.php` adds a search description and social preview tags, and a short "Concept site" note in the footer saying the site is a portfolio piece with sample names and prices. Copy it into `wp-content/mu-plugins/`.
