# Bakehour

[![CI](https://github.com/faisalahammad/bakehour/actions/workflows/ci.yml/badge.svg)](https://github.com/faisalahammad/bakehour/actions/workflows/ci.yml)
[![Security](https://github.com/faisalahammad/bakehour/actions/workflows/security.yml/badge.svg)](https://github.com/faisalahammad/bakehour/actions/workflows/security.yml)

A WordPress block theme for neighborhood bakeries. The homepage moves from night to daylight, one color band for each bake. The menu runs on a timeline that shows what is still warm. It looks finished without a single photo.

![Bakehour homepage with color bands that go from dark green to pale yellow](.github/images/home.png)

## Pages

| Menu | Single bake |
|---|---|
| ![Menu page with a timeline and colored bars](.github/images/menu.png) | ![Page for one bake with its times and prices](.github/images/bake.png) |
| **Visit** | **About** |
| ![Visit page with opening and holiday hours](.github/images/visit.png) | ![About page with the story and the morning timetable](.github/images/about.png) |
| **Blog** | **Single post** |
| ![Blog page with posts on bands from dark to light](.github/images/blog.png) | ![Blog post with a quote on a colored band](.github/images/post.png) |
| **Archive** | **Search** |
| ![Category page with a ruled list of posts](.github/images/archive.png) | ![Search results with a search form](.github/images/search.png) |
| **Not found** |   |
| ![Not found page with a search form and recent posts](.github/images/not-found.png) |   |

## On a phone

| Home | Menu | Bake | Blog |
|---|---|---|---|
| ![Homepage on a phone](.github/images/phone-home.png) | ![Menu on a phone](.github/images/phone-menu.png) | ![Bake on a phone](.github/images/phone-bake.png) | ![Blog on a phone](.github/images/phone-blog.png) |

## Style variations

| Blue Hour | Plum Jam | Night Shift |
|---|---|---|
| ![Blue Hour style from navy to peach](.github/images/style-blue-hour.png) | ![Plum Jam style from plum to apricot](.github/images/style-plum-jam.png) | ![Night Shift style from light to dark](.github/images/style-night-shift.png) |

## Install

You need WordPress 6.9 and PHP 7.4 or newer.

1. Download `bakehour.zip` from the [latest release](https://github.com/faisalahammad/bakehour/releases/latest).
2. In WordPress, go to Appearance, Themes, Add New, Upload Theme.
3. Create pages from the Menu, Visit and About page patterns. Use the "Night page" template for Menu and About, and the "Sunrise page" template for Visit.
4. Create a category with the slug `bakes` and add your bakes to it as posts.

## Contribute

```sh
npm install
npm start       # local WordPress with sample content
npm test        # all checks
npm run build   # dist/bakehour.zip
```

You only need Node 22 or newer. Read [CONTRIBUTING.md](CONTRIBUTING.md) first. AI assistants can use [AGENTS.md](AGENTS.md).

## License

GPLv2 or later. The bundled font uses the SIL Open Font License 1.1. See `readme.txt` for details.
