<?php

declare(strict_types=1);

namespace PHPForge\CodingStandard;

use InvalidArgumentException;
use Rector\Config\RectorConfig;
use Rector\Configuration\RectorConfigBuilder;
use Symplify\EasyCodingStandard\Config\ECSConfig;
use Symplify\EasyCodingStandard\Configuration\ECSConfigBuilder;

use function array_unique;
use function array_values;
use function file_get_contents;
use function is_array;
use function is_dir;
use function is_file;
use function is_string;
use function json_decode;
use function preg_match_all;
use function version_compare;

/**
 * Builds the shared ECS and Rector configuration of a project for one PHP target.
 *
 * {@see self::AUTO} takes the target from the project's `composer.json`; the other cases pin it. Use the same case in
 * `ecs.php` and `rector.php`, even when running the tools on a newer PHP interpreter.
 *
 * Both builders include the project's existing `src` and `tests` directories. Pass additional paths relative to the
 * project root to include files such as `tally.php` without repeating those directories.
 *
 * Each call creates an independent builder. Local rules and exclusions apply after the shared profile.
 *
 * @see self::ecs()
 * @see self::rector()
 */
enum Linter: string
{
    /**
     * Targets the minimum PHP version that the project's `composer.json` requires.
     *
     * The minimum is the lowest version named in `require.php`: `>=8.1`, `^8.1 || ^8.3` and `>=8.1 <8.5` select
     * {@see self::PHP_81}. A minimum above PHP `8.4` selects {@see self::PHP_84}, the newest profile.
     */
    case AUTO = 'auto';

    /**
     * Targets PHP `8.1`, the oldest supported version, including the earlier migration rules.
     */
    case PHP_81 = '81';

    /**
     * Targets PHP `8.2` and updates deprecated variable interpolation in strings and heredocs.
     */
    case PHP_82 = '82';

    /**
     * Reuses the PHP `8.2` ECS migrations and enables PHP `8.3` Rector rules, including typed class constants.
     */
    case PHP_83 = '83';

    /**
     * Targets PHP `8.4`, including explicit nullable parameters and direct method calls on new instances.
     */
    case PHP_84 = '84';

    /**
     * Loads the shared coding rules and the ECS migrations for the PHP target of this case.
     *
     * Add project rules with `withRules()` and project exclusions with `withSkip()`. The shared rules and exclusions
     * remain in their own set.
     *
     * @param string $root Project root, normally `__DIR__` in `ecs.php`.
     * @param string ...$additionalPaths Extra files or directories relative to `$root`.
     *
     * @throws InvalidArgumentException if {@see self::AUTO} cannot read a supported PHP version from `composer.json`, a
     * path is empty or the project has no paths to check.
     *
     * @return ECSConfigBuilder New ECS builder with the shared profile and project paths.
     */
    public function ecs(string $root, string ...$additionalPaths): ECSConfigBuilder
    {
        return ECSConfig::configure()
            ->withSets([__DIR__ . '/ecs-' . $this->target($root)->value . '.php'])
            ->withPaths(self::paths($root, $additionalPaths));
    }

    /**
     * Loads the shared Rector rules and sets the target for migrations and generated syntax.
     *
     * Use the returned builder to register project rules or restrict a rule to specific paths.
     *
     * @param string $root Project root, normally `__DIR__` in `rector.php`.
     * @param string ...$additionalPaths Extra files or directories relative to `$root`.
     *
     * @throws InvalidArgumentException if {@see self::AUTO} cannot read a supported PHP version from `composer.json`, a
     * path is empty or the project has no paths to check.
     *
     * @return RectorConfigBuilder New Rector builder with the selected migrations and project paths.
     */
    public function rector(string $root, string ...$additionalPaths): RectorConfigBuilder
    {
        return RectorConfig::configure()
            ->withSets([__DIR__ . '/rector-' . $this->target($root)->value . '.php'])
            ->withPaths(self::paths($root, $additionalPaths));
    }

