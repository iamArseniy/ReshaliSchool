<?php

declare(strict_types=1);

use app\migrations\{Migration_3, Migration_4, Migration_5};

function getMigrations(): array
{
    return [new Migration_3(), new Migration_4(), new Migration_5()];
}