<?php

namespace ApnaPHP\Database\Drivers;

use ApnaPHP\Database\DatabaseDriver;
use MongoDB\Client;
use MongoDB\Driver\Exception\ConnectionException;

/**
 * ApnaPHP MongoDB Driver
 * 
 * MongoDB database driver using MongoDB PHP Library
 */
class MongoDB extends DatabaseDriver
{
  private ?Client $client = null;
  private ?\MongoDB\Database $database = null;

  /**
   * Connect to MongoDB database
   */
  public function connect(): bool
  {
    try {
      // Build URI based on authentication
      $hasAuth = !empty($this->config['username']) && !empty($this->config['password']);

      if ($hasAuth) {
        $uri = sprintf(
          'mongodb://%s:%s@%s:%d/%s',
          $this->config['username'],
          $this->config['password'],
          $this->config['host'],
          $this->config['port'],
          $this->config['database']
        );
      } else {
        // No authentication
        $uri = sprintf(
          'mongodb://%s:%d/%s',
          $this->config['host'],
          $this->config['port'],
          $this->config['database']
        );
      }

      $this->client = new Client($uri);
      $this->database = $this->client->selectDatabase($this->config['database']);

      $this->connection = $this->database;
      $this->connected = true;

      return true;
    } catch (ConnectionException $e) {
      throw new \RuntimeException("MongoDB connection failed: " . $e->getMessage());
    }
  }

