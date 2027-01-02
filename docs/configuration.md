# Configuration

Both root files return a case of `PHPForge\CodingStandard\Linter`.

## PHP target

`Linter::AUTO` takes the minimum PHP version from `require.php` in the project's `composer.json`: `>=8.1`,
`^8.1 || ^8.3` and `>=8.1 <8.5` select PHP 8.1. A minimum above PHP 8.4 selects PHP 8.4.

To pin a version, replace `AUTO` with `PHP_81`, `PHP_82`, `PHP_83` or `PHP_84`. Use the same case in `ecs.php` and
`rector.php`.

## Paths

Both methods include `src/` and `tests/` when they exist. Pass other paths relative to the project root, and pass the
same ones to both methods:

```php
return Linter::AUTO->ecs(__DIR__, 'benchmarks', 'tally.php');
```

## Local rules and exclusions

Each method returns the native builder of the tool. This `ecs.php` adds a rule and lets one file keep double quotes:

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

This `rector.php` adds a rule and skips another for one file:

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

In ECS, a second `withRules()` or `withSkip()` call replaces the first, so group each list in one call. Pass extra paths
to `ecs()` or `rector()`; `withPaths()` replaces the whole list.

## Own rules

The shared ECS rules include two rules of this package. Skip either by adding it to the `withSkip()` list of `ecs.php`.

`PHPForge\CodingStandard\Fixer\MultilineAssertionFixer` writes a PHPUnit assertion with two or more arguments on several
lines, one argument on each, with a comma after the last one. It applies to `self::assert*()`, `static::assert*()` and
`$this->assert*()`:

```php
// before
self::assertSame('a', $value, 'Value must match.');

// after
self::assertSame(
    'a',
    $value,
    'Value must match.',
);
```

An assertion with one argument stays on its line.

`PHPForge\CodingStandard\Fixer\ArrayLayoutFixer` writes an array by its number of elements. With two or more, each
element is on its own line, with a comma after the last one. With one, the array is on one line, when that line stays
within 120 characters and the array has no comment and no value of several lines; a value of several lines gets its own
lines, so `[[1, 2]]` does not keep its brackets together. Nested arrays follow the same rule, and a call that receives
an array of several lines gets one argument on each line:

```php
// before
$options = ['class' => 'btn', 'data' => ['id' => 1]];
$single = [
    'class' => 'btn',
];
echo Html::tag('button', 'Save', ['class' => 'btn', 'type' => 'submit']);

// after
$options = [
    'class' => 'btn',
    'data' => ['id' => 1],
];
$single = ['class' => 'btn'];
echo Html::tag(
    'button',
    'Save',
    [
        'class' => 'btn',
        'type' => 'submit',
    ],
);
```

The rule reads short arrays only. It leaves as they are destructuring, an array of an attribute, such as
`#[TestWith(['a', 'b'])]`, an array in the parentheses of a control structure, such as
`foreach (['src', 'tests'] as $directory)`, and an array that is a branch of a ternary, such as
`$first ? [$a, $b] : [$b, $a]`.

## Direct entrypoints

Projects can also load these files from `vendor/php-forge/coding-standard/` directly:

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

The ECS files return a builder. The Rector files return a closure that accepts `RectorConfig`.

## StyleCI

Scaffold copies `.styleci.yml` to the project root and updates it with the package.

StyleCI does not read `ecs.php`. To use your own rules, add `.styleci.yml` to `extra.scaffold.ignore` before
synchronizing; otherwise the first synchronization replaces the existing file.

Continue with the [agent skill installation](agents.md) or the [upgrade guide](../UPGRADE.md).

[Back to documentation](../README.md#documentation)
