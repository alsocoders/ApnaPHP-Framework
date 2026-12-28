---
title: Custom Database Drivers
description: Learn how to create custom database drivers for ApnaPHP.
prev: /docs/advanced/cli-commands
next: /docs/advanced/performance
---

# Custom Database Drivers

ApnaPHP supports multiple database drivers out of the box (MySQL, PostgreSQL, SQLite, MongoDB). You can also create custom drivers to support additional databases or custom data sources.

## Built-in Drivers

ApnaPHP includes these database drivers:

- **MySQL** - Most popular relational database
- **MariaDB** - MySQL fork with additional features
- **PostgreSQL** - Advanced open-source database
- **SQLite** - Lightweight file-based database
- **MongoDB** - NoSQL document database

## Creating a Custom Driver

### Driver Structure

All database drivers must implement the `DatabaseDriver` interface:

```php
<?php

namespace ApnaPHP\Database;

interface DatabaseDriver
{
    public function connect(array $config): void;
    public function disconnect(): void;
    public function query(string $sql, array $params = []): mixed;
    public function insert(string $table, array $data): int|string;
    public function update(string $table, array $data, array $where): int;
    public function delete(string $table, array $where): int;
    public function select(string $table, array $columns = ['*'], array $where = []): array;
    public function beginTransaction(): void;
    public function commit(): void;
    public function rollback(): void;
    public function lastInsertId(): int|string;
}
```

### Example: Redis Driver

Let's create a custom Redis driver for caching and simple key-value operations:

```php
<?php
// src/Database/Drivers/Redis.php

namespace ApnaPHP\Database\Drivers;

use ApnaPHP\Database\DatabaseDriver;
use Redis as RedisClient;

class Redis implements DatabaseDriver
{
    private ?RedisClient $connection = null;
    private array $config = [];

    public function connect(array $config): void
    {
        $this->config = $config;
        $this->connection = new RedisClient();

        $host = $config['host'] ?? 'localhost';
        $port = $config['port'] ?? 6379;
        $password = $config['password'] ?? null;
        $database = $config['database'] ?? 0;

        // Connect to Redis
        $this->connection->connect($host, $port);

        // Authenticate if password provided
        if ($password) {
            $this->connection->auth($password);
        }

        // Select database
        $this->connection->select($database);
    }

    public function disconnect(): void
    {
        if ($this->connection) {
            $this->connection->close();
            $this->connection = null;
        }
    }

    public function query(string $command, array $params = []): mixed
    {
        // Execute Redis command
        return $this->connection->rawCommand($command, ...$params);
    }

    public function insert(string $key, array $data): int|string
    {
        // Store data as JSON
        $value = json_encode($data);
        $this->connection->set($key, $value);
        return $key;
    }

    public function update(string $key, array $data, array $where = []): int
    {
        // Update existing key
        if ($this->connection->exists($key)) {
            $existing = json_decode($this->connection->get($key), true);
            $merged = array_merge($existing, $data);
            $this->connection->set($key, json_encode($merged));
            return 1;
        }
        return 0;
    }

    public function delete(string $key, array $where = []): int
    {
        return $this->connection->del($key);
    }

    public function select(string $pattern, array $columns = ['*'], array $where = []): array
    {
        // Get keys matching pattern
        $keys = $this->connection->keys($pattern);
        $results = [];

        foreach ($keys as $key) {
            $value = $this->connection->get($key);
            $results[] = json_decode($value, true);
        }

        return $results;
    }

    public function beginTransaction(): void
    {
        $this->connection->multi();
    }

    public function commit(): void
    {
        $this->connection->exec();
    }

    public function rollback(): void
    {
        $this->connection->discard();
    }

    public function lastInsertId(): int|string
    {
        return '';
    }

    // Redis-specific methods
    public function get(string $key): mixed
    {
        return $this->connection->get($key);
    }

    public function set(string $key, mixed $value, ?int $ttl = null): bool
    {
        if ($ttl) {
            return $this->connection->setex($key, $ttl, $value);
        }
        return $this->connection->set($key, $value);
    }

    public function exists(string $key): bool
    {
        return $this->connection->exists($key) > 0;
    }

    public function ttl(string $key): int
    {
        return $this->connection->ttl($key);
    }

    public function incr(string $key, int $by = 1): int
    {
        return $this->connection->incrBy($key, $by);
    }

    public function decr(string $key, int $by = 1): int
    {
        return $this->connection->decrBy($key, $by);
    }

    public function hSet(string $key, string $field, mixed $value): int
    {
        return $this->connection->hSet($key, $field, $value);
    }

    public function hGet(string $key, string $field): mixed
    {
        return $this->connection->hGet($key, $field);
    }

    public function hGetAll(string $key): array
    {
        return $this->connection->hGetAll($key);
    }
}
```

