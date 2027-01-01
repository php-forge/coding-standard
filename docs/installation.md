# Installation

## Requirements

- PHP 8.1 or later.
- Composer.

## Install the package

```bash
composer require --dev php-forge/coding-standard:^0.5
```

When upgrading from an earlier release, follow the [upgrade guide](../UPGRADE.md).

## Create the root files

Create `ecs.php` and `rector.php` in the project root as shown in the [quick start](../README.md#quick-start), or let
[PHP Forge Scaffold](#scaffolded-files) create them.

## Composer scripts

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

Run `composer rector` before `composer ecs`, so the code Rector writes is formatted too.

## Scaffolded files

On PHP 8.3 or later, [PHP Forge Scaffold](https://github.com/php-forge/scaffold) creates `ecs.php`, `rector.php` and
`.styleci.yml`. Add this package to the root `composer.json`, after `php-forge/baseline` when the project uses it:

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

Later synchronizations keep the existing `ecs.php` and `rector.php`. To keep an existing `.styleci.yml`, add it to
`extra.scaffold.ignore` before the first `sync`.

Continue with [configuration](configuration.md) or the [agent skill installation](agents.md).

[Back to documentation](../README.md#documentation)
