<?php

namespace MisaImport\Core;

use PDO;

abstract class Controller
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    protected function view(string $name, array $data = [], ?string $layout = 'main'): void
    {
        View::render($name, $data, $layout);
    }

    protected function redirect(string $route, array $params = []): void
    {
        header('Location: ' . Application::url($route, $params));
        exit;
    }

    protected function currentBatchId(): int
    {
        return (int) ($_SESSION['current_batch_id'] ?? 0);
    }

    protected function setCurrentBatchId(int $batchId): void
    {
        $_SESSION['current_batch_id'] = $batchId;
    }

    protected function clearCurrentBatchId(): void
    {
        unset($_SESSION['current_batch_id']);
    }
}
