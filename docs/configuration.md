# Configuration

`PHPForge\CodingStandard\Linter` builds the ECS and Rector configuration of a project. Both root files return one of its
cases and keep only what is specific to the project.

## PHP target

`Linter::AUTO` reads `require.php` from the project's `composer.json` and selects the profile for its minimum PHP
version, even when the tools run on a newer PHP interpreter. Use the same case in `ecs.php` and `rector.php`.

The minimum is the lowest version named in the constraint: `^8.1 || ^8.3` and `>=8.1 <8.5` select PHP 8.1. A minimum
above PHP 8.4 selects the PHP 8.4 profile, the newest one. A missing or invalid `composer.json`, a missing `require.php`
constraint or a minimum below PHP 8.1 raises `InvalidArgumentException`. To pin another version, replace `AUTO` with
`PHP_81`, `PHP_82`, `PHP_83` or `PHP_84` in both files, for example `Linter::PHP_83->ecs(__DIR__)`.

Rector applies every migration up to the target, not only the ones of that version, and skips rules that need a newer
PHP.

## Paths

Both methods include `src/` and `tests/` when those directories exist. Pass additional paths relative to the project
root, for example `Linter::AUTO->ecs(__DIR__, 'benchmarks', 'tally.php')`. Pass the same paths to `rector()` to cover
the same files. If neither directory exists, provide at least one path. An empty root, an empty argument or a project
with no selected paths raises `InvalidArgumentException`.

## Local rules and exclusions

Each method returns a fresh native builder. Keep only project-specific changes in the root files. Updating the package
brings in changes to the shared rules without rewriting either file.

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

The matching `rector.php` removes unused private methods and keeps the existing loop in `Delivery.php`. Rector can still
convert eligible loops elsewhere to `array_any()`.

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

- In ECS, group local rules in one `withRules()` call and exclusions in one `withSkip()` call. Repeating either replaces
  the previous local list. The shared rules and exclusions load separately.
- Use `withSets([__DIR__ . '/rector-yii2.php'])` on the Rector builder to add a set of framework-specific rules.
- Use `withPaths()` only to replace the entire path list. Pass extra paths to `ecs()` or `rector()` to keep the
  defaults.

## Shared rules

The shared rules follow PER-CS 3.0 with one deliberate difference: nullable types use `Type|null` instead of `?Type`.
They leave heredoc and nowdoc bodies where they are, expand nonempty PHPDoc to multiple lines and separate `@template`
from `@extends` and `@param` from `@return`. They retain variable names in local `@var` annotations and insert a blank
line before `return`, `throw` and `try` after another statement.

## Direct entrypoints

The files under `vendor/php-forge/coding-standard/` also support projects that load configurations directly.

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

## StyleCI

`.styleci.yml` uses `replace` mode, so package updates reach projects that have not edited it. It starts from the `none`
preset and lists every fixer, because [StyleCI](https://docs.styleci.io/presets) has no PER preset: the part of PER-CS
3.0 that StyleCI can express without contradicting ECS, parsed as PHP 8.4, followed by checks that ECS does not run.
Braces, class definitions, function declarations, property visibility and `new` expressions stay with ECS. The file
never converts heredocs to nowdocs, reindents them or rewrites `Type|null`. StyleCI cannot skip a rule for one file, so
keep project-specific exceptions in `ecs.php`. The first synchronization also replaces an existing `.styleci.yml` that
scaffold does not manage yet, and prints a warning. To keep a project's own file, add `.styleci.yml` to
`extra.scaffold.ignore` before synchronizing.

Continue with the [agent skill installation](agents.md) or the [upgrade guide](../UPGRADE.md).

[Back to documentation](../README.md#documentation)
