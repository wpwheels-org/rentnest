# RentNest

- WordPress FSE theme in directory `flatrent`; display name/text domain are `RentNest`/`rentnest`. Renaming the directory is not part of the project rename.
- Theme-owned slugs/prefixes use `rentnest`/`RENTNEST`/`rentnest_`. Plugin-provided blocks stay `wp:flatrent/*`, hook `rentnest_core_backdrop_fallback`, and FlatRent Core plugin name; do not rename them.

## Build and assets

- Edit `assets/css/theme.css` and `assets/js/slider.js`; runtime loads `assets/build/css/theme.css` and `assets/build/js/slider.js`. Run `npm run build` after source edits or after `npm run clean`.
- `.gitignore` comment about `custom.css`/`main.js` is stale; trust `functions.php` for runtime asset paths.
- `npm run build:prod` runs `composer install --no-dev`; run `composer install` afterward to restore lint/test tools.
- `npm run release` = build:prod + i18n + Grunt zip (`build/rentnest-<version>.zip`); needs WP-CLI for `i18n:make-pot`.

## Verification

- Setup: `npm install && composer install`.
- `npm run lint` runs CSS/JS/PHP syntax/PHPCS/PHPStan in parallel; focused: `npm run lint:css`, `npm run lint:js`, `composer run-script lint:php`, `composer run-script lint:phpcs`, `composer run-script phpstan`.
- Fixers: `npm run lint:css:fix`, `npm run lint:js:fix`, `composer run-script format`.
- PHPCS enforces short arrays, `rentnest_` prefix, and `rentnest` text domain; Stylelint intentionally allows `fr-*` BEM `--` modifiers and `currentColor`.
- PHPUnit (`composer run-script test`) is scaffold-only and needs WP test DB constants (`WP_TESTS_DOMAIN`, etc.); `npm run test:php` goes through wp-env at `wp-content/themes/flatrent/`.
- Cypress base URL/user come from `CYPRESS_BASE_URL`/`BASE_URL` and `CYPRESS_WP_USER`/`CYPRESS_WP_PASSWORD` (defaults to localhost/admin).
