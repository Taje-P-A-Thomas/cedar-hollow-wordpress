# Cedar Hollow Residents' Association (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/cedar-hollow-wordpress/actions/workflows/ci.yml/badge.svg)

Custom WordPress code for **Cedar Hollow Residents' Association**, a residents' association site with online dues, news, events, a members' forum and a gallery. It is a concept site: the association, people and details are made up, and it runs on sample data.

**Live site:** https://cedarhollow.42web.io

Designed and Developed by Tajé Pierre André Thomas.

## Features

- Refreshed look that keeps the forest-green and Fraunces identity: a deep-green gradient hero with high-contrast cream text, Fraunces and Inter type
- One-line navigation menu, rounded phone-friendly buttons and bigger tap targets
- Polished feature cards, contrast fixes and a green-house favicon
- Search description, social preview tags and a "Concept site" note on every page
- On the live site (stock plugins, not in this repo): online dues, news and events, a members-only forum, resident login and a photo slideshow
- A dashboard widget, "at a glance": events, news posts and resident accounts, with what is waiting in amber, what is done in green and what is closed in grey

## Stack

WordPress · Neve theme 4.2.21 (installed on the host) · PHP 7.4+ · CSS · MySQL · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** four must-use plugins: `mu-plugins/cedar-hollow-at-a-glance.php` (the dashboard widget), `mu-plugins/cedar-hollow-members-pages.php` (a note that tells visitors why a residents-only page sent them home and links to log in or join, the login, sign-up and dues forms in the site's greens, and a current footer year) and, about 290 lines in all, `mu-plugins/zz-cedar-hollow-refresh.php` (the refreshed look, layered on Neve; it hooks late so its styles win and touches no theme file) and `mu-plugins/cedar-hollow-enhancements.php` (search description, social preview tags, the concept note, a tidier phone header, a My Account page that shows one form at a time, and lighter pages: plugin files such as the events calendar and forum load only on pages that use them, web fonts and the second and third slideshow photos load after the first paint, and the slideshow reads as a proper list to screen readers).
- **Stock (not in this repo):** WordPress itself, the **Neve theme, version 4.2.21** (free from wordpress.org, by ThemeIsle), and the member, forum, dues and MetaSlider plugins installed on the host. Earlier versions of this repo carried a full copy of Neve (about 99,000 lines); it was removed because none of it is Cedar Hollow's own code, and the live site is unaffected. The site's colours and menus also live in Neve's Customizer settings in the WordPress database, which is not in this repo.

## Folder layout

```
mu-plugins/
  cedar-hollow-at-a-glance.php   the dashboard widget
  zz-cedar-hollow-refresh.php     refreshed look, layered on Neve
  cedar-hollow-enhancements.php   search description, concept note, phone header, My Account tabs, lighter pages
  cedar-hollow-members-pages.php  residents-only note, green member forms, footer year
tests/                            PHP tests (php tests/run.php)
phpcs.xml.dist                    PHPCS rules
composer.json, composer.lock      PHPCS and the WordPress standard
```

## Install

1. Install **Neve 4.2.21** from Appearance > Themes > Add New (or wordpress.org) and activate it.
2. Copy the four files in `mu-plugins/` into `wp-content/mu-plugins/`. WordPress loads them automatically.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
