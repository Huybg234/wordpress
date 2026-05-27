# Copilot Instructions — hieuhouse WordPress Site

## Architecture Overview

This is a **WordPress** site (`wp-content/` is the customization layer; core files are standard WP).

- **Active theme**: `hello-child` — a child theme of [Hello Elementor](https://wordpress.org/themes/hello-elementor/). Custom styles go in `wp-content/themes/hello-child/style.css`; custom PHP hooks go in `wp-content/themes/hello-child/functions.php`.
- **Page builder**: [Elementor Pro](https://elementor.com/) — most frontend layout is managed through Elementor's visual editor and stored in the database, not in PHP templates.
- **Dynamic content**: [JetEngine](https://crocoblock.com/plugins/jetengine/) — used for custom post types, meta fields, dynamic tags, and listing grids.
- **Caching**: [LiteSpeed Cache](https://wordpress.org/plugins/litespeed-cache/) — purge cache after template/CSS changes.
- **SEO**: Rank Math — canonical URLs, schema, and sitemap managed here.

## Database

- **Table prefix**: `wpxp_`
- **DB name**: `mxtkeqwp_wp571`
- Custom JetEngine post types and meta data are stored in standard WP tables under this prefix.

## Key Conventions

### Theme customization
- All custom PHP logic lives in `hello-child/functions.php`. Do **not** modify `hello-elementor/` directly.
- Custom styles override the parent theme via `hello-child/style.css`, loaded with `hello_elementor_child_enqueue_scripts()` at priority 20.
- The custom `header.php` in `hello-child/` overrides the parent and injects the **Google Analytics** tag (`G-SPDFXYMNF0`) before `wp_head()`. If adding other `<head>` scripts, place them here.

### Elementor
- Page layouts are not in PHP files — edit them through **Elementor Editor** in the WP admin or via Elementor's JSON export/import.
- Use `elementor_theme_do_location()` hooks to inject Elementor templates into theme locations (header/footer/etc.).
- Pro widgets and dynamic tags from JetEngine are available site-wide.

### Plugin development / customization
- Avoid modifying plugin files in `wp-content/plugins/` directly — use hooks in `functions.php` or create a custom plugin under `wp-content/plugins/`.
- WordPress hooks pattern: `add_action()` / `add_filter()` in `functions.php`.

### WordPress debugging
To enable debug mode, set in `wp-config.php`:
```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
```
Debug log writes to `wp-content/debug.log`.

## Active Plugins Summary

| Plugin | Purpose |
|---|---|
| Elementor + Elementor Pro | Visual page builder |
| JetEngine | Custom post types, meta fields, listing grids |
| LiteSpeed Cache | Full-page caching & performance |
| Rank Math SEO | SEO, schema, sitemap |
| BetterLinks + BetterLinks Pro | Link management / redirects |
| Easy WP SMTP | Transactional email routing |
