<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\ValueObject\PhpVersion;

/**
 * Applies the shared Rector rules and targets PHP `8.1` for migrations and generated syntax.
 */
return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/rector.php');

    $builder = RectorConfig::configure()
        ->withPhpSets(php81: true)
        ->withPhpVersion(PhpVersion::PHP_81);

    $builder($rectorConfig);
};