### Example: Cassandra Driver

Create a driver for Apache Cassandra:

```php
<?php
// src/Database/Drivers/Cassandra.php

namespace ApnaPHP\Database\Drivers;

use ApnaPHP\Database\DatabaseDriver;
use Cassandra as CassandraClient;

class Cassandra implements DatabaseDriver
{
    private ?CassandraClient\Session $session = null;
    private array $config = [];

    public function connect(array $config): void
    {
        $this->config = $config;

        $cluster = CassandraClient::cluster()
            ->withContactPoints($config['host'] ?? 'localhost')
            ->withPort($config['port'] ?? 9042);

        if (isset($config['username']) && isset($config['password'])) {
            $cluster->withCredentials($config['username'], $config['password']);
        }

        $this->session = $cluster->build()->connect($config['keyspace'] ?? 'default');
    }

    public function disconnect(): void
    {
        if ($this->session) {
            $this->session->close();
            $this->session = null;
        }
    }

    public function query(string $cql, array $params = []): mixed
    {
        $statement = new CassandraClient\SimpleStatement($cql);
        $options = new CassandraClient\ExecutionOptions(['arguments' => $params]);
        return $this->session->execute($statement, $options);
    }

    public function insert(string $table, array $data): int|string
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $cql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        
        $this->query($cql, array_values($data));
        return ''; // Cassandra doesn't have auto-increment
    }

    public function update(string $table, array $data, array $where): int
    {
        $sets = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            $sets[] = "{$key} = ?";
            $params[] = $value;
        }

        $whereClauses = [];
        foreach ($where as $key => $value) {
            $whereClauses[] = "{$key} = ?";
            $params[] = $value;
        }

        $cql = "UPDATE {$table} SET " . implode(', ', $sets) . 
               " WHERE " . implode(' AND ', $whereClauses);
        
        $this->query($cql, $params);
        return 1;
    }

    public function delete(string $table, array $where): int
    {
        $whereClauses = [];
        $params = [];
        
        foreach ($where as $key => $value) {
            $whereClauses[] = "{$key} = ?";
            $params[] = $value;
        }

        $cql = "DELETE FROM {$table} WHERE " . implode(' AND ', $whereClauses);
        $this->query($cql, $params);
        return 1;
    }

    public function select(string $table, array $columns = ['*'], array $where = []): array
    {
        $cols = implode(', ', $columns);
        $cql = "SELECT {$cols} FROM {$table}";
        $params = [];

        if (!empty($where)) {
            $whereClauses = [];
            foreach ($where as $key => $value) {
                $whereClauses[] = "{$key} = ?";
                $params[] = $value;
            }
            $cql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $result = $this->query($cql, $params);
        $rows = [];

        foreach ($result as $row) {
            $rows[] = (array) $row;
        }

        return $rows;
    }

    public function beginTransaction(): void
    {
        // Cassandra doesn't support transactions
        throw new \Exception('Cassandra does not support transactions');
    }

    public function commit(): void
    {
        // Not applicable for Cassandra
    }

    public function rollback(): void
    {
        // Not applicable for Cassandra
    }

    public function lastInsertId(): int|string
    {
        return '';
    }
}
```

## Registering Custom Drivers

### Add to Configuration

Register your custom driver in `config/database.php`:

