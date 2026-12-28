<!-- markdownlint-disable MD041 -->
<p align="center">
    <a href="https://github.com/php-forge/coding-standard" target="_blank">
      <img src="https://avatars.githubusercontent.com/u/103309199?s=400&u=ca3561c692f53ed7eb290d3bb226a2828741606f&v=4" width="30%" alt="PHP Forge">
    </a>
    <h1 align="center">Coding Standard</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <strong>Coding Standard shares one set of PER-CS 3.0 rules for ECS, Rector and StyleCI across PHP projects through Composer and selects the profile from each project's minimum PHP version.</strong>
</p>

## Features

<picture>
    <source media="(min-width: 768px)" srcset="https://raw.githubusercontent.com/php-forge/coding-standard/main/docs/svgs/features.svg">
    <img src="https://raw.githubusercontent.com/php-forge/coding-standard/main/docs/svgs/features-mobile.svg" alt="Coding Standard features: Composer distribution, ECS and Rector configuration, independent configurations, and scaffold provider." style="width: 100%;">
</picture>

## Requirements

- PHP 8.1 or later.
- Composer.
- Optional: [PHP Forge Scaffold](https://github.com/php-forge/scaffold) `^0.7.3` on PHP 8.3 or later, to create the
  root files for you.

## Installation

```bash
composer require --dev php-forge/coding-standard:^0.4
```

## Quick start

`Linter::AUTO` reads `require.php` from your project's `composer.json` and selects the profile for its minimum PHP
version, so a project that requires `>=8.1` gets the PHP 8.1 rules even if your development machine runs a newer version
of PHP. Use the same case in both files.

### ECS wrapper

Create `ecs.php` in the project root.

```php
<?php

declare(strict_types=1);

use PHPForge\CodingStandard\Linter;

return Linter::AUTO->ecs(__DIR__);
```

### Rector wrapper

Create `rector.php` alongside `ecs.php`.

```php
<?php

declare(strict_types=1);

use PHPForge\CodingStandard\Linter;

return Linter::AUTO->rector(__DIR__);
```

### Composer scripts

Add these scripts to the project's `composer.json`.

```json
{
  "scripts": {
    "ecs": "ecs check --fix",
    "ecs-check": "ecs check --ansi",
    "rector": "rector process",
    "rector-check": "rector process --dry-run"
  }
}
```

Use `composer rector-check` and `composer ecs-check` to preview changes. To apply them, run `composer rector`,
then `composer ecs` so newly generated code follows the shared formatting rules. Run both checks again.

## PHP profiles

Both methods include `src/` and `tests/` when those directories exist. Pass additional paths relative to the project
root, for example `Linter::AUTO->ecs(__DIR__, 'benchmarks', 'tally.php')`. Pass the same paths to `rector()` to cover the
same files. If neither directory exists, provide at least one path. An empty root, an empty argument or a project with
no selected paths raises `InvalidArgumentException`.

The minimum is the lowest version named in the constraint: `^8.1 || ^8.3` and `>=8.1 <8.5` select PHP 8.1. A minimum
above PHP 8.4 selects the PHP 8.4 profile, the newest one. A missing or invalid `composer.json`, a missing `require.php`
constraint or a minimum below PHP 8.1 raises `InvalidArgumentException`. To pin another version, replace `AUTO` with
`PHP_81`, `PHP_82`, `PHP_83` or `PHP_84` in both files, for example `Linter::PHP_83->ecs(__DIR__)`.

The `Linter` cases are `AUTO`, `PHP_81`, `PHP_82`, `PHP_83` and `PHP_84`. The following files under
`vendor/php-forge/coding-standard/` also support projects that load configurations directly.

| File              | Purpose                                                    |
| ----------------- | ---------------------------------------------------------- |
| src/ecs.php       | Shared coding rules without PHP migrations                 |
| src/ecs-81.php    | Shared rules and migrations through PHP 8.1                |
| src/ecs-82.php    | PHP 8.1 rules plus updated string interpolation            |
| src/ecs-83.php    | Same ECS migrations as PHP 8.2                             |
| src/ecs-84.php    | Explicit nullable parameters and direct access after `new` |
| src/rector.php    | Shared Rector rules without a PHP migration target         |
| src/rector-81.php | Migrations and generated syntax through PHP 8.1            |
| src/rector-82.php | Migrations and generated syntax through PHP 8.2            |
| src/rector-83.php | Migrations and generated syntax through PHP 8.3            |
| src/rector-84.php | Migrations and generated syntax through PHP 8.4            |

ECS entrypoints return a builder. Rector entrypoints return a closure that accepts `RectorConfig`. The files in
`src/sets/` implement the shared ECS rules. Select a profile to load them together.

The shared rules follow PER-CS 3.0 with one deliberate difference: nullable types use `Type|null` instead of `?Type`.
They leave heredoc and nowdoc bodies where they are, expand nonempty PHPDoc to multiple lines and separate `@template`
from `@extends` and `@param` from `@return`. They retain variable names in local `@var` annotations and insert a blank
line before `return`, `throw` and `try` after another statement.

## Local rules and exclusions

Each method returns a fresh native builder. Keep only project-specific changes in the root files. Updating the
package brings in changes to the shared rules without rewriting either file.

For example, this `ecs.php` adds a rule for `array_push()` and lets one file keep double quotes.

```php
<?php

declare(strict_types=1);

use PHPForge\CodingStandard\Linter;
use PhpCsFixer\Fixer\Alias\ArrayPushFixer;
use PhpCsFixer\Fixer\StringNotation\SingleQuoteFixer;

return Linter::PHP_84->ecs(__DIR__, 'extras')
    ->withRules([ArrayPushFixer::class])
    ->withSkip([SingleQuoteFixer::class => [__DIR__ . '/extras/Delivery.php']]);
```

The matching `rector.php` removes unused private methods and keeps the existing loop in `Delivery.php`. Rector can
still convert eligible loops elsewhere to `array_any()`.

```php
<?php

declare(strict_types=1);

use PHPForge\CodingStandard\Linter;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector;
use Rector\Php84\Rector\Foreach_\ForeachToArrayAnyRector;

return Linter::PHP_84->rector(__DIR__, 'extras')
    ->withRules([RemoveUnusedPrivateMethodRector::class])
    ->withSkip([ForeachToArrayAnyRector::class => [__DIR__ . '/extras/Delivery.php']]);
```

- In ECS, group local rules in one `withRules()` call and exclusions in one `withSkip()` call. Repeating either
  replaces the previous local list. The shared rules and exclusions load separately.
- Use `withSets([__DIR__ . '/rector-yii2.php'])` on the Rector builder to add a set of framework-specific rules.
- Use `withPaths()` only to replace the entire path list. Pass extra paths to `ecs()` or `rector()` to keep the defaults.

## Scaffolded distribution

On PHP 8.3 or later, [PHP Forge Scaffold](https://github.com/php-forge/scaffold) can create both files and the shared
`.styleci.yml` for you. For manual synchronization, merge these settings into the root `composer.json` and retain any
existing providers. List this package after `php-forge/baseline`, because the last provider of a file wins.

```json
{
  "config": {
    "allow-plugins": {
      "php-forge/scaffold": true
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

```bash
composer require --dev php-forge/scaffold:^0.7.3
vendor/bin/scaffold sync --dry-run
vendor/bin/scaffold sync
```

Review the preview before running `sync`. Both templates use `preserve` mode, so subsequent synchronizations keep
existing files and local changes. Edit the two root files to change profiles or add project rules.

### StyleCI

`.styleci.yml` uses `replace` mode, so package updates reach projects that have not edited it. It starts from the `none`
preset and lists every fixer, because [StyleCI](https://docs.styleci.io/presets) has no PER preset: the part of PER-CS
3.0 that StyleCI can express without contradicting ECS, parsed as PHP 8.4, followed by checks that ECS does not run.
Braces, class definitions, function declarations, property visibility and `new` expressions stay with ECS. The file
never converts heredocs to nowdocs, reindents them or rewrites `Type|null`. StyleCI cannot skip a rule for one file, so
keep project-specific exceptions in `ecs.php`.

[PHP Forge Baseline](https://github.com/php-forge/baseline) provides development files such as `.editorconfig`
and `.gitignore`. You can use it independently of the coding standard.

## Upgrade from 0.3

The templates moved from `src/config/` to `scaffold/` and select the profile from `composer.json`. Existing wrappers
remain in place. The PHP 8.1 rules no longer reindent heredoc and nowdoc bodies.

1. Upgrade one project at a time to `^0.4` and keep its minimum PHP version.
2. Use `Linter::AUTO` or the matching case in both [root files](#quick-start).
3. Keep extra paths, local rules and exclusions. Remove copies of shared rules.
4. With PHP Forge Scaffold, list this package after `php-forge/baseline`. It now provides [`.styleci.yml`](#styleci)
   and replaces a copy you have not edited.
5. Run the [checks](#quick-start) and the project's tests on its minimum PHP version.
6. Review migrations and multiline PHPDoc changes before applying them.

## Documentation

- 🚀 [Quick start](#quick-start)
- ⚙️ [PHP profiles](#php-profiles)
- 🛠️ [Local rules and exclusions](#local-rules-and-exclusions)
- 📦 [Scaffolded distribution](#scaffolded-distribution) and [StyleCI](#styleci)
- ⬆️ [Upgrade from 0.3](#upgrade-from-03)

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
[![StyleCI](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fgithub.styleci.io%2Frepos%2F1141292628%2Fshield%3Fbranch%3Dmain&query=%2F%2F*%5Blocal-name%28%29%3D%27text%27%5D%5B2%5D&label=StyleCI&style=for-the-badge&logo=github&logoColor=white&color=4F5D95)](https://github.styleci.io/repos/1141292628?branch=main)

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