  /**
   * Disconnect from MongoDB database
   */
  public function disconnect(): bool
  {
    $this->client = null;
    $this->database = null;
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
      if (!$this->connected || !$this->client) {
        return false;
      }
      $this->client->listDatabases();
      return true;
    } catch (ConnectionException $e) {
      return false;
    }
  }

  /**
   * Execute query (MongoDB uses collections, not SQL)
   */
  public function query(string $collection, array $filter = [], array $options = []): mixed
  {
    $this->ensureConnected();
    return $this->database->selectCollection($collection)->find($filter, $options);
  }

  /**
   * Get first result
   */
  public function first(string $collection, array $filter = [], array $options = []): ?array
  {
    $this->ensureConnected();
    $result = $this->database->selectCollection($collection)->findOne($filter, $options);

    if (!$result) {
      return null;
    }

    $data = (array) $result;

    // Convert _id to id for consistency
    if (isset($data['_id'])) {
      $data['id'] = (string) $data['_id'];
      unset($data['_id']);
    }

    return $data;
  }

  /**
   * Get all results
   */
  public function all(string $collection, array $filter = [], array $options = []): array
  {
    $this->ensureConnected();
    $cursor = $this->database->selectCollection($collection)->find($filter, $options);
    $results = [];

    foreach ($cursor as $document) {
      $data = (array) $document;

      // Convert _id to id for consistency
      if (isset($data['_id'])) {
        $data['id'] = (string) $data['_id'];
        unset($data['_id']);
      }

      $results[] = $data;
    }

    return $results;
  }

  /**
   * Get single value
   */
  public function value(string $collection, array $filter = [], string $field = null): mixed
  {
    $this->ensureConnected();
    $options = $field ? ['projection' => [$field => 1]] : [];
    $result = $this->first($collection, $filter, $options);

    if ($field && $result) {
      return $result[$field] ?? null;
    }

    return $result;
  }

  /**
   * Get count
   */
  public function count(string $collection, array $filter = []): int
  {
    $this->ensureConnected();
    return $this->database->selectCollection($collection)->countDocuments($filter);
  }

  /**
   * Begin transaction (MongoDB 4.0+)
   */
  public function beginTransaction(): bool
  {
    $this->ensureConnected();
    // MongoDB transactions are handled differently
    // This is a placeholder for compatibility
    return true;
  }

  /**
   * Commit transaction
   */
  public function commit(): bool
  {
    $this->ensureConnected();
    // MongoDB transactions are handled differently
    return true;
  }

  /**
   * Rollback transaction
   */
  public function rollback(): bool
  {
    $this->ensureConnected();
    // MongoDB transactions are handled differently
    return true;
  }

  /**
   * Get last insert ID
   */
  public function lastInsertId(): mixed
  {
    // MongoDB uses ObjectId, not auto-increment
    return null;
  }

  /**
   * Get affected rows
   */
  public function affectedRows(): int
  {
    // MongoDB doesn't have affected rows concept
    return 0;
  }

  /**
   * Escape string (MongoDB uses BSON, not SQL)
   */
  public function escape(string $string): string
  {
    // MongoDB doesn't need escaping like SQL
    return $string;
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
   * Insert document
   */
  public function insert(string $collection, array $document): mixed
  {
    $this->ensureConnected();
    $result = $this->database->selectCollection($collection)->insertOne($document);
    // Convert ObjectId to string for consistency
    return (string) $result->getInsertedId();
  }

  /**
   * Insert multiple documents
   */
  public function insertMany(string $collection, array $documents): array
  {
    $this->ensureConnected();
    $result = $this->database->selectCollection($collection)->insertMany($documents);
    return $result->getInsertedIds();
  }

  /**
   * Update document
   */
  public function update(string $collection, array $filter, array $update, array $options = []): int
  {
    $this->ensureConnected();
    $result = $this->database->selectCollection($collection)->updateOne($filter, $update, $options);
    return $result->getModifiedCount();
  }

  /**
   * Update multiple documents
   */
  public function updateMany(string $collection, array $filter, array $update, array $options = []): int
  {
    $this->ensureConnected();
    $result = $this->database->selectCollection($collection)->updateMany($filter, $update, $options);
    return $result->getModifiedCount();
  }

  /**
   * Delete document
   */
  public function delete(string $collection, array $filter): int
  {
    $this->ensureConnected();
    $result = $this->database->selectCollection($collection)->deleteOne($filter);
    return $result->getDeletedCount();
  }

  /**
   * Delete multiple documents
   */
  public function deleteMany(string $collection, array $filter): int
  {
    $this->ensureConnected();
    $result = $this->database->selectCollection($collection)->deleteMany($filter);
    return $result->getDeletedCount();
  }

  /**
   * Get collection info
   */
  public function getCollectionInfo(string $collection): array
  {
    $this->ensureConnected();
    $collections = $this->database->listCollections(['filter' => ['name' => $collection]]);
    $info = [];

    foreach ($collections as $coll) {
      $info[] = (array) $coll;
    }

    return $info;
  }

  /**
   * Check if collection exists
   */
  public function collectionExists(string $collection): bool
  {
    $this->ensureConnected();
    $collections = $this->database->listCollections(['filter' => ['name' => $collection]]);
    return count(iterator_to_array($collections)) > 0;
  }

  /**
   * Check if table exists (alias for collectionExists)
   */
  public function tableExists(string $table): bool
  {
    return $this->collectionExists($table);
  }

  /**
   * Get table information (collection schema - MongoDB is schemaless)
   */
  public function getTableInfo(string $table): array
  {
    $this->ensureConnected();
    // MongoDB is schemaless, return empty array
    // You could analyze documents to infer schema if needed
    return [];
  }

  /**
   * Get table indexes
   */
  public function getTableIndexes(string $table): array
  {
    $this->ensureConnected();
    $collection = $this->database->selectCollection($table);
    $indexes = iterator_to_array($collection->listIndexes());
    return array_map(function ($index) {
      return [
        'name' => $index['name'] ?? '',
        'key' => $index['key'] ?? [],
        'unique' => $index['unique'] ?? false,
      ];
    }, $indexes);
  }

  /**
   * Get all tables (collections) in database
   */
  public function getAllTables(): array
  {
    $this->ensureConnected();
    $collections = iterator_to_array($this->database->listCollections());
    return array_map(function ($collection) {
      return $collection->getName();
    }, $collections);
  }

  /**
   * Get database version
   */
  public function getVersion(): string
  {
    $this->ensureConnected();
    $result = $this->database->command(['buildInfo' => 1]);
    $buildInfo = ((array) $result)[0] ?? [];
    return $buildInfo['version'] ?? 'Unknown';
  }

  /**
   * Get database instance
   */
  public function getDatabase(): \MongoDB\Database
  {
    $this->ensureConnected();
    return $this->database;
  }

  /**
   * Get client instance
   */
  public function getClient(): Client
  {
    $this->ensureConnected();
    return $this->client;
  }
}