```php
<?php

return [
    'default' => env('DB_DRIVER', 'mysql'),

    'connections' => [
        // Existing drivers
        'mysql' => [...],
        'postgresql' => [...],
        
        // Custom drivers
        'redis' => [
            'driver' => 'redis',
            'host' => env('REDIS_HOST', 'localhost'),
            'port' => env('REDIS_PORT', 6379),
            'password' => env('REDIS_PASSWORD', null),
            'database' => env('REDIS_DB', 0),
        ],

        'cassandra' => [
            'driver' => 'cassandra',
            'host' => env('CASSANDRA_HOST', 'localhost'),
            'port' => env('CASSANDRA_PORT', 9042),
            'keyspace' => env('CASSANDRA_KEYSPACE', 'default'),
            'username' => env('CASSANDRA_USERNAME', ''),
            'password' => env('CASSANDRA_PASSWORD', ''),
        ],
    ],

    // Register custom driver classes
    'drivers' => [
        'redis' => \ApnaPHP\Database\Drivers\Redis::class,
        'cassandra' => \ApnaPHP\Database\Drivers\Cassandra::class,
    ]
];
```

### Environment Configuration

Add to `.env`:

```env
# Redis Configuration
REDIS_HOST=localhost
REDIS_PORT=6379
REDIS_PASSWORD=
REDIS_DB=0

# Cassandra Configuration
CASSANDRA_HOST=localhost
CASSANDRA_PORT=9042
CASSANDRA_KEYSPACE=my_keyspace
CASSANDRA_USERNAME=
CASSANDRA_PASSWORD=
```

## Using Custom Drivers

### Switch Database Driver

```php
<?php

use ApnaPHP\Database\Handler;

// Use Redis driver
$redis = Handler::connection('redis');
$redis->set('user:1', json_encode(['name' => 'John']));
$user = json_decode($redis->get('user:1'), true);

// Use Cassandra driver
$cassandra = Handler::connection('cassandra');
$cassandra->insert('users', [
    'id' => uuid(),
    'name' => 'John Doe',
    'email' => 'john@example.com'
]);
```

### Multiple Connections

```php
<?php

// Primary database (MySQL)
$mysql = Handler::connection('mysql');
$users = $mysql->select('users', ['*']);

// Cache layer (Redis)
$redis = Handler::connection('redis');
$redis->set('users_cache', json_encode($users), 3600);

// Analytics database (Cassandra)
$cassandra = Handler::connection('cassandra');
$cassandra->insert('user_events', [
    'user_id' => 1,
    'event' => 'login',
    'timestamp' => time()
]);
```

## Advanced Driver Features

### Connection Pooling

```php
<?php

class CustomDriver implements DatabaseDriver
{
    private array $pool = [];
    private int $maxConnections = 10;

    public function connect(array $config): void
    {
        if (count($this->pool) < $this->maxConnections) {
            $connection = $this->createConnection($config);
            $this->pool[] = $connection;
        }
    }

    private function createConnection(array $config)
    {
        // Create new connection
        return new PDO(
            $this->buildDsn($config),
            $config['username'],
            $config['password']
        );
    }

    public function getConnection()
    {
        // Return available connection from pool
        return array_shift($this->pool);
    }

    public function releaseConnection($connection)
    {
        // Return connection to pool
        $this->pool[] = $connection;
    }
}
```

### Query Logging

```php
<?php

class CustomDriver implements DatabaseDriver
{
    private array $queryLog = [];
    private bool $enableLogging = true;

    public function query(string $sql, array $params = []): mixed
    {
        $startTime = microtime(true);
        
        // Execute query
        $result = $this->executeQuery($sql, $params);
        
        // Log query
        if ($this->enableLogging) {
            $this->queryLog[] = [
                'sql' => $sql,
                'params' => $params,
                'duration' => microtime(true) - $startTime,
                'timestamp' => date('Y-m-d H:i:s')
            ];
        }
        
        return $result;
    }

    public function getQueryLog(): array
    {
        return $this->queryLog;
    }

    public function enableQueryLog(bool $enable = true): void
    {
        $this->enableLogging = $enable;
    }
}
```

### Query Caching

