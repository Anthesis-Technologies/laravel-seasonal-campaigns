# Contributing to Laravel Seasonal Campaigns

Thank you for considering contributing to **Laravel Seasonal Campaigns**!

## Ways to Contribute

- **Report bugs** using the [Bug Report template](.github/ISSUE_TEMPLATE/bug_report.md).
- **Suggest new theme presets or features** using the [Feature Request template](.github/ISSUE_TEMPLATE/feature_request.md).
- **Submit Pull Requests** for bug fixes, presets, documentation improvements, or enhancements.

## Local Development Setup

1. Fork the repository and clone your fork into a local Laravel project's `packages/anthesis/laravel-seasonal-campaigns` directory.
2. Add a local path repository to your test Laravel app's `composer.json`:
   ```json
   "repositories": [
       {
           "type": "path",
           "url": "packages/anthesis/laravel-seasonal-campaigns"
       }
   ]
   ```
3. Require the package and run migrations:
   ```bash
   composer require anthesis/laravel-seasonal-campaigns:@dev
   php artisan migrate
   ```

## Coding Standards

- Follow PSR-12 coding style for PHP.
- Keep package views, assets, and presets self-contained (avoid host-specific CSS classes, icon font dependencies, or hardcoded routes).
- Test both the Admin CRUD views (`/admin/seasonal-campaigns`) and frontend widget (`@seasonalCampaign` and `?preview_campaign={id}`).
- Respect `prefers-reduced-motion: reduce` for any new animations.

## Pull Request Process

1. Create a descriptive branch from `main` (e.g., `fix/particle-resize` or `feat/diwali-preset`).
2. Keep changes focused and update `README.md` if you add or change configuration options.
3. Fill out the Pull Request template when opening your PR.

By contributing, you agree that your contributions will be licensed under the [MIT License](LICENSE).
