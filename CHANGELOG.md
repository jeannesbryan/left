# Changelog

## 1.1.3

- Fixed the stale Marx stylesheet cache-buster. 1.1.2 replaced the bundled Marx with 5.3.2 but left the stylesheet URL at `css/marx.min.css?v=5.3.0`, so any visitor or cache that had already stored that URL kept receiving Marx 5.3.0, and the 5.3.2 refinements listed under 1.1.2 never reached them. The release that changed the file could not invalidate the URL that served it.
- Asset cache-busting is now derived from each file instead of written by hand. `layout.html.php` builds the three asset URLs through a small helper that appends the file's own modification time, so a buster changes when the file changes and cannot name a version the file does not have. No stylesheet is purged and no version remembered at release time.
- This retires the manual step the 1.1.2 notes left behind: deployments no longer need to purge `css/marx.min.css` to pick up the Marx update. A file that has not changed keeps its URL, so existing caching behaviour is unaffected.
- The three URLs are now `css/marx.min.css`, `css/style.css` and `js/theme.js` with a `?v=` that is a file timestamp rather than a version number. Nothing else in the markup changed, and the theme's rendering is identical.
- Version bookkeeping: `theme.json` to 1.1.3 and the `css/style.css` header comment to 1.1.3. No change to Left's presentation layer or to the bundled Marx stylesheet, whose md5 remains `89a526bd6dc7e0d31f4f6f0592a2674c`.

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