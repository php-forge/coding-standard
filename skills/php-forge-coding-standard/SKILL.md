---
name: php-forge-coding-standard
description: Configure php-forge/coding-standard in a PHP project by writing or reviewing the root ECS and Rector wrappers for the project's minimum PHP version, its scaffolded templates and shared .styleci.yml, and verifying them with non-mutating runs. Use for this package rather than general ECS, Rector or StyleCI rule questions.
license: BSD-3-Clause
---

# Use php-forge/coding-standard

## Resolve the package

Inspect the installed package path, actual source and Composer metadata before choosing APIs. The current PHP constraint
is `>=8.1`. A lockfile or branch alias alone does not prove the installed files match it. Use local guides at that
revision; if a guide is excluded from the archive, consult the matching repository revision, not unverified current
documentation. Installing this skill does not install dependencies or authorize mutations.

## Package contracts

Choose the profile from the consumer's minimum supported PHP version. In version 0.4, return
`PHPForge\CodingStandard\Linter::AUTO->ecs(__DIR__)` from the root `ecs.php` and `Linter::AUTO->rector(__DIR__)` from
`rector.php`. `AUTO` reads `require.php` from the project's `composer.json`, takes the lowest version it names, uses
`PHP_84` for a higher minimum and throws below PHP 8.1 or without a usable constraint. Replace it with `PHP_81`,
`PHP_82`, `PHP_83` or `PHP_84` only when the tools must target a version the constraint does not describe.

Both builders include existing `src` and `tests` directories. Supply extra files or directories as additional arguments
relative to the project root. At least one path must be selected. Keep project-specific rules, paths and exclusions.
Group local ECS rules in one `withRules()` call and local skips in one `withSkip()` call. A second call replaces the
previous local list. Use `withPaths()` only to replace the path list.

For existing direct imports, `src/ecs-81.php` through `src/ecs-84.php` return ECS builders. The matching Rector files
return closures that receive `RectorConfig`. The base `src/ecs.php` and `src/rector.php` select no migration level. The
PHP 8.3 ECS profile includes the same migrations as PHP 8.2. Keep shared ECS rules in `src/sets/` and consumer
customizations in the root files. For older packages, check how their native builders load shared rules before adding a
local list.

The optional `scaffold.json` provider copies `scaffold/ecs.php` and `scaffold/rector.php` in `preserve` mode. Both
select the profile with `Linter::AUTO`. Keep existing wrappers and their explicit target. Check provider permissions and
preview `vendor/bin/scaffold sync --dry-run` before synchronizing. Leave consumer plugin permissions and automatic
synchronization settings unchanged unless requested.

The provider also ships `.styleci.yml` in `replace` mode. It uses the `none` preset with an explicit list: the part of
PER-CS 3.0 that StyleCI can express, parsed as PHP 8.4, plus additional checks. StyleCI has no PER preset, reads only
that file and has no per-file skips, so a skip in `ecs.php` does not reach a rule both tools apply, such as
`single_quote`; a project that needs one keeps its own `.styleci.yml` through `extra.scaffold.ignore`. Do not add a
`disabled` list, a preset, `heredoc_to_nowdoc`, `heredoc_indentation` or a fixer that rewrites `Type|null`. The shared
ECS rules follow PER-CS 3.0 except for `Type|null`. List this package after `php-forge/baseline`.

## Verify the task

Run non-mutating checks before applying any fixes. Verify the chosen target with the project's tests. Read
`composer.json` scripts before execution because fixers, installers and cleanup commands can mutate files. Use isolated
synthetic inputs for side-effecting behavior. Report the PHP version and missing dependencies.
