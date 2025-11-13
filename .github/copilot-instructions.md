<!-- Copilot instructions for the birddogmirror (Bird Dog) theme workspace -->
# Quick orientation for AI contributors

This repository is a WordPress child-theme / pattern library used by Bird Dog projects. The doc below captures the essential structure, conventions, and commands an automated coding agent needs to make safe, useful edits.

1) Big picture
- This is a PHP/WordPress theme (child) that layers site-specific templates and assets on top of a parent theme (GeneratePress). See `functions.php` for enqueues and theme setup.
- Major surface areas:
  - PHP templates & routing: `page-templates/`, `partials/`, `single.php`, `page-*.php`
  - Reusable components: `components/` (shortcodes, schema, head-snippets)
  - Static assets: `assets/` (css, js, img, optimized)
  - Style tokens + theme system: `assets/css/tokens.css`, `assets/css/tokens-3.css`, and `THEMING.md` which documents the theme token system

2) Important implementation patterns (do not change lightly)
- CSS token system: Colors, spacing, and semantic tokens are implemented as CSS custom properties and referenced throughout the theme. See `assets/css/tokens*.css` and `THEMING.md` for expected variables and data-theme attributes on `<html>`.
- Tailwind is integrated by mapping Tailwind colors to CSS tokens in `tailwind.config.js`. If you add/alter Tailwind classes, update `tailwind.config.js`'s `content` and `safelist` as needed.
- Performance pattern: several large stylesheets are enqueued with media="print" then immediately switched to all via inline script (see `functions.php`) — this is an intentional strategy for non-blocking CSS. Preserve that pattern unless performance tests justify changing it.
- Template-specific CSS/JS: `functions.php` conditionally enqueues template styles (e.g., `homepage-v2`, `services`, `blog`) based on `is_page_template()` and other WP conditionals. When adding templates, wire them here.
- Cache-busting: asset versions use `filemtime()` across enqueues. When adding new assets, follow that pattern.

3) Typical edit contract (inputs/outputs)
- Inputs: edit PHP template or component, update CSS/JS in `assets/`, or update theme tokens in `assets/css/tokens*.css`.
- Outputs: keep `functions.php` enqueues consistent, preserve token variable names, and maintain Tailwind mappings in `tailwind.config.js`.

4) Dev / QA commands (discoverable in `package.json`)
- Install Playwright browsers: `npm run qa:init`
- UI tests: `npm run test:ui` (uses Playwright)
- Accessibility (axe): `npm run test:a11y` (node script at `scripts/test-a11y.mjs`)
- Lighthouse via LHCI: `npm run test:lighthouse`
- Linters: `npm run lint:js` (eslint), `npm run lint:css` (stylelint), or `npm run lint` to run both

5) Common places to check for changes and examples
- Header/menu behavior and walker example: `functions.php` (class `BirdDog_Header_Walker`) and `components/mobile-callbar.php`
- Shortcodes and small widgets: in `functions.php` (e.g. `[bd_trust]`, `[bd_callbar]`, `[bd_fab]`)
- Analytics/snippets: `components/head-snippets.php` (included via `wp_head` when GA4 or pixel constants exist)
- Homepage v2: `page-templates/page-home-v2.php` and `assets/css/homepage-v2.css` (deferred load pattern)

6) Safety checks for automated edits
- Preserve CSS token names and `data-theme` attribute usage. Replacing tokens with hard-coded colors breaks theme-switching across the repo.
- When altering enqueues in `functions.php`, keep existing priority ordering (many hooks rely on specific priorities: 90, 98, 99, 100, 1000). Document reason for any priority changes.
- If adding JS/CSS, use `filemtime()` for version and follow existing dependency arrays to avoid loading order regressions.

7) When you need to run or modify a build step
- There is no centralized CSS build script in package.json. Tailwind is supported by `tailwind.config.js` — if you add a Tailwind build, follow the examples in `THEMING.md` (use `npx tailwindcss` or add an npm script).

8) Where to look for more context
- Theme design and tokens: `THEMING.md`
- Tailwind mappings: `tailwind.config.js`
- Enqueues, shortcodes, and walker: `functions.php`
- Template examples: `page-templates/`, `partials/`, `components/`

If any part of this doc is unclear or you want more detail (for example: local WP dev setup, or where CI runs Playwright/LHCI), tell me which area to expand and I will iterate.
