<?php

declare(strict_types=1);

use Symplify\EasyCodingStandard\Config\ECSConfig;

/**
 * Applies the shared ECS rules and migrations up to PHP `8.4`.
 */
return ECSConfig::configure()->withSets(
    [
        __DIR__ . '/sets/base.php',
        __DIR__ . '/sets/php-84.php',
    ],
);
