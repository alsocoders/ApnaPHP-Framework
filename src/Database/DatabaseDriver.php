<?php

namespace ApnaPHP\Database;

/**
 * ApnaPHP Database Driver Interface
 * 
 * Base interface for all database drivers
 */
abstract class DatabaseDriver
{
  protected array $config;
  protected mixed $connection = null;
  protected bool $connected = false;

  public function __construct(array $config)
  {
    $this->config = $config;
  }

  /**
   * Connect to database
   */
  abstract public function connect(): bool;

  /**
   * Disconnect from database
   */
  abstract public function disconnect(): bool;

  /**
   * Check if connected
   */
  abstract public function isConnected(): bool;

  /**
   * Execute query
   */
  abstract public function query(string $sql, array $bindings = []): mixed;

  /**
   * Get first result
   */
  abstract public function first(string $sql, array $bindings = []): ?array;

  /**
   * Get all results
   */
  abstract public function all(string $sql, array $bindings = []): array;

  /**
   * Get single value
   */
  abstract public function value(string $sql, array $bindings = []): mixed;

  /**
   * Get count
   */
  abstract public function count(string $sql, array $bindings = []): int;

  /**
   * Begin transaction
   */
  abstract public function beginTransaction(): bool;

  /**
   * Commit transaction
   */
  abstract public function commit(): bool;

  /**
   * Rollback transaction
   */
  abstract public function rollback(): bool;

  /**
   * Get last insert ID
   */
  abstract public function lastInsertId(): mixed;

  /**
   * Get affected rows
   */
  abstract public function affectedRows(): int;

  /**
   * Escape string
   */
  abstract public function escape(string $string): string;

  /**
   * Get connection
   */
  public function getConnection(): mixed
  {
    return $this->connection;
  }

  /**
   * Get configuration
   */
  public function getConfig(): array
  {
    return $this->config;
  }

  /**
   * Set configuration
   */
  public function setConfig(array $config): void
  {
    $this->config = $config;
  }

  /**
   * Check if table exists
   */
  abstract public function tableExists(string $table): bool;

  /**
   * Get table information (columns)
   */
  abstract public function getTableInfo(string $table): array;

  /**
   * Get table indexes
   */
  abstract public function getTableIndexes(string $table): array;

  /**
   * Get all tables in database
   */
  abstract public function getAllTables(): array;

  /**
   * Destructor - ensure connection is closed
   */
  public function __destruct()
  {
    $this->disconnect();
  }
}