    /**
     * Selects the case for the minimum PHP version that the project's `composer.json` requires.
     *
     * @param string $root Project root that contains `composer.json`.
     *
     * @throws InvalidArgumentException if `composer.json` is missing, unreadable or invalid, declares no usable
     * `require.php` constraint, or requires a PHP version below `8.1`.
     *
     * @return self Case for the project's minimum PHP version; never {@see self::AUTO}.
     */
    private static function detect(string $root): self
    {
        $file = "{$root}/composer.json";

        if (is_file($file) === false) {
            throw new InvalidArgumentException(
                "Cannot select a PHP profile: \"{$file}\" does not exist.",
            );
        }

        $contents = file_get_contents($file);
        $composer = $contents === false ? null : json_decode($contents, true);

        if (is_array($composer) === false) {
            throw new InvalidArgumentException(
                "Cannot select a PHP profile: \"{$file}\" is not readable JSON.",
            );
        }

        $require = $composer['require'] ?? null;

        $constraint = is_array($require) ? ($require['php'] ?? null) : null;

        if (is_string($constraint) === false) {
            throw new InvalidArgumentException(
                "Cannot select a PHP profile: \"{$file}\" declares no \"require.php\" constraint.",
            );
        }

        preg_match_all(
            '/(\d+)(?:\.(\d+))?(?:\.\d+)*/',
            $constraint,
            $matches,
            PREG_SET_ORDER,
        );

        $minimum = null;

        foreach ($matches as $match) {
            $version = $match[1] . '.' . (($match[2] ?? '') === '' ? '0' : $match[2]);

            if ($minimum === null || version_compare($version, $minimum, '<')) {
                $minimum = $version;
            }
        }

        if ($minimum === null) {
            throw new InvalidArgumentException(
                "Cannot select a PHP profile: the constraint \"{$constraint}\" in \"{$file}\" names no PHP version.",
            );
        }

        $selected = null;

        foreach (self::cases() as $case) {
            if ($case === self::AUTO) {
                continue;
            }

            if (version_compare("{$case->value[0]}.{$case->value[1]}", $minimum, '<=')) {
                $selected = $case;
            }
        }

        if ($selected === null) {
            throw new InvalidArgumentException(
                "Cannot select a PHP profile: PHP {$minimum} from \"{$constraint}\" in \"{$file}\" is below 8.1, "
                . 'the oldest supported version.',
            );
        }

        return $selected;
    }

    /**
     * Resolves conventional directories and additional paths in declaration order, keeping the first occurrence.
     *
     * Explicit paths remain in the list so the selected tool can report missing files or resolve glob patterns.
     *
     * @param string $root Project root.
     * @param array<array-key, string> $additionalPaths Paths relative to the project root.
     *
     * @throws InvalidArgumentException if the root or an extra path is empty, or no paths were selected.
     *
     * @return non-empty-list<string> Paths to check.
     */
    private static function paths(string $root, array $additionalPaths): array
    {
        if ($root === '') {
            throw new InvalidArgumentException(
                'The project root cannot be empty.',
            );
        }

        $paths = [];

        foreach (['src', 'tests'] as $directory) {
            if (is_dir("{$root}/{$directory}")) {
                $paths[] = "{$root}/{$directory}";
            }
        }

        foreach ($additionalPaths as $path) {
            if ($path === '') {
                throw new InvalidArgumentException(
                    'An additional source path cannot be empty.',
                );
            }

            $paths[] = "{$root}/{$path}";
        }

        if ($paths === []) {
            throw new InvalidArgumentException(
                'Provide a source path when the project has no src or tests directory.',
            );
        }

        return array_values(array_unique($paths));
    }

    /**
     * Resolves {@see self::AUTO} from the project and returns any other case unchanged.
     *
     * @param string $root Project root.
     *
     * @throws InvalidArgumentException if {@see self::AUTO} cannot read a supported PHP version from `composer.json`.
     *
     * @return self Case that names a PHP version.
     */
    private function target(string $root): self
    {
        return $this === self::AUTO
            ? self::detect($root)
            : $this;
    }
}
