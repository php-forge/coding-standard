<?php

declare(strict_types=1);

use PHPForge\CodingStandard\Linter;

return Linter::AUTO->rector(
    __DIR__,
    'scaffold',
    'ecs.php',
    'rector.php',
);