```php
<?php

class CustomDriver implements DatabaseDriver
{
    private array $cache = [];
    private int $cacheTTL = 3600;

    public function select(string $table, array $columns = ['*'], array $where = []): array
    {
        $cacheKey = $this->getCacheKey($table, $columns, $where);
        
        // Check cache
        if (isset($this->cache[$cacheKey])) {
            $cached = $this->cache[$cacheKey];
            if (time() - $cached['time'] < $this->cacheTTL) {
                return $cached['data'];
            }
        }
        
        // Execute query
        $result = $this->executeSelect($table, $columns, $where);
        
        // Store in cache
        $this->cache[$cacheKey] = [
            'data' => $result,
            'time' => time()
        ];
        
        return $result;
    }

    private function getCacheKey(string $table, array $columns, array $where): string
    {
        return md5(serialize([$table, $columns, $where]));
    }

    public function clearCache(): void
    {
        $this->cache = [];
    }
}
```

## Testing Custom Drivers

### Unit Testing

```php
<?php
// tests/Database/RedisDriverTest.php

use PHPUnit\Framework\TestCase;
use ApnaPHP\Database\Drivers\Redis;

class RedisDriverTest extends TestCase
{
    private Redis $driver;

    protected function setUp(): void
    {
        $this->driver = new Redis();
        $this->driver->connect([
            'host' => 'localhost',
            'port' => 6379,
            'database' => 1 // Use test database
        ]);
    }

    protected function tearDown(): void
    {
        // Clean up test data
        $this->driver->query('FLUSHDB');
        $this->driver->disconnect();
    }

    public function testSetAndGet()
    {
        $key = 'test_key';
        $value = 'test_value';

        $this->driver->set($key, $value);
        $result = $this->driver->get($key);

        $this->assertEquals($value, $result);
    }

    public function testInsertAndSelect()
    {
        $data = ['name' => 'John', 'email' => 'john@example.com'];
        $key = $this->driver->insert('user:1', $data);

        $result = $this->driver->select('user:*');

        $this->assertCount(1, $result);
        $this->assertEquals('John', $result[0]['name']);
    }

    public function testUpdate()
    {
        $this->driver->insert('user:1', ['name' => 'John']);
        $updated = $this->driver->update('user:1', ['name' => 'Jane']);

        $this->assertEquals(1, $updated);
        
        $result = $this->driver->get('user:1');
        $data = json_decode($result, true);
        
        $this->assertEquals('Jane', $data['name']);
    }

    public function testDelete()
    {
        $this->driver->set('test_key', 'value');
        $deleted = $this->driver->delete('test_key');

        $this->assertEquals(1, $deleted);
        $this->assertFalse($this->driver->exists('test_key'));
    }
}
```

## Best Practices

### 1. Implement All Interface Methods

```php
// Good: Implement all required methods
class CustomDriver implements DatabaseDriver
{
    public function connect(array $config): void { /* ... */ }
    public function disconnect(): void { /* ... */ }
    public function query(string $sql, array $params = []): mixed { /* ... */ }
    // ... all other methods
}
```

### 2. Handle Errors Gracefully

```php
public function connect(array $config): void
{
    try {
        $this->connection = new CustomConnection($config);
    } catch (Exception $e) {
        throw new DatabaseException(
            "Failed to connect to database: " . $e->getMessage()
        );
    }
}
```

### 3. Support Transactions (if applicable)

```php
public function beginTransaction(): void
{
    if (!$this->supportsTransactions()) {
        throw new Exception('Driver does not support transactions');
    }
    
    $this->connection->beginTransaction();
}
```

### 4. Add Driver-Specific Methods

```php
// Add methods specific to your driver
public function flushCache(): void
{
    // Redis-specific method
    $this->connection->flushDB();
}

public function pub(string $channel, string $message): void
{
    // Publish to Redis pub/sub
    $this->connection->publish($channel, $message);
}
```

### 5. Document Your Driver

```php
/**
 * Custom Redis Driver for ApnaPHP
 * 
 * Provides Redis database support with caching and pub/sub features.
 * 
 * @package ApnaPHP\Database\Drivers
 * @author Your Name
 * @version 1.0.0
 * 
 * @example
 * $redis = Handler::connection('redis');
 * $redis->set('key', 'value', 3600);
 * $value = $redis->get('key');
 */
class Redis implements DatabaseDriver
{
    // ...
}
```

This comprehensive guide covers everything you need to create custom database drivers for ApnaPHP!
