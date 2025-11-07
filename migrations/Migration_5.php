<?php

declare(strict_types=1);

namespace app\migrations;

use app\core\Migration;

class Migration_5 extends Migration
{
    public function getVersion(): int
    {
        return 5;
    }

    public function up(): void
    {
        $this->database->pdo->query("
            ALTER TABLE public.\"clients\"
            ADD COLUMN IF NOT EXISTS role VARCHAR(50) DEFAULT 'user';
        ");

        parent::up();
    }
}
