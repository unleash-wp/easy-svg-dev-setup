# Changelog

## Unreleased

- README: GenerateBlocks, Kadence Blocks, Bricks and Divi from Pro 1.1.0,
  with their switch, what each does and what stays without Pro.
- `snippets/free/fix-icons-switch.php`: `easy_svg_settings_forced` from Easy
  SVG 5.1.0 fixes the icon library switch.
- `docs/rollout.md`: `"icons": true` in `easy-svg-pro.json` fixes the free
  switch with Easy SVG 5.1.0 and Pro 1.1.0; the integration keys list
  `icon_field_scf`, `salient`, `uncode` and the four new builders.
- The names of the switches match the plugin: **AI agents (MCP)**, **ACF**,
  **Meta Box**, **Elementor**, **WPBakery**. Share links follow **Templates**.
- `snippets/pro/abilities.md` lists `restore-set-icons` and names no fixed
  number of abilities.
- The example output of `easy_svg_icon()` shows `fill="currentColor"`.
- The block templates start with a plugin header, so each folder works as a
  plugin.
- README: no `?>` in a `//` comment.
- `templates/javascript-block-jsx/`: the JavaScript block in JSX. It imports
  `IconControl` and `IconToolbarButton` from `@unleash-wp/easy-svg-pro`, which
  `webpack.config.js` maps to Pro's script, as WooCommerce does for
  `@woocommerce/*`. The page output is `render.php`; `easy-svg-pro.d.ts` gives
  the editor's autocomplete. The built files are committed.
- `templates/javascript-block/`: a block written in JavaScript with the Pro
  icon field in the sidebar (`IconControl`) and the toolbar
  (`IconToolbarButton`), a text field without Pro, no build step.
- The PHP-only switch is named as on the Features screen: **PHP-only blocks**.
- The README starts with a two-minute path to a first icon, then one short
  section per topic: what it does, an example, the result and a trap.
- Menu names read **Easy SVG → Settings → Features**. One **Collections**
  switch covers sets, folders and packs.
- `filter-registrable-icons.php` and `panel-extension.php` check the plugin's
  API number on `plugins_loaded`, so they also work as mu-plugins.
- The abilities list, the WP-CLI commands and the upload limits match what
  the plugins register. `addon-sanitizer.php` asks for `EASY_SVG_API` 1, the
  first released number; it already hardens icons printed inline.
- `sanitizer-allow-list.php` adds `feDropShadow`, an element the sanitizer
  does not allow on its own.
- `presets-catalog.php` is not shipped any more. The Templates catalog is not
  an extension point.
- New: adding icons over REST, `easy_svg_pro_source_file_max_bytes`, share
  links, `wp easy-svg config` and the central configuration file.

## 1.0.0

First version: snippets for Easy SVG Support and Easy SVG Pro, templates for an
icon pack plugin, a theme, ACF, Meta Box, Elementor, WPBakery and PHP-only
blocks, the pack checker and the hook checker.
