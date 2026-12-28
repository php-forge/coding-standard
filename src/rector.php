<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\BooleanAnd\SimplifyEmptyArrayCheckRector;
use Rector\Config\Level\TypeDeclarationLevel;
use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\SetList;
use Rector\TypeDeclaration\Rector\Class_\TypedPropertyFromCreateMockAssignRector;

/**
 * Shared Rector rules without project paths or a PHP migration target.
 *
 * `PHPForge\CodingStandard\Linter` loads these rules through the versioned files (`rector-81.php` to `rector-84.php`),
 * which add the migration rules and syntax for one PHP version. Import this file directly only to apply the shared
 * rules without a PHP target.
 */
return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->parallel();
    $rectorConfig->importNames();
    $rectorConfig->sets([SetList::TYPE_DECLARATION]);

    if (in_array(TypedPropertyFromCreateMockAssignRector::class, TypeDeclarationLevel::RULES, true)) {
        $rectorConfig->skip([TypedPropertyFromCreateMockAssignRector::class]);
    }

    $rectorConfig->rules([SimplifyEmptyArrayCheckRector::class]);
};
