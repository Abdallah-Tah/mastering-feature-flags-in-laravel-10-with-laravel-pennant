# Mastering Feature Flags in Laravel 10 with Laravel Pennant

Companion repository for the Build With Abdallah tutorial:

https://buildwithabdallah.com/tutorials/mastering-feature-flags-in-laravel-10-with-laravel-pennant

## Contents

- `README.md` - tutorial text and source link
- `snippets/` - code blocks extracted from the tutorial

## Tutorial

**Introduction:**
Laravel 10 introduces a powerful new tool for developers: Laravel Pennant, a package designed to manage feature flags within your application. Feature flags are a crucial part of modern software development, allowing you to toggle features on and off without deploying new code. This tutorial will guide you through setting up and using Laravel Pennant to manage feature flags effectively in a Laravel 10 application.

**Setting Up Laravel 10:**
Before diving into Laravel Pennant, ensure you have Laravel 10 installed. Laravel 10 requires PHP 8.1, so make sure your environment meets this requirement.

```bash
composer create-project --prefer-dist laravel/laravel laravel-feature-flags
```

**Installing Laravel Pennant:**
To start using feature flags, you need to install Laravel Pennant. Run the following command to add it to your Laravel project:

```bash
composer require laravel/pennant
```

**Configuring Laravel Pennant:**
After installation, publish the configuration file using the following Artisan command:

```bash
php artisan vendor:publish --provider="Laravel\Pennant\PennantServiceProvider"
```

This command will create a `pennant.php` configuration file in your `config` directory. Here, you can define your feature flags and their default states.

**Defining Feature Flags:**
Feature flags can be defined in the `pennant.php` configuration file. Here's an example of how to define a feature flag:

```php
return [
    'features' => [
        'new-dashboard' => false,
    ],
];
```

In this example, the `new-dashboard` feature is initially set to `false`, meaning it's disabled by default.

**Using Feature Flags in Your Application:**
To use a feature flag in your application, you can check its status using the `feature` helper function. Here's how you can conditionally display a new dashboard:

```php
@if (feature('new-dashboard'))
    @include('dashboard.new')
@else
    @include('dashboard.old')
@endif
```

**Toggling Feature Flags:**
Feature flags can be toggled on or off using Artisan commands. To enable the `new-dashboard` feature, run:

```bash
php artisan pennant:enable new-dashboard
```

To disable it, use:

```bash
php artisan pennant:disable new-dashboard
```

**Real-World Example:**
Let's say you're rolling out a new user profile page. You can create a feature flag for this feature and gradually enable it for a subset of users:

1. Define the feature flag in `pennant.php`:

    ```php
    'features' => [
        'new-profile-page' => false,
    ],
    ```

2. Use the feature flag in your controller:

    ```php
    public function showProfile()
    {
        if (feature('new-profile-page')) {
            return view('profile.new');
        }

        return view('profile.old');
    }
    ```

3. Gradually enable the feature for users:

    ```bash
    php artisan pennant:enable new-profile-page --user=1
    ```

**Common Errors and Fixes:**
- **Error:** "Class 'Laravel\Pennant\PennantServiceProvider' not found."
  - **Fix:** Ensure you have installed Laravel Pennant and added it to your `composer.json`.

- **Error:** "Feature flag not defined."
  - **Fix:** Make sure the feature flag is defined in the `pennant.php` configuration file.

**Conclusion:**
Laravel Pennant provides a flexible and powerful way to manage feature flags in your Laravel 10 application. By following this tutorial, you should be able to implement feature flags and control feature rollouts with ease. Feature flags can significantly enhance your deployment strategy, allowing for safer and more controlled releases.

**Sources:**
- [Laravel 10 Release Notes](https://laravel.com/docs/10.x/releases)
- [Laravel 10 Upgrade Guide](https://laravel.com/docs/10.x/upgrade)
