<?php

declare(strict_types=1);

namespace EduTK\Config;

use PDO;
use PDOException;

/**
 * Simple database connection wrapper for PDO.
 *
 * Values can be overridden with environment variables:
 *  - DB_HOST
 *  - DB_NAME
 *  - DB_USER
 *  - DB_PASS
 */
final class Database
{
    private ?PDO $connection = null;

    public function getConnection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        $profiles = [
            'production' => [
                'host' => 'sql312.infinityfree.com', // update if InfinityFree assigns a different SQL host
                'name' => 'if0_40331492_edutk',
                'user' => 'if0_40331492',
                'pass' => 'Padang2025',
            ],
            'local' => [
                'host' => '127.0.0.1',
                'name' => 'edutk',
                'user' => 'root',
                'pass' => '',
            ],
        ];

        $environment = strtolower((string) getenv('APP_ENV'));
        if ($environment === '') {
            $hostName = strtolower($_SERVER['HTTP_HOST'] ?? '');
            $isLocalHost = $hostName === ''
                || str_starts_with($hostName, 'localhost')
                || str_starts_with($hostName, '127.0.0.1')
                || str_starts_with($hostName, '::1');
            $environment = $isLocalHost ? 'local' : 'production';
        }

        $defaults = $profiles[$environment] ?? $profiles['production'];

        $host = getenv('DB_HOST');
        if ($host === false || $host === '') {
            $host = $defaults['host'];
        }

        $name = getenv('DB_NAME');
        if ($name === false || $name === '') {
            $name = $defaults['name'];
        }

        $user = getenv('DB_USER');
        if ($user === false || $user === '') {
            $user = $defaults['user'];
        }

        $pass = getenv('DB_PASS');
        if ($pass === false || $pass === '') {
            $pass = $defaults['pass'];
        }

        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $name);

        try {
            $this->connection = new PDO(
                $dsn,
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $exception) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Database connection failed',
                'error' => $exception->getMessage(),
            ]);
            exit;
        }

        return $this->connection;
    }
}
