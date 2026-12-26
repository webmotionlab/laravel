# WebMotionLab / Laravel

Use the Blade disclosure for native expansion or the Livewire form for a session preference. Both use plain HTML. No CSS framework is required. This Composer preview includes both integrations and requires Livewire.

## Install from source

In a Laravel 13 application with PHP 8.3+ and a sibling checkout named laravel on main, run

```sh
composer config repositories.webmotionlab path ../laravel
composer require webmotionlab/laravel:dev-main
```

Laravel discovers WebMotionLab\Provider. If discovery is disabled, register that provider manually. Livewire needs its normal frontend assets and web middleware with sessions. Use the following in a Blade view.

```blade
<x-lab::disclosure label="Plan" class="plan" open>Weekly</x-lab::disclosure>
<livewire:lab-preferences />
```

The required label becomes the summary. Place content in the default slot. Attributes pass through to details. Omit open for a collapsed view. Enter and Space toggle without JavaScript.

The form binds digest on submit, accepts daily, weekly or off, validates server-side and announces feedback in a status region. Success stores lab.digest for the session and dispatches digest-updated with a digest payload. It does not update an account or send mail. Keep one form per page to avoid competing edits. Preserve the select ID, error association and keyboard focus when customizing. Test server round trips with your own layout and screen reader.

## Verify and update

The locked development environment requires PHP 8.4.1 or later. Consumer dependency resolution is separate. Run `composer install && composer validate --strict && composer test` here. Testbench covers Blade rendering, validation, feedback, events and session restoration. Local test versions are PHP 8.5.5, Laravel 13.48 and Livewire 4.4.13. Browser focus during Livewire updates still needs application-level checks.

Check out a reviewed revision and run `composer update webmotionlab/laravel` in the consumer. This is a source preview. Keep the consumer lockfile under version control.

[Catalog](https://github.com/webmotionlab/catalog) · [Release notes](CHANGELOG.md) · [Support and contributions](CONTRIBUTING.md) · [MIT](LICENSE)

## Seat estimates

Use `<x-lab::quantity label="Seats" name="seats" max="20" />` for a native integer input. Validate submitted values on the server. Use `<livewire:lab-estimate />` for a separate, server-validated example that accepts 1–20 seats at €12 each and announces the last estimate. It does not place an order.
