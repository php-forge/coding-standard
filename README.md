<!-- markdownlint-disable MD041 -->
<p align="center">
    <a href="https://github.com/php-forge/coding-standard" target="_blank">
        <img src="https://avatars.githubusercontent.com/u/103309199?s=400" width="35%" alt="PHP Forge">
    </a>
    <h1 align="center">Coding standard</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <strong>Centralized ECS and Rector configuration for PHP projects</strong><br>
    <em>Share one set of rules across multiple repositories via Composer.</em>
</p>

## System requirements

- [`PHP`](https://www.php.net/downloads) 8.1 or higher.
- [`Composer`](https://getcomposer.org/download/) for dependency management.

## Installation

```bash
composer require php-forge/coding-standard:^0.3 --dev
```

Or add the dependency manually to `composer.json`:

```json
{
  "require-dev": {
    "php-forge/coding-standard": "^0.3"
  }
}
```

Then run `composer update`.

## Configuration files

This package ships shared ECS and Rector configurations under `vendor/php-forge/coding-standard/src/`:

| File              | Purpose                                            |
| ----------------- | -------------------------------------------------- |
| src/ecs.php       | Shared ECS base rules, no PHP migration set        |
| src/ecs-81.php    | Base + `@PHP81Migration`                           |
| src/ecs-82.php    | Base + `@PHP82Migration`                           |
| src/ecs-83.php    | Base + `@PHP82Migration` (no additional 8.3 rules) |
| src/ecs-84.php    | Base + `@PHP84Migration`                           |
| src/rector.php    | Shared Rector base rules, no PHP level set         |
| src/rector-81.php | Base + `LevelSetList::UP_TO_PHP_81`                |
| src/rector-82.php | Base + `LevelSetList::UP_TO_PHP_82`                |
| src/rector-83.php | Base + `LevelSetList::UP_TO_PHP_83`                |
| src/rector-84.php | Base + `LevelSetList::UP_TO_PHP_84`                |

Pick the version that matches the **minimum** PHP your project supports; Rector applies migrations up to that level and
ECS applies the corresponding non-risky migration rules. These tools do not prove minimum-version compatibility. The plain `ecs.php` / `rector.php` apply no PHP-version migrations.

### ECS wrapper (ecs.php)

Create `ecs.php` in your repository root, requiring the version that matches the minimum PHP your project supports
(`ecs-83.php` for PHP 8.3, etc.):

```php
<?php

declare(strict_types=1);

/** @var \Symplify\EasyCodingStandard\Configuration\ECSConfigBuilder $ecsConfigBuilder */
$ecsConfigBuilder = require __DIR__ . '/vendor/php-forge/coding-standard/src/ecs-83.php';

return $ecsConfigBuilder->withPaths(
    [
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ],
);
```

The shared rules separate PHPDoc groups such as `@template` and `@extends` or `@param` and `@return`. They also normalize
spacing in single-line `@var` comments and insert a blank line before `return`, `throw` and `try` after another statement.

For project-specific rules, load a separate ECS set with `withSets()`. Calling `withRules()` or `withSkip()` again
replaces the corresponding list on the shared builder.

### Rector wrapper (rector.php)

Create `rector.php` in your repository root, importing the version that matches your minimum PHP target:

```php
<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/vendor/php-forge/coding-standard/src/rector-83.php');

    $rectorConfig->paths(
        [
            __DIR__ . '/src',
            __DIR__ . '/tests',
        ],
    );

    // project-specific overrides can be added after the import.
    // $rectorConfig->skip([...]);
};
```

### Yii2-specific rules

For framework-specific rules, keep them in a separate config file (or a separate package) and import it after the base
configuration. Do not mix Yii2 rules into the generic base:

```php
<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/vendor/php-forge/coding-standard/src/rector.php');
    $rectorConfig->import(__DIR__ . '/rector-yii2.php');

    $rectorConfig->paths(
        [
            __DIR__ . '/src',
            __DIR__ . '/tests',
        ],
    );
};
```

## Scaffolded distribution

This package is a [`yii2-extensions/scaffold`](https://github.com/yii2-extensions/scaffold) provider for the
**root `ecs.php` and `rector.php` wrapper templates** (sourced from `src/config/` via `scaffold.json`). Consumers can
opt in by allowing the plugin and listing this package as an authorised provider:

```bash
composer require yii2-extensions/scaffold:^0.1 --dev
```

```json
{
  "config": {
    "allow-plugins": {
      "yii2-extensions/scaffold": true
    }
  },
  "extra": {
    "scaffold": {
      "auto": false,
      "allowed-packages": ["php-forge/coding-standard"]
    }
  }
}
```

With `auto: false`, the plugin does not run on `composer install`; sync the wrappers manually:

```bash
vendor/bin/scaffold reapply --provider=php-forge/coding-standard
```

Both wrappers ship in mode `preserve`; written once on first install, never overwritten so consumer edits to paths or
PHP target version survive subsequent runs.

## Related packages

For dev environment scaffolding, see [`php-forge/baseline`](https://github.com/php-forge/baseline). The two packages are
independent; adopt either, both, or neither.

## Composer scripts

Follow the same convention used across PHP Forge repositories:

```json
{
  "scripts": {
    "ecs": "./vendor/bin/ecs --fix",
    "rector": "./vendor/bin/rector process"
  }
}
```

## Documentation

- ⚙️ [Configuration files](#configuration-files)
- 🧪 [Composer scripts](#composer-scripts)

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://github.com/yii2-framework/docs/blob/main/src/content/docs/project/ai-agents.md) covers skill
installation, client setup and verification.

- 🤖 [`php-forge-coding-standard` skill](https://github.com/php-forge/coding-standard/blob/main/docs/agents.md):
  ECS and Rector configuration.

See the [repository guides](#documentation), the [skill source](skills/php-forge-coding-standard/SKILL.md), the source
configuration and the [changelog](CHANGELOG.md).

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.1-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.1/en.php)
[![Latest Stable Version](https://img.shields.io/packagist/v/php-forge/coding-standard.svg?style=for-the-badge&logo=packagist&logoColor=white&label=Stable)](https://packagist.org/packages/php-forge/coding-standard)
[![Total Downloads](https://img.shields.io/packagist/dt/php-forge/coding-standard.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/php-forge/coding-standard)

## Project status

[![Quality](https://img.shields.io/github/actions/workflow/status/php-forge/coding-standard/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/php-forge/coding-standard/actions/workflows/quality.yml)
[![StyleCI](https://img.shields.io/badge/StyleCI-Passing-44CC11.svg?style=for-the-badge&logo=github&logoColor=white)](https://github.styleci.io/repos/1141292628?branch=main)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/php-forge/coding-standard/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/php-forge/coding-standard)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/php-forge/coding-standard/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/php-forge/coding-standard/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
