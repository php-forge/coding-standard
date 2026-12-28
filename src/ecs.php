<?php

declare(strict_types=1);

use Symplify\EasyCodingStandard\Config\ECSConfig;

/**
 * Shared ECS rules without a PHP migration target.
 */
return ECSConfig::configure()
    ->withSets([__DIR__ . '/sets/base.php']);
