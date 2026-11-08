<?php
declare(strict_types=1);
namespace AVClass\Core;
use PDO;
final class Database {
    private PDO $pdo;
    public function __construct(array $c) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $c['host'], $c['port'], $c['database'], $c['charset']);
        $this->pdo = new PDO($dsn, $c['username'], $c['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
    }
    public function pdo(): PDO { return $this->pdo; }
}
