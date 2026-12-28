# Upgrade Guide

Each release lists first what every project has to do, then the cases that apply only to some projects. When upgrading
across several releases, apply them in order, oldest first.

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
- **Rector** applies the PHP migration rules up to the selected version. On recent Rector releases the 0.3 files loaded
  none of them, so expect proposals such as `str_contains()` or explicit nullable parameters.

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
- **Uses PHP Forge Scaffold.** This package now provides `.styleci.yml`. List it after `php-forge/baseline` in
  `allowed-packages`. The first `sync` replaces a `.styleci.yml` that scaffold already manages and the project has not
  edited, and also one that scaffold does not manage yet. To keep the project's own file, add `.styleci.yml` to
  `extra.scaffold.ignore` before synchronizing. See
  [StyleCI](https://github.com/php-forge/coding-standard/blob/main/docs/configuration.md#styleci).
- **Keeps its own `.styleci.yml`.** Set `version: 8.4` when the code uses PHP 8.4 syntax, and do not use the
  `recommended` preset: it rewrites `Type|null`, PHPDoc alignment and concatenation spacing against ECS.
- **Loads `src/sets/php-81.php` or a later set without the shared rules.** Those sets no longer register
  `HeredocIndentationFixer`. Add it to the project's own rules to keep reindenting heredoc and nowdoc bodies.
