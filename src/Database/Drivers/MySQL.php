<?php

namespace ApnaPHP\Database\Drivers;

use ApnaPHP\Database\DatabaseDriver;
use PDO;
use PDOException;

/**
 * ApnaPHP MySQL Driver
 * 
 * MySQL database driver using PDO
 */
class MySQL extends DatabaseDriver
{
  private ?PDO $pdo = null;

  /**
   * Connect to MySQL database
   */
  public function connect(): bool
  {
    try {
      $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $this->config['host'],
        $this->config['port'],
        $this->config['database'],
        $this->config['charset']
      );

      $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$this->config['charset']}"
      ];

      $this->pdo = new PDO(
        $dsn,
        $this->config['username'],
        $this->config['password'],
        $options
      );

      $this->connection = $this->pdo;
      $this->connected = true;

      return true;
    } catch (PDOException $e) {
      throw new \RuntimeException("MySQL connection failed: " . $e->getMessage());
    }
  }

  /**
   * Disconnect from MySQL database
   */
  public function disconnect(): bool
  {
    $this->pdo = null;
    $this->connection = null;
    $this->connected = false;
    return true;
  }

  /**
   * Check if connected
   */
  public function isConnected(): bool
  {
    try {
      if (!$this->connected || !$this->pdo) {
        return false;
      }
      $this->pdo->query('SELECT 1');
      return true;
    } catch (PDOException $e) {
      return false;
    }
  }

  /**
   * Execute query
   */
  public function query(string $sql, array $bindings = []): mixed
  {
    $this->ensureConnected();

    try {
      $stmt = $this->pdo->prepare($sql);
      $stmt->execute($bindings);
      return $stmt;
    } catch (PDOException $e) {
      throw new \RuntimeException("MySQL query failed: " . $e->getMessage());
    }
  }

  /**
   * Get first result
   */
  public function first(string $sql, array $bindings = []): ?array
  {
    $stmt = $this->query($sql, $bindings);
    $result = $stmt->fetch();
    return $result ?: null;
  }

  /**
   * Get all results
   */
  public function all(string $sql, array $bindings = []): array
  {
    $stmt = $this->query($sql, $bindings);
    return $stmt->fetchAll();
  }

  /**
   * Get single value
   */
  public function value(string $sql, array $bindings = []): mixed
  {
    $stmt = $this->query($sql, $bindings);
    $result = $stmt->fetchColumn();
    return $result !== false ? $result : null;
  }

  /**
   * Get count
   */
  public function count(string $sql, array $bindings = []): int
  {
    return (int) $this->value($sql, $bindings);
  }

  /**
   * Begin transaction
   */
  public function beginTransaction(): bool
  {
    $this->ensureConnected();
    return $this->pdo->beginTransaction();
  }

  /**
   * Commit transaction
   */
  public function commit(): bool
  {
    $this->ensureConnected();
    return $this->pdo->commit();
  }

  /**
   * Rollback transaction
   */
  public function rollback(): bool
  {
    $this->ensureConnected();
    return $this->pdo->rollback();
  }

  /**
   * Get last insert ID
   */
  public function lastInsertId(): mixed
  {
    $this->ensureConnected();

    // Use LAST_INSERT_ID() function for reliability
    $stmt = $this->pdo->query('SELECT LAST_INSERT_ID() as id');
    $result = $stmt->fetch();
    return $result['id'] ?? 0;
  }

  /**
   * Get affected rows
   */
  public function affectedRows(): int
  {
    $this->ensureConnected();
    $stmt = $this->pdo->query('SELECT ROW_COUNT()');
    return (int) $stmt->fetchColumn();
  }

  /**
   * Escape string
   */
  public function escape(string $string): string
  {
    $this->ensureConnected();
    return $this->pdo->quote($string);
  }

  /**
   * Ensure connection is established
   */
  private function ensureConnected(): void
  {
    if (!$this->isConnected()) {
      $this->connect();
    }
  }

  /**
   * Get table information
   */
  public function getTableInfo(string $table): array
  {
    $sql = "DESCRIBE `{$table}`";
    return $this->all($sql);
  }

  /**
   * Get table indexes
   */
  public function getTableIndexes(string $table): array
  {
    $sql = "SHOW INDEX FROM `{$table}`";
    return $this->all($sql);
  }

  /**
   * Check if table exists
   */
  public function tableExists(string $table): bool
  {
    $sql = "SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?";
    $result = $this->first($sql, [$table]);
    return ($result['count'] ?? 0) > 0;
  }

  /**
   * Get all tables in database
   */
  public function getAllTables(): array
  {
    $sql = "SHOW TABLES";
    $results = $this->all($sql);
    return array_map('current', $results);
  }

  /**
   * Get database version
   */
  public function getVersion(): string
  {
    $result = $this->first("SELECT VERSION() as version");
    return $result['version'] ?? 'Unknown';
  }
}
