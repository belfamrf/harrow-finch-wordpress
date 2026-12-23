# Harrow & Finch

Concept WordPress site for a fictional home cleaning company. The company, prices and schedule are made up.
Built with AI-assisted development.

**[Open the live demo](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/belfamrf/harrow-finch-wordpress/main/blueprint-web.json)**. It starts a private copy of WordPress in your browser, so the first load takes about 30 seconds. You are signed in as admin, so you can try the editor; nothing you change is shared.

- `wp-content/themes/harrow-finch`: block theme. Colors, fonts and page sections are editable in the WordPress editor.
- `wp-content/plugins/harrow-finch-core`: Services post type with a price field, live price estimator, request form, and private Quote requests in the dashboard.
- `blueprint.json` and `blueprint-web.json`: set up the demo content, locally and in the browser.

## Run locally

```
npm install --ignore-scripts
npx wp-playground-cli server --blueprint blueprint.json --mount-dir ./wp-content/themes/harrow-finch /wordpress/wp-content/themes/harrow-finch --mount-dir ./wp-content/plugins/harrow-finch-core /wordpress/wp-content/plugins/harrow-finch-core
```

Fonts: Gabarito and Instrument Sans, SIL Open Font License. Photo sources: `assets/photos/CREDITS.md` in the theme.
Palette: teal and mint with amber for buttons, based on ui-ux-pro-max color data.
