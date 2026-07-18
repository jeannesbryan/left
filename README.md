# Left

**Left** is a bold red-and-gold editorial theme for [HTMLy](https://github.com/danpros/htmly), built on [Marx](https://github.com/mblode/marx), the classless CSS reset by Matthew Blode.

It combines warm paper textures, strong typography, card-based post listings, responsive navigation, and a lightweight image lightbox while keeping HTMLy's native theme structure and features intact.

![Left theme preview](screenshot.jpg)

## Features

- Red-and-gold editorial design with a warm paper-style background.
- Responsive layout for desktop, tablet, and mobile.
- Navbar brand automatically generated from the initials of the HTMLy Blog Title.
- Native HTMLy navigation and search.
- Homepage hero using the configured blog title, tagline, and description.
- Card-based post listing with date, estimated reading time, category, excerpt, and tags.
- Clear `min read` metadata.
- Styled breadcrumbs, categories, links, and article navigation.
- Serif typography optimized for long-form reading.
- Support for HTMLy's image, YouTube, SoundCloud, quote, and link post types.
- Click-to-expand article image lightbox with keyboard and `Esc` support.
- Previous/next post navigation and related posts.
- Author/profile pages and static pages.
- Centered social links and HTMLy credit in the footer.
- Theme-colored browser UI through `theme-color` metadata.
- Custom red-and-gold scrollbar styling.
- Optional HTMLy widgets for recent posts, popular posts, archive, categories, and tag cloud.
- Local assets only; no CDN is required by the theme.

## Installation

1. Download or clone this repository.
2. Copy the `left` directory into your HTMLy `themes/` directory.
3. Open the HTMLy Admin panel.
4. Go to **Config** and select **Left** as the active theme.
5. Save the configuration.
6. Clear the HTMLy and browser cache if an older version is still being displayed.

The resulting directory should look like this:

```text
HTMLy/
└── themes/
    └── left/
        ├── css/
        │   ├── marx.min.css
        │   └── style.css
        ├── js/
        │   └── theme.js
        ├── 404.html.php
        ├── 404-search.html.php
        ├── layout.html.php
        ├── main.html.php
        ├── no-posts.html.php
        ├── post.html.php
        ├── profile.html.php
        ├── static.html.php
        ├── substatic.html.php
        ├── screenshot.jpg
        ├── theme.json
        └── THIRD-PARTY-LICENSE.md
```

## Theme settings

Left exposes several optional widgets through HTMLy's theme configuration:

- Recent Posts
- Popular Posts
- Archive
- Category List
- Tag Cloud

The Popular Posts widget requires HTMLy's views counter to be enabled.

## HTMLy compatibility

Left uses HTMLy's standard PHP theme templates and native helpers rather than replacing core functionality.

The theme keeps support for:

- Native menus and search.
- Categories and tags.
- Breadcrumbs.
- Post excerpts and reading time.
- Author profiles.
- Static pages and subpages.
- Related posts.
- Previous and next post navigation.
- Edit links for authenticated administrators.
- Comments and analytics configured through HTMLy.
- HTMLy's built-in social links.
- Optional theme widgets.

`substatic.html.php` is included as a compatible fallback for static subpages.

## Marx CSS

Left bundles **Marx 4.1.1** locally at:

```text
css/marx.min.css
```

The Marx stylesheet is kept as the upstream classless CSS foundation. Left's visual design and HTMLy-specific presentation are implemented separately in:

```text
css/style.css
```

Marx is created by Matthew Blode and distributed under the MIT License. The upstream license is included in `THIRD-PARTY-LICENSE.md`.

## JavaScript

Left uses a small local JavaScript file only for progressive UI enhancements:

- Responsive mobile navigation.
- Article image lightbox.
- Keyboard interaction for expandable images.

The main content and navigation remain server-rendered by HTMLy.

## Customization

Most of the visual design can be adjusted through CSS variables near the top of `css/style.css`, including the primary red, gold accent, paper background, text colors, borders, and content width.

After modifying CSS or metadata, clear any server-side optimization cache, HTMLy cache, and browser cache before checking the result.

## Version

Current release: **1.0.0**

## Credits

- **Left** by [Jeannes Bryan](https://github.com/jeannesbryan)
- Built for [HTMLy](https://github.com/danpros/htmly)
- Built on [Marx](https://github.com/mblode/marx) by Matthew Blode

## Repository

https://github.com/jeannesbryan/left
