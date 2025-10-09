<?php

namespace ApnaPHP\Database\Drivers;

use ApnaPHP\Database\DatabaseDriver;
use PDO;
use PDOException;

/**
 * ApnaPHP PostgreSQL Driver
 * 
 * PostgreSQL database driver using PDO
 */
class PostgreSQL extends DatabaseDriver
{
  private ?PDO $pdo = null;

  /**
   * Connect to PostgreSQL database
   */
  public function connect(): bool
  {
    try {
      $dsn = sprintf(
        'pgsql:host=%s;port=%d;dbname=%s',
        $this->config['host'],
        $this->config['port'],
        $this->config['database']
      );

      $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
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
      throw new \RuntimeException("PostgreSQL connection failed: " . $e->getMessage());
    }
  }

  /**
   * Disconnect from PostgreSQL database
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
      throw new \RuntimeException("PostgreSQL query failed: " . $e->getMessage());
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
    return $this->pdo->lastInsertId();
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
    $sql = "
            SELECT 
                column_name,
                data_type,
                is_nullable,
                column_default
            FROM information_schema.columns 
            WHERE table_name = ?
            ORDER BY ordinal_position
        ";
    return $this->all($sql, [$table]);
  }

  /**
   * Get table indexes
   */
  public function getTableIndexes(string $table): array
  {
    $sql = "
            SELECT 
                indexname,
                indexdef
            FROM pg_indexes 
            WHERE tablename = ?
        ";
    return $this->all($sql, [$table]);
  }

  /**
   * Check if table exists
   */
  public function tableExists(string $table): bool
  {
    $sql = "
            SELECT EXISTS (
                SELECT FROM information_schema.tables 
                WHERE table_name = ?
            )
        ";
    $result = $this->first($sql, [$table]);
    return $result['exists'] ?? false;
  }

  /**
   * Get all tables in database
   */
  public function getAllTables(): array
  {
    $sql = "
            SELECT table_name 
            FROM information_schema.tables 
            WHERE table_schema = 'public' 
            AND table_type = 'BASE TABLE'
            ORDER BY table_name
        ";
    $results = $this->all($sql);
    return array_column($results, 'table_name');
  }

  /**
   * Get database version
   */
  public function getVersion(): string
  {
    $result = $this->first("SELECT version()");
    return $result['version'] ?? 'Unknown';
  }
}
