<?php

declare(strict_types=1);

use app\core\ConfigParserYAML;
use app\core\Database;

const PROJECT_ROOT = __DIR__ . '/../';
chdir(PROJECT_ROOT);

require PROJECT_ROOT . '/vendor/autoload.php';

include __DIR__ . '/../migrations/AllMigrations.php';

$migrations = getMigrations();
echo sprintf("%s migrations found%s", count($migrations), PHP_EOL);

ConfigParserYAML::load();

$database = new Database(getenv("DB_DSN"), getenv("DB_USER"), getenv("DB_PASSWORD"));

$database->pdo->query("CREATE TABLE IF NOT EXISTS migrations (
    version INT PRIMARY KEY,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
");

$count = $database->pdo->query("SELECT COUNT(*) FROM migrations")->fetchColumn();
if ((int)$count === 0) {
    $database->pdo->query("INSERT INTO migrations (version) VALUES (-1);");
}


$maxver = $database->pdo->query("SELECT max(version) FROM migrations")->fetch(PDO::FETCH_NUM)[0];
echo sprintf("Current migration: %s%s", $maxver, PHP_EOL);

foreach ($migrations as $migration) {
    /** @var \app\core\Migration $migration */

    if ($migration->getVersion() <= $maxver) continue;
    $migration->setDatabase($database);
    echo sprintf("Applying migrations: %s%s", $migration->getVersion(), PHP_EOL);
    $migration->up();
}
