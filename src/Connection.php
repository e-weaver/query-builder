<?php

namespace Eweaver\QueryBuilder;

use PDO;
use RuntimeException;

class Connection
{
    protected static ?PDO $pdo = null;

    /**
     * Set the global PDO connection.
     */
    public static function setPdo(PDO $pdo): void
    {
        self::$pdo = $pdo;
    }

    /**
     * Get the active PDO connection.
     */
    public static function getPdo(): PDO
    {
        if (!self::$pdo) {
            throw new RuntimeException("No PDO connection configured. Please call Connection::setPdo() first.");
        }

        return self::$pdo;
    }
}
