# KD4WLE Website

Source for **[kd4wle.net](https://kd4wle.net/)** — the KD4WLE / FLMesh WordPress site.

## Production stack

| Piece | Notes |
|--------|--------|
| **CMS** | [WordPress](https://wordpress.org/) |
| **Theme** | [Nirvata](https://wordpress.org/themes/nirvata/) by [wpHoot](https://wphoot.com/) (parent theme; install/updates from WordPress.org or your license flow) |
| **This repo** | **`kd4wle-flmesh`** — child theme of Nirvata for CSS and PHP hooks that should stay in version control |

Optional Nirvata companion plugins (only if you use those features): [HootKit](https://wordpress.org/plugins/hootkit/) (sliders/widgets), [Hoot Import](https://wordpress.org/plugins/hoot-import/) (demo import). See [Nirvata’s theme page](https://wphoot.com/themes/nirvata/) for details.

## What is not in git

WordPress core, `wp-content/uploads/`, the Nirvata parent theme (managed by WordPress), the database, and plugin files are **not** tracked here. Back up and deploy those on the server or with your usual migration tool.

## Deploy the child theme

1. Zip the **`kd4wle-flmesh`** folder (contents should include `style.css` and `functions.php` at the top level of the zip).
2. In WP Admin: **Appearance → Themes → Add New → Upload Theme**, upload the zip, then **Activate**.
3. Ensure **Nirvata** is installed and available as the parent (`wp-content/themes/nirvata/`). If your host uses a different parent folder name, edit `Template:` in `kd4wle-flmesh/style.css` to match.

Custom CSS belongs in **`kd4wle-flmesh/style.css`** (or additional files you enqueue from `functions.php`) so updates to Nirvata do not wipe your changes.

## Local files in this repo

- **`index.html`** — Simple local splash page describing the project; it is **not** the live site (the live site is WordPress).

## Local preview (static splash only)

```bash
python3 -m http.server 8080
```

Open `http://localhost:8080` to read the splash page. To work on WordPress itself, use a local WP install (e.g. Local, Docker) with Nirvata + this child theme copied into `wp-content/themes/`.
