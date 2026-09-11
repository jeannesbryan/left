# Changelog

## 1.1.2

- Updated the bundled Marx stylesheet from 5.3.0 to 5.3.2 (upstream `marx-css`, MIT).
- No change to Left's own presentation layer. Marx 5.3.2 keeps the same `--marx-*` token API as 5.3.0: the token set is unchanged and every token `css/style.css` consumes is still present, so Left's red-and-gold palette and overrides apply exactly as before.
- Inherited upstream refinements: explicit button `appearance`/block sizing and padding, checkbox and radio sizing with corrected vertical alignment, `label` vertical alignment plus a flex layout for labels wrapping an input, a bottom margin on `pre`, and wider adjacent-heading margin handling.
- Version bookkeeping: `theme.json` to 1.1.2, the `css/style.css` header comment corrected from a stale 1.1.0 to 1.1.2, and the Marx version reference in the README updated to 5.3.2.
- Note: `layout.html.php` is intentionally not modified in this release, so the stylesheet cache-buster stays `css/marx.min.css?v=5.3.0`. Deployments that serve assets with long-lived caching may need to purge the stylesheet to pick up 5.3.2.

## 1.1.1

- Rebuilt the article breadcrumb markup for more predictable wrapping and spacing.
- Grouped breadcrumb separators with their following items to prevent awkward visual breaks.
- Improved long article-title wrapping on narrow screens while preserving Left's red link styling.

## 1.1.0

- Updated the bundled Marx stylesheet from 4.1.1 to 5.3.0.
- Migrated Left's compatibility variables to Marx 5's `--marx-*` design-token API.
- Forced the light color scheme to preserve Left's existing red-and-gold visual identity after Marx 5 introduced automatic light/dark behavior.
- Kept Left's HTMLy templates, responsive navigation, article lightbox, metadata, widgets, and theme-specific presentation compatible with the new zero-specificity Marx cascade layers.
- Updated asset cache-busting versions for the Marx stylesheet and Left theme assets.

## 1.0.0

- Initial release of Left for HTMLy.