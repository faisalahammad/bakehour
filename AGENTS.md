# Bakehour

A WordPress block theme for bakeries and other small food places, made for the WordPress.org theme directory. Passing the directory review matters more than any feature.

## Commands

```sh
npm install      # once
npm start        # local WordPress at http://127.0.0.1:9400, logged in, with sample content
npm test         # builds the theme, then runs all browser tests against the built copy
npm run build    # writes dist/bakehour.zip
composer install # once, needs PHP
composer lint    # WordPress coding standards
composer fix     # fixes what it can
```

- Run `npx playwright install chromium` once before the first `npm test`.
- Run one test with `npm test -- -g "mobile menu"`.
- Test the oldest supported version with `WP_VERSION=6.9 PHP_VERSION=7.4 npm test`.
- Run `npm test` and `composer lint` before you call a change finished.

## Where things are

| Path | What it holds |
|---|---|
| `theme.json` | Colors, font, sizes, spacing and block defaults. Start here for any design change. |
| `styles/*.json` | Blue Hour, Plum Jam and Night Shift color variations. |
| `templates/`, `parts/` | Page structure only. They pull in patterns and hold no visible text. |
| `patterns/*.php` | All visible text and most of the markup. |
| `style.css` | Theme headers, plus CSS that `theme.json` cannot express. The editor loads it too. |
| `inc/bakes.php` | Gives bakes their own template and keeps them out of the blog. |
| `inc/block-styles.php` | Registers the block styles. |
| `inc/template-tags.php` | A helper that finds page links for the patterns. |
| `tests/seed.php` | Sample content for `npm start` and the tests. |

## How it works

- The page follows a baking day. Colors `band-1` to `band-8` go from night to afternoon.
- `band-1` to `band-4` always carry `early-text`. `band-5` to `band-8` always carry `late-text`. Every style variation keeps those pairs readable, and `tests/contrast.spec.js` checks them.
- A bake is a normal post in the category with the slug `bakes`. There is no custom post type.
- The timeline is made of groups with a "Warm for" block style. CSS draws the rail and the bars. Times and prices are plain text.
- Color names in visible text break in other style variations. Write "Still warm", not "Yellow".
- There is no build step for the theme itself. The files in this repository are the files that ship.

## Rules

WordPress.org reviewers reject themes for these:

- Core blocks only. No custom blocks, shortcodes, post types, contact forms or analytics.
- Load nothing from other servers. Fonts are bundled with their licenses.
- Everything must be compatible with the GPL. List new fonts and images in `readme.txt` under Resources.
- One credit link in the footer, and no upsells or admin notices.
- Escape output and make visible text translatable with the `bakehour` text domain.
- Prefix functions, block styles and patterns with `bakehour`.
- npm and Composer packages are for development only. Never load one from the theme.

Also:

- Support WordPress 6.9 and PHP 7.4.
- Use color, size and spacing presets instead of fixed values.
- Check changes at 390px and 1440px wide.

## Easy to get wrong

- Block markup has to match what the editor would save, or the editor shows "Block contains unexpected or invalid content". Build markup in the editor and copy it, then run the tests.
- Preset classes such as `has-large-font-size` use `!important`. Your CSS cannot override them, so remove the preset from the block instead.
- Changes saved in the Site Editor go to the database, not to these files. Copy the markup back into the theme.
- A new file or folder at the top level does not ship until it is listed in `bin/build.js`. If it must not ship, add it to `.gitattributes`.
- The version appears in `style.css` and `readme.txt`, and needs a changelog entry. `npm run build` stops if they disagree.
- This repository uses SHA-256 commit IDs, so workflows need `actions/checkout` 6.0.3 or newer.

## Commits

One change per commit, with a short message that starts with a verb, such as "Add bake template". Do not credit AI tools in commit messages.
