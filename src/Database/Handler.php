<?php

namespace ApnaPHP\Database;

use ApnaPHP\Database\Drivers\MySQL;
use ApnaPHP\Database\Drivers\PostgreSQL;
use ApnaPHP\Database\Drivers\MongoDB;
use ApnaPHP\Database\DatabaseDriver;
use ApnaPHP\Support\Helpers;

/**
 * ApnaPHP Database Handler
 * 
 * Manages database connections and provides unified interface
 * Supports MySQL, PostgreSQL, and MongoDB
 */
class Handler
{
  private array $config;
  private array $connections = [];
  private string $defaultConnection;
  private array $drivers = [];

  public function __construct(array $config)
  {
    $this->config = $config;
    $this->defaultConnection = $config['driver'] ?? 'mysql';
    $this->registerDrivers();
  }

  /**
   * Register available database drivers
   */
  private function registerDrivers(): void
  {
    $this->drivers = [
      'mysql' => MySQL::class,
      'mariadb' => MySQL::class, // MariaDB uses MySQL driver
      'postgresql' => PostgreSQL::class,
      'pgsql' => PostgreSQL::class, // Alias
      'mongodb' => MongoDB::class,
      'mongo' => MongoDB::class, // Alias
      'sqlite' => \ApnaPHP\Database\Drivers\SQLite::class,
    ];
  }

  /**
   * Get database connection
   */
  public function connection(string $name = null): DatabaseDriver
  {
    $name = $name ?: $this->defaultConnection;

    if (!isset($this->connections[$name])) {
      $this->connections[$name] = $this->createConnection($name);
    }

    return $this->connections[$name];
  }

  /**
   * Create new database connection
   */
  private function createConnection(string $name): DatabaseDriver
  {
    $driverClass = $this->drivers[$name] ?? null;

    if (!$driverClass) {
      throw new \InvalidArgumentException("Database driver '{$name}' not supported.");
    }

    $config = $this->getConnectionConfig($name);
    return new $driverClass($config);
  }

  /**
   * Get configuration for specific connection
   */
  private function getConnectionConfig(string $name): array
  {
    if ($name === $this->defaultConnection) {
      return $this->config;
    }

    // For multiple connections, you would load from config
    // For now, we'll use the default config
    return $this->config;
  }

  /**
   * Execute query on default connection
   */
  public function query(string $sql, array $bindings = []): mixed
  {
    return $this->connection()->query($sql, $bindings);
  }

  /**
   * Execute query and return first result
   */
  public function first(string $sql, array $bindings = []): ?array
  {
    return $this->connection()->first($sql, $bindings);
  }

  /**
   * Execute query and return all results
   */
  public function all(string $sql, array $bindings = []): array
  {
    return $this->connection()->all($sql, $bindings);
  }

  /**
   * Execute query and return single value
   */
  public function value(string $sql, array $bindings = []): mixed
  {
    return $this->connection()->value($sql, $bindings);
  }

  /**
   * Execute query and return count
   */
  public function count(string $sql, array $bindings = []): int
  {
    return $this->connection()->count($sql, $bindings);
  }

  /**
   * Begin database transaction
   */
  public function beginTransaction(): bool
  {
    return $this->connection()->beginTransaction();
  }

  /**
   * Commit database transaction
   */
  public function commit(): bool
  {
    return $this->connection()->commit();
  }

  /**
   * Rollback database transaction
   */
  public function rollback(): bool
  {
    return $this->connection()->rollback();
  }

  /**
   * Execute callback within transaction
   */
  public function transaction(callable $callback): mixed
  {
    $this->beginTransaction();

    try {
      $result = $callback($this);
      $this->commit();
      return $result;
    } catch (\Throwable $e) {
      $this->rollback();
      throw $e;
    }
  }

  /**
   * Get table builder
   * Works with all drivers (SQL and MongoDB)
   */
  public function table(string $table): QueryBuilder
  {
    return new QueryBuilder($this->connection(), $table);
  }

  /**
   * Get schema builder
   */
  public function schema(): SchemaBuilder
  {
    return new SchemaBuilder($this->connection());
  }

  /**
   * Check if connection is alive
   */
  public function isConnected(string $name = null): bool
  {
    try {
      $connection = $this->connection($name);
      return $connection->isConnected();
    } catch (\Throwable $e) {
      return false;
    }
  }

  /**
   * Disconnect from database
   */
  public function disconnect(string $name = null): void
  {
    if ($name) {
      unset($this->connections[$name]);
    } else {
      $this->connections = [];
    }
  }

  /**
   * Get all connections
   */
  public function getConnections(): array
  {
    return $this->connections;
  }

  /**
   * Get default connection name
   */
  public function getDefaultConnection(): string
  {
    return $this->defaultConnection;
  }

  /**
   * Set default connection
   */
  public function setDefaultConnection(string $name): void
  {
    $this->defaultConnection = $name;
  }

  /**
   * Get available drivers
   */
  public function getDrivers(): array
  {
    return array_keys($this->drivers);
  }

  /**
   * Register custom driver
   */
  public function registerDriver(string $name, string $driverClass): void
  {
    if (!is_subclass_of($driverClass, DatabaseDriver::class)) {
      throw new \InvalidArgumentException("Driver must extend DatabaseDriver class.");
    }

    $this->drivers[$name] = $driverClass;
  }

  /**
   * Check if current driver is SQL-based
   */
  public function isSqlDriver(): bool
  {
    $driver = $this->getDefaultConnection();
    return in_array($driver, ['mysql', 'mariadb', 'postgresql', 'pgsql', 'sqlite']);
  }

  /**
   * Check if current driver is MongoDB
   */
  public function isMongoDriver(): bool
  {
    $driver = $this->getDefaultConnection();
    return in_array($driver, ['mongodb', 'mongo']);
  }

  /**
   * Get collection (MongoDB alias for table)
   * Usage: $db->collection('users')->find(['status' => 'active'])
   */
  public function collection(string $name): mixed
  {
    $connection = $this->connection();

    if (!($connection instanceof \ApnaPHP\Database\Drivers\MongoDB)) {
      throw new \RuntimeException('collection() method is only available for MongoDB driver.');
    }

    return $connection->getDatabase()->selectCollection($name);
  }
}
