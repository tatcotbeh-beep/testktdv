<?php

namespace MisaImport\Database;

use PDO;
use PDOException;
use RuntimeException;

class Migrator
{
    private string $migrationsPath;

    public function __construct(
        private PDO $pdo,
        ?string $migrationsPath = null
    ) {
        $this->migrationsPath = $migrationsPath
            ?? dirname(__DIR__, 2) . '/database/migrations';
    }

    public function run(): array
    {
        $this->ensureMigrationsTable();
        $applied = [];

        foreach ($this->getPendingMigrations() as $file) {
            $name = basename($file);
            $sql = trim((string) file_get_contents($file));

            if ($sql === '') {
                continue;
            }

            try {
                $this->pdo->exec($sql);
            } catch (PDOException $e) {
                if (!$this->isDuplicateSchemaError($e)) {
                    throw new RuntimeException("Migration {$name} failed: " . $e->getMessage(), 0, $e);
                }
            }

            $stmt = $this->pdo->prepare('INSERT INTO schema_migrations (migration) VALUES (?)');
            $stmt->execute([$name]);
            $applied[] = $name;
        }

        return $applied;
    }

    private function ensureMigrationsTable(): void
    {
        $this->pdo->exec(
            'CREATE TABLE IF NOT EXISTS schema_migrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                migration VARCHAR(255) NOT NULL UNIQUE,
                applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    /** @return list<string> */
    private function getPendingMigrations(): array
    {
        $stmt = $this->pdo->query('SELECT migration FROM schema_migrations');
        $done = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $files = glob($this->migrationsPath . '/*.sql') ?: [];
        sort($files);

        return array_values(array_filter(
            $files,
            static fn(string $file): bool => !in_array(basename($file), $done, true)
        ));
    }

    private function isDuplicateSchemaError(PDOException $e): bool
    {
        $message = $e->getMessage();
        return str_contains($message, 'Duplicate column')
            || str_contains($message, 'already exists')
            || $e->getCode() === '42S21';
    }
}
