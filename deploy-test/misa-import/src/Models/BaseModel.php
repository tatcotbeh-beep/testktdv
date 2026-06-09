<?php

namespace MisaImport\Models;

use MisaImport\Core\Database;
use PDO;

abstract class BaseModel
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
    }
}
