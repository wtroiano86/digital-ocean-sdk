# Laravel Boost

The SDK ships an [always-loaded guideline](../resources/boost/guidelines/core.blade.php) and two optional skills for AI-assisted development. Boost is a development dependency of the consuming application. The SDK runs without it.

## Install in a Laravel application

1. [Install the SDK](../README.md#installation) as a direct Composer dependency in the Laravel application.
2. If the application does not already use Boost, run `composer require laravel/boost --dev`.
3. Run `php artisan boost:install` from the application. Choose the agents you use, enable guidelines and skills, and select `wtroiano/digital-ocean-sdk` when Boost offers third-party packages.

The installer writes guidance into the application for the selected agents. Review the resulting changes before committing them. No DigitalOcean token is needed for discovery.

## Choose the right skill

| Skill | Example task |
| --- | --- |
| [digitalocean-api](../resources/boost/skills/digitalocean-api/SKILL.md) | List all A records for a domain through an injected client, keeping the filter on every page. |
| [digitalocean-testing](../resources/boost/skills/digitalocean-testing/SKILL.md) | Add a Pest test proving a rejected filter sends no request, then simulate a 429 with a request ID. |

The guideline describes the package entry points and conventions. Skills provide task-specific examples and additional references for [asynchronous changes](../resources/boost/skills/digitalocean-api/references/actions.md) and [failure cases](../resources/boost/skills/digitalocean-testing/references/cases.md).

## Refresh or troubleshoot

Run `php artisan boost:update` after updating the SDK. If the package was skipped during installation, rerun `php artisan boost:install` and select it. Check that `composer show wtroiano/digital-ocean-sdk` resolves the intended version and that its installed directory contains `resources/boost`. Check the selected agent's instructions and skill directory for both names. A custom skill with the same name can take precedence.

The package smoke test uses Laravel Boost 2.11.2 in a disposable Laravel 13 application. See the [Laravel Boost documentation](https://laravel.com/docs/13.x/boost) for agent-specific setup.
