<?php

namespace ApnaPHP\Database\Drivers;

use ApnaPHP\Database\DatabaseDriver;
use PDO;
use PDOException;

/**
 * ApnaPHP SQLite Driver
 * 
 * SQLite database driver using PDO
 */
class SQLite extends DatabaseDriver
{
  private ?PDO $pdo = null;

  /**
   * Connect to SQLite database
   */
  public function connect(): bool
  {
    try {
      $database = $this->config['database'] ?? ':memory:';

      // Convert relative path to absolute if needed
      if ($database !== ':memory:' && !file_exists($database)) {
        // Check if it's a relative path
        if (!preg_match('/^[a-zA-Z]:\\\\/', $database) && !preg_match('/^\//', $database)) {
          // It's relative, make it absolute from ROOT_PATH
          if (defined('ROOT_PATH')) {
            $database = ROOT_PATH . DIRECTORY_SEPARATOR . $database;
          } else {
            // Fallback: calculate from vendor directory
            $projectRoot = dirname(dirname(dirname(dirname(__DIR__))));
            $database = $projectRoot . DIRECTORY_SEPARATOR . $database;
          }
        }

        // Create directory if it doesn't exist
        $dir = dirname($database);
        if (!is_dir($dir)) {
          mkdir($dir, 0755, true);
        }

        // Create empty file if it doesn't exist
        if (!file_exists($database)) {
          touch($database);
        }
      }

      $dsn = "sqlite:{$database}";

      $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
      ];

      $this->pdo = new PDO($dsn, null, null, $options);
      $this->connection = $this->pdo;
      $this->connected = true;

      // Enable foreign keys
      $this->pdo->exec('PRAGMA foreign_keys = ON');

      return true;
    } catch (PDOException $e) {
      throw new \RuntimeException("SQLite connection failed: " . $e->getMessage());
    }
  }

  /**
   * Disconnect from SQLite database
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
    try {
      if (!$this->connected) {
        $this->connect();
      }

      $stmt = $this->pdo->prepare($sql);
      $stmt->execute($bindings);

      return $stmt;
    } catch (PDOException $e) {
      throw new \RuntimeException("SQLite query failed: " . $e->getMessage() . " - SQL: {$sql}");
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
    return $stmt->fetchColumn();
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
    if (!$this->connected) {
      $this->connect();
    }
    return $this->pdo->beginTransaction();
  }

  /**
   * Commit transaction
   */
  public function commit(): bool
  {
    return $this->pdo->commit();
  }

  /**
   * Rollback transaction
   */
  public function rollback(): bool
  {
    return $this->pdo->rollBack();
  }

  /**
   * Get last insert ID
   */
  public function lastInsertId(): mixed
  {
    return $this->pdo->lastInsertId();
  }

  /**
   * Get affected rows
   */
  public function affectedRows(): int
  {
    return $this->pdo->lastInsertId();
  }

  /**
   * Escape string
   */
  public function escape(string $string): string
  {
    return $this->pdo->quote($string);
  }

  /**
   * Get table information
   */
  public function getTableInfo(string $table): array
  {
    $sql = "PRAGMA table_info(`{$table}`)";
    return $this->all($sql);
  }

  /**
   * Get table indexes
   */
  public function getTableIndexes(string $table): array
  {
    $sql = "PRAGMA index_list(`{$table}`)";
    return $this->all($sql);
  }

  /**
   * Check if table exists
   */
  public function tableExists(string $table): bool
  {
    $sql = "SELECT name FROM sqlite_master WHERE type='table' AND name=?";
    $result = $this->first($sql, [$table]);
    return !empty($result);
  }

  /**
   * Get all tables
   */
  public function getAllTables(): array
  {
    $sql = "SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name";
    return array_column($this->all($sql), 'name');
  }

  /**
   * Get PDO instance
   */
  public function getPdo(): PDO
  {
    if (!$this->connected) {
      $this->connect();
    }
    return $this->pdo;
  }
}
