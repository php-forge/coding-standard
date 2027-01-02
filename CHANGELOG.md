# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 0.5.4 Under development

## 0.5.3 January 2, 2027

- fix: write the element of a one-element array on its own lines when it spans several, so `[[1, 2]]` is not kept together.

## 0.5.2 January 2, 2027

- fix: keep the arrays of an attribute, such as `#[TestWith(['a', 'b'])]`, as they are written in `ArrayLayoutFixer`.

## 0.5.1 January 1, 2027

- fix: keep the arrays that are a branch of a ternary as they are written in `ArrayLayoutFixer`.

## 0.5.0 January 1, 2027

- feat!: add `ArrayLayoutFixer` and `MultilineAssertionFixer`, which lay out arrays and PHPUnit assertions by their size.
- feat: add support for dynamic function and method calls in ArrayLayoutFixerProvider tests.

## 0.4.2 December 28, 2026

- fix: skip `FixParamNameTypoFixer`, which renamed the `@param` of a property hook after a parameter of the next function.

## 0.4.1 December 28, 2026

- fix: keep the blank line between class imports and `use function` or `use const` imports after a grouped `use` statement.

## 0.4.0 December 28, 2026

- docs: standardize README documentation links and AI assistance.
- docs: add the Facebook link to the `README.md` social section.
- feat: separate PHPDoc groups, normalize inline `@var` spacing and add blank lines before `return`, `throw` and `try` in shared ECS rules.
- feat!: share ECS and Rector profiles through `Linter`, detect the PHP target from `composer.json` and scaffold a shared `.styleci.yml`.

## 0.3.5 November 12, 2026

- chore: standardize package guidance, skill discovery, configuration checks and security reporting.
- chore: align AI assistance guidance and add OpenSSF Scorecard publishing and its dynamic badge.

## 0.3.4 September 07, 2026

- fix: support ECS `13.3.2+` with the native PER-CS set and explicit PHP `8.1-8.4` migration rules instead of the removed `withPhpCsFixerSets()` arguments.

## 0.3.3 July 05, 2026

- ci: replace Super-Linter with reusable quality and security workflows, pin reusable ECS workflow, group Dependabot updates, and refresh linter and Gitleaks configs.

## 0.3.2 May 22, 2026

- chore: update `.gitleaks.toml` configuration and `scaffold-lock.json` version.
- chore: update PHP version requirement to `8.1` in `README.md` and `composer.json`.

## 0.3.1 May 06, 2026

- chore: skip `HeredocIndentationFixer` class to preserve heredoc alignment.

## 0.3.0 May 05, 2026

- feat!: ship `ecs.php` and `rector.php` wrappers from `src/config/` via `scaffold.json`; metadata moves to `php-forge/baseline`.
- chore: remove unused `.ecrc` file and update `composer.json` and `scaffold-lock.json` for consistency.

## 0.2.0 May 04, 2026

- docs: add social media badge for following on X in `README.md`.
- feat!: convert into `yii2-extensions/scaffold` provider; centralize ECS, Rector, metadata and super-linter standards under `src/`.
- docs: Adjust logo size in `README.md` for better visibility.

## 0.1.0 January 24, 2026

- feat: add shared configuration files under `config/` for Composer-based reuse.
- docs: update quality code section with `Super-Linter` and `StyleCI` badges.
