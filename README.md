# Khor

A bilingual (English and Arabic) magazine for WordPress: a block theme and a companion plugin, both written from scratch. A personal project with sample stories.

**[Open the live demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ayaemx/khor-magazine/main/blueprint.json&mode=seamless)**. It starts a private copy in your browser and can take a minute.

## The brief

A practice brief, not client work: refresh the type, colour, styling and content of a magazine site without touching its structure. Both designs were made for this project. The "old" one is kept inside the theme as the "Classic" style variation, so both versions run on the same templates. The bar at the top of the demo switches between them.

## What is inside

| Folder | What it does |
| --- | --- |
| `khor/` | Block theme: `theme.json`, templates, header and footer patterns, one stylesheet for both directions |
| `khor-toolkit/` | Plugin: story language and translation links, reading time, five blocks, REST endpoint, search metadata |
| `khor-demo/` | Sample stories, illustrations and a script that builds the demo |
| `tests/` | PHP integration checks and browser checks, including axe accessibility rules |

## Decisions worth a look

- **One stylesheet, two directions.** Layout uses logical properties (`padding-inline-end`, `margin-block-start`), so there is no separate RTL file.
- **Two fonts sharing one family name.** WordPress names every face after the first font in the list. When their weight ranges differed, the browser matched only one face and English fell back to another font. Giving both the same range fixed it.
- **Reading time that counts Arabic.** `str_word_count()` skips Arabic letters, so words are matched by Unicode class, with a separate reading speed per language.
- **The finder works without JavaScript.** It is a normal GET form rendered in PHP. The script only makes it faster, and hands back to the form if a request fails.
- **Translations are linked both ways.** Choosing B for A also updates B and releases the previous link, so `hreflang` tags always match.

## Run it locally

1. Copy `khor` to `wp-content/themes` and `khor-toolkit` to `wp-content/plugins`, then activate the plugin.
2. From the WordPress folder, run `php /path/to/khor-demo/setup.php`. It sets the site title, permalinks and theme, so use a fresh site.

## Tests

```
php /path/to/tests/integration.php     # from the WordPress folder
node tests/browser.js                  # needs playwright and axe-core; set BASE to the site address
```

Requires WordPress 6.6 or later and PHP 7.4 or later. Built and tested on WordPress 6.8 with PHP 8.3.

Licence: GPL 2.0 or later. Fonts: Alexandria, Newsreader and Noto Naskh Arabic, SIL Open Font License.
