# Upgrade Guide

Each release lists first what every project has to do, then the cases that apply only to some projects. When upgrading
across several releases, apply them in order, oldest first.

## 0.5.0

### Every project (0.5.0)

Update the constraint:

```bash
composer require --dev php-forge/coding-standard:^0.5
```

Two new rules write an array with two or more elements, and a PHPUnit assertion with two or more arguments, on several
lines, and join an array with one element on one line. To keep short arrays or short assertions on one line, skip the
rule in `ecs.php` before the next step, because skipping it later does not undo its changes. ECS keeps only the last
`withSkip()` call, so add the classes to the list that `ecs.php` already has:

```php
use PHPForge\CodingStandard\Fixer\{ArrayLayoutFixer, MultilineAssertionFixer};

return Linter::AUTO->ecs(__DIR__)->withSkip([ArrayLayoutFixer::class, MultilineAssertionFixer::class]);
```

Then apply the rules. Expect changes in most files:

```bash
vendor/bin/ecs check --fix
```

## 0.4.0

### Every project (0.4.0)

Update the constraint:

```bash
composer require --dev php-forge/coding-standard:^0.4
```

Existing `ecs.php` and `rector.php` files that load `src/ecs-81.php` to `src/ecs-84.php` or `src/rector-81.php` to
`src/rector-84.php` keep working. Preview the result before applying it, because both tools now change more code:

```bash
vendor/bin/rector process --dry-run
vendor/bin/ecs check
```

- **ECS** expands nonempty PHPDoc blocks to several lines, separates groups such as `@param` and `@return`, inserts a
  blank line before `return`, `throw` and `try`, and removes extra blank lines.
- **Rector** now applies the PHP migration rules up to the selected version, such as `str_contains()` or explicit
  nullable parameters.

Apply Rector first and ECS second, then run the project's tests on its minimum PHP version:

```bash
vendor/bin/rector process
vendor/bin/ecs check --fix
```

### Only if the project does one of these (0.4.0)

- **Wants the PHP target to follow `composer.json`.** Replace the body of both root files with `Linter::AUTO`, which
  reads `require.php` and selects the profile for the minimum version. Keep extra paths, local rules and exclusions, and
  remove copies of shared rules. See the [quick start](README.md#quick-start).
- **Adds ECS rules or skips on the shared builder.** `withRules()` and `withSkip()` no longer replace the shared lists,
  so a separate set loaded with `withSets()` only to keep them is no longer needed.
- **Uses `yii2-extensions/scaffold`.** Replace it with `php-forge/scaffold:^0.7.3` and allow that plugin. The templates
  moved from `src/config/` to `scaffold/`; existing root files stay as they are.
- **Uses PHP Forge Scaffold.** List this package after `php-forge/baseline` in `allowed-packages`. It now provides
  `.styleci.yml` and replaces the existing one; add `.styleci.yml` to `extra.scaffold.ignore` to keep yours.
- **Loads `src/sets/php-81.php` or a later set without the shared rules.** Those sets no longer register
  `HeredocIndentationFixer`. Add it to the project's own rules to keep reindenting heredoc and nowdoc bodies.
