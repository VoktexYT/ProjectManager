<?php

/**
 * @author Ubert Guertin
 */

class PdoWrapper {
    public function __construct(string $bd) {
        $host = 'localhost';
        $port = 3307;  // MariaDB avec Wamp server
        $charset = 'utf8mb4';
        // Data Source Name
        $dsn = "mysql:host=$host;port=$port;dbname=$bd;charset=$charset";

        $user = 'root';
        $pwd = '';

        $options = [
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC  // Les résultats seront sous forme de tableaux associatifs
        ];

        $this->pdo = new PDO($dsn, $user, $pwd, $options);
    }


    public function getPdo(): PDO {
        return $this->pdo;
    }


    public function safeExecute(string $sql, array $params = []): PDOStatement {
        try {
            $stmt = $this->pdo->prepare($sql);

            if (!$stmt->execute($params)) {
                throw new \InvalidArgumentException();
            }

            return $stmt;
        } catch (PDOException $e) {
            // Chained Exceptions for debug
            throw new \RuntimeException($e->getMessage(), 0, $e);
        }
    }

    private PDO $pdo;
}
