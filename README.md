# reizoko multilingual starter

A free, developer-managed multilingual setup for ExpressionEngine using language subfolders and suffixed fields. No add-ons required.

## How it works

Each language gets its own front controller (`index.php`) that sets four global variables before EE boots:

```php
$assign_to_config['global_vars']['lang_title']    = 'Svenska';
$assign_to_config['global_vars']['lang_code']     = 'sv';
$assign_to_config['global_vars']['lang_suffix']   = '_sv';
$assign_to_config['global_vars']['lang_url_path'] = 'sv/';
```

The default language is served from the webroot (no suffix, no path prefix). Secondary languages live in subfolders.

In templates, you use `{field_name{lang_suffix}}` instead of `{field_name}`. EE replaces `{lang_suffix}` as an early global variable **before** field parsing, so the template engine sees a normal field tag:

- English visitor: `{title{lang_suffix}}` → `{title}` → "Our Products"
- Swedish visitor: `{title{lang_suffix}}` → `{title_sv}` → "Våra Produkter"

This works because `$assign_to_config['global_vars']` values are injected at bootstrap and substituted on the raw template before any other parsing happens.

## What's included

```
webroot/
  index.php              ← Default language (EN) — standard EE front controller + lang vars
  sv/
    index.php            ← Secondary language (SV) — same controller, different lang vars

templates/
  _partials/
    language_switcher.html  ← Switch between languages, preserves current page
    hreflang.html           ← <link rel="alternate"> tags for search engines
  examples/
    suffix_field_output.html   ← The core {title{lang_suffix}} pattern
    conditional_output.html    ← Grid and Fluid field examples
```

## Setup

### 1. Create your fields

For each translatable field, create a suffixed copy per secondary language. Non-translatable fields (images, dates, toggles) stay as-is.

| Field (default) | Swedish copy |
|-----------------|-------------|
| `title`         | `title_sv`  |
| `body`          | `body_sv`   |
| `short_desc`    | `short_desc_sv` |

For Grid and Fluid fields, duplicate the **entire field** (not individual columns/blocks). Column and block names stay the same across languages.

### 2. Set up front controllers

Copy `webroot/index.php` to your site's webroot, replacing the stock EE `index.php`. The only addition is the `lang_*` global variables block near the top.

Copy `webroot/sv/` into your webroot. Adjust `$system_path` if your `system/` folder is in a non-standard location (see comments in the file).

### 3. Add templates

Copy the partials from `templates/_partials/` into your EE template group for partials/globals.

- Add `{embed="_partials/hreflang"}` inside your `<head>` tag.
- Add the language switcher embed wherever you want it (header, footer, or both).
- Use `{field_name{lang_suffix}}` for all translatable field output.

See `templates/examples/` for usage patterns.

### 4. Configure your server

Each language subfolder needs to route requests through its own `index.php`. Example for Apache (`.htaccess` in the `sv/` directory):

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [L]
```

Your webroot should already have the standard EE `.htaccess`.

## Adding a language

Three steps:

1. **Create the subfolder and controller.** Copy `webroot/sv/` to e.g. `webroot/de/` and update the four `lang_*` variables:

   ```php
   $assign_to_config['global_vars']['lang_title']    = 'Deutsch';
   $assign_to_config['global_vars']['lang_code']     = 'de';
   $assign_to_config['global_vars']['lang_suffix']   = '_de';
   $assign_to_config['global_vars']['lang_url_path'] = 'de/';
   ```

2. **Create suffixed fields.** For each translatable field, create a `_de` copy (e.g. `title_de`, `body_de`).

3. **Update templates.** Add the new language to `language_switcher.html` and `hreflang.html`.

## When NOT to use this

This kit is for **developer-managed** sites where the developer controls content structure and the number of languages is small (2–5).

Use [Publisher](https://boldminded.com/add-ons/publisher) instead if you need:

- **Editor-managed translations** — content editors translating in the control panel without developer involvement
- **Translated URLs** — per-language URL slugs (e.g. `/products/` vs `/produkte/`)
- **Per-language drafts** — draft/live status independent per language
- **Translation workflow** — approval flows, translation status tracking
- **Many languages** — the suffix approach means duplicating every translatable field per language, which gets unwieldy past ~5 languages

This starter and Publisher solve different problems. If your site has a handful of languages and a developer handles content structure, the suffix pattern is simple and dependency-free. If editors manage translations or you need per-language publishing control, Publisher is worth the investment.

## Compatibility

Built for ExpressionEngine 7.x. The kit is just PHP front controllers and template patterns — no version-specific APIs — so it should work with any EE version that supports `$assign_to_config['global_vars']`.

## License

MIT — see [LICENSE](LICENSE).
