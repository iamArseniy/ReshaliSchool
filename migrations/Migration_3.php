<?php

declare(strict_types=1);

namespace app\migrations;

use app\core\Migration;

class Migration_3 extends Migration
{
    public function getVersion(): int
    {
        return 3;
    }

    public function up(): void
    {
        $this->database->pdo->query("
            ALTER TABLE public.\"lesson\"
            ALTER COLUMN description TYPE TEXT;
        ");

        parent::up();
    }
}
