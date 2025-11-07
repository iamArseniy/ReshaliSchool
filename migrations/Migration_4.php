<?php

declare(strict_types=1);

namespace app\migrations;

use app\core\Migration;

class Migration_4 extends Migration
{
    public function getVersion(): int
    {
        return 4;
    }

    public function up(): void
    {
        $this->database->pdo->query("
            ALTER TABLE public.\"question\"
            DROP COLUMN IF EXISTS question_name;
        ");

        parent::up();
    }
}
