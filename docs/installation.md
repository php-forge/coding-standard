# Installation

## Requirements

- PHP 8.1 or later.
- Composer.

## Install the package

```bash
composer require --dev php-forge/coding-standard:^0.4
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

Use `composer rector-check` and `composer ecs-check` to preview changes. To apply them, run `composer rector`, then
`composer ecs` so newly generated code follows the shared formatting rules. Run both checks again.

## Scaffolded files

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

[PHP Forge Baseline](https://github.com/php-forge/baseline) provides development files such as `.editorconfig` and
`.gitignore`. You can use it independently of the coding standard.

Continue with [configuration](configuration.md) or the [agent skill installation](agents.md).

[Back to documentation](../README.md#documentation)
