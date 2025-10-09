<?php

namespace ApnaPHP\Database;

use ApnaPHP\Database\DatabaseDriver;

/**
 * ApnaPHP Query Builder
 * 
 * Fluent query builder for database operations
 */
class QueryBuilder
{
  private \ApnaPHP\Database\DatabaseDriver $connection;
  private string $table;
  private array $select = ['*'];
  private array $where = [];
  private array $orderBy = [];
  private array $groupBy = [];
  private array $having = [];
  private int $limit = 0;
  private int $offset = 0;
  private array $joins = [];
  private array $bindings = [];
  private bool $isMongoDb = false;

  public function __construct(\ApnaPHP\Database\DatabaseDriver $connection, string $table)
  {
    $this->connection = $connection;
    $this->table = $table;
    $this->isMongoDb = $connection instanceof \ApnaPHP\Database\Drivers\MongoDB;
  }

  /**
   * Check if current driver is MongoDB
   */
  private function isMongoDb(): bool
  {
    return $this->isMongoDb;
  }

  /**
   * Get connection
   */
  public function getConnection(): \ApnaPHP\Database\DatabaseDriver
  {
    return $this->connection;
  }

  /**
   * Get table name
   */
  public function getTable(): string
  {
    return $this->table;
  }

  /**
   * Quote identifier based on database driver
   */
  private function quote(string $identifier): string
  {
    $driverClass = get_class($this->connection);

    // PostgreSQL uses double quotes
    if (strpos($driverClass, 'PostgreSQL') !== false) {
      return "\"{$identifier}\"";
    }

    // MySQL, MariaDB, SQLite use backticks
    return "`{$identifier}`";
  }

  /**
   * Select columns
   */
  public function select(array|string $columns = ['*']): self
  {
    $this->select = is_array($columns) ? $columns : [$columns];
    return $this;
  }

  /**
   * Add where condition
   */
  public function where(string $column, mixed $operator, mixed $value = null): self
  {
    if ($value === null) {
      $value = $operator;
      $operator = '=';
    }

    $this->where[] = [
      'column' => $column,
      'operator' => $operator,
      'value' => $value,
      'boolean' => 'AND'
    ];

    $this->bindings[] = $value;
    return $this;
  }

  /**
   * Add OR where condition
   */
  public function orWhere(string $column, mixed $operator, mixed $value = null): self
  {
    if ($value === null) {
      $value = $operator;
      $operator = '=';
    }

    $this->where[] = [
      'column' => $column,
      'operator' => $operator,
      'value' => $value,
      'boolean' => 'OR'
    ];

    $this->bindings[] = $value;
    return $this;
  }

  /**
   * Add where in condition
   */
  public function whereIn(string $column, array $values): self
  {
    $this->where[] = [
      'column' => $column,
      'operator' => 'IN',
      'value' => $values,
      'boolean' => 'AND'
    ];

    $this->bindings = array_merge($this->bindings, $values);
    return $this;
  }

  /**
   * Add where not in condition
   */
  public function whereNotIn(string $column, array $values): self
  {
    $this->where[] = [
      'column' => $column,
      'operator' => 'NOT IN',
      'value' => $values,
      'boolean' => 'AND'
    ];

    $this->bindings = array_merge($this->bindings, $values);
    return $this;
  }

  /**
   * Add where null condition
   */
  public function whereNull(string $column): self
  {
    $this->where[] = [
      'column' => $column,
      'operator' => 'IS NULL',
      'value' => null,
      'boolean' => 'AND'
    ];
    return $this;
  }

  /**
   * Add where not null condition
   */
  public function whereNotNull(string $column): self
  {
    $this->where[] = [
      'column' => $column,
      'operator' => 'IS NOT NULL',
      'value' => null,
      'boolean' => 'AND'
    ];
    return $this;
  }

  /**
   * Add where between condition
   */
  public function whereBetween(string $column, mixed $start, mixed $end): self
  {
    $this->where[] = [
      'column' => $column,
      'operator' => 'BETWEEN',
      'value' => [$start, $end],
      'boolean' => 'AND'
    ];

    $this->bindings[] = $start;
    $this->bindings[] = $end;
    return $this;
  }

  /**
   * Add where like condition
   */
  public function whereLike(string $column, string $value): self
  {
    $this->where[] = [
      'column' => $column,
      'operator' => 'LIKE',
      'value' => $value,
      'boolean' => 'AND'
    ];

    $this->bindings[] = $value;
    return $this;
  }

  /**
   * Add order by clause
   */
  public function orderBy(string $column, string $direction = 'ASC'): self
  {
    $this->orderBy[] = [
      'column' => $column,
      'direction' => strtoupper($direction)
    ];
    return $this;
  }

  /**
   * Add group by clause
   */
  public function groupBy(string|array $columns): self
  {
    $this->groupBy = array_merge($this->groupBy, is_array($columns) ? $columns : [$columns]);
    return $this;
  }

  /**
   * Add having clause
   */
  public function having(string $column, mixed $operator, mixed $value = null): self
  {
    if ($value === null) {
      $value = $operator;
      $operator = '=';
    }

    $this->having[] = [
      'column' => $column,
      'operator' => $operator,
      'value' => $value,
      'boolean' => 'AND'
    ];

    $this->bindings[] = $value;
    return $this;
  }

  /**
   * Add limit clause
   */
  public function limit(int $limit): self
  {
    $this->limit = $limit;
    return $this;
  }

  /**
   * Add offset clause
   */
  public function offset(int $offset): self
  {
    $this->offset = $offset;
    return $this;
  }

  /**
   * Add join clause
   */
  public function join(string $table, string $first, string $operator, string $second, string $type = 'INNER'): self
  {
    $this->joins[] = [
      'type' => $type,
      'table' => $table,
      'first' => $first,
      'operator' => $operator,
      'second' => $second
    ];
    return $this;
  }

  /**
   * Add left join clause
   */
  public function leftJoin(string $table, string $first, string $operator, string $second): self
  {
    return $this->join($table, $first, $operator, $second, 'LEFT');
  }

  /**
   * Add right join clause
   */
  public function rightJoin(string $table, string $first, string $operator, string $second): self
  {
    return $this->join($table, $first, $operator, $second, 'RIGHT');
  }

  /**
   * Get SQL query
   */
  public function toSql(): string
  {
    $quotedTable = $this->quote($this->table);
    $sql = "SELECT " . implode(', ', $this->select) . " FROM {$quotedTable}";

    // Add joins
    foreach ($this->joins as $join) {
      $sql .= " {$join['type']} JOIN " . $this->quote($join['table']) . " ON {$join['first']} {$join['operator']} {$join['second']}";
    }

    // Add where clauses
    if (!empty($this->where)) {
      $sql .= " WHERE " . $this->buildWhereClause();
    }

    // Add group by
    if (!empty($this->groupBy)) {
      $sql .= " GROUP BY " . implode(', ', $this->groupBy);
    }

    // Add having
    if (!empty($this->having)) {
      $sql .= " HAVING " . $this->buildHavingClause();
    }

    // Add order by
    if (!empty($this->orderBy)) {
      $orderByClause = [];
      foreach ($this->orderBy as $order) {
        $orderByClause[] = "{$order['column']} {$order['direction']}";
      }
      $sql .= " ORDER BY " . implode(', ', $orderByClause);
    }

    // Add limit
    if ($this->limit > 0) {
      $sql .= " LIMIT {$this->limit}";
    }

    // Add offset
    if ($this->offset > 0) {
      $sql .= " OFFSET {$this->offset}";
    }

    return $sql;
  }

  /**
   * Build where clause
   */
  private function buildWhereClause(): string
  {
    $clauses = [];

    foreach ($this->where as $index => $where) {
      $clause = '';

      if ($index > 0) {
        $clause .= " {$where['boolean']} ";
      }

      // Handle table.column notation properly
      $column = $where['column'];
      if (strpos($column, '.') !== false) {
        // Split table.column and quote each part separately
        [$table, $col] = explode('.', $column, 2);
        $quotedColumn = $this->quote($table) . '.' . $this->quote($col);
      } else {
        $quotedColumn = $this->quote($column);
      }
      $clause .= "{$quotedColumn} {$where['operator']} ";

      if ($where['operator'] === 'IN' || $where['operator'] === 'NOT IN') {
        $placeholders = str_repeat('?,', count($where['value']) - 1) . '?';
        $clause .= "({$placeholders})";
      } elseif ($where['operator'] === 'BETWEEN') {
        $clause .= "? AND ?";
      } elseif ($where['operator'] === 'IS NULL' || $where['operator'] === 'IS NOT NULL') {
        // No placeholder for NULL checks
      } else {
        $clause .= "?";
      }

      $clauses[] = $clause;
    }

    return implode('', $clauses);
  }

  /**
   * Build having clause
   */
  private function buildHavingClause(): string
  {
    $clauses = [];

    foreach ($this->having as $index => $having) {
      $clause = '';

      if ($index > 0) {
        $clause .= " {$having['boolean']} ";
      }

      // Handle table.column notation properly
      $column = $having['column'];
      if (strpos($column, '.') !== false) {
        // Split table.column and quote each part separately
        [$table, $col] = explode('.', $column, 2);
        $quotedColumn = $this->quote($table) . '.' . $this->quote($col);
      } else {
        $quotedColumn = $this->quote($column);
      }
      $clause .= "{$quotedColumn} {$having['operator']} ?";
      $clauses[] = $clause;
    }

    return implode('', $clauses);
  }

  /**
   * Execute query and get all results
   * Works for both SQL and MongoDB
   */
  public function get(): array
  {
    if ($this->isMongoDb()) {
      return $this->executeMongoQuery();
    }

    return $this->connection->all($this->toSql(), $this->bindings);
  }

  /**
   * Execute MongoDB query
   */
  private function executeMongoQuery(): array
  {
    // If joins are specified, use MongoDB aggregation pipeline
    if (!empty($this->joins)) {
      return $this->executeMongoAggregation();
    }

    $filter = $this->buildMongoFilter();
    $options = $this->buildMongoOptions();

    return $this->connection->all($this->table, $filter, $options);
  }

  /**
   * Execute MongoDB aggregation pipeline for joins
   */
  private function executeMongoAggregation(): array
  {
    $pipeline = [];

    // Start with main collection
    $pipeline[] = ['$match' => $this->buildMongoFilter()];

    // Add joins using $lookup
    foreach ($this->joins as $join) {
      $lookup = [
        '$lookup' => [
          'from' => $join['table'],
          'localField' => $this->extractFieldName($join['first']),
          'foreignField' => $this->extractFieldName($join['second']),
          'as' => $join['table'] . '_data'
        ]
      ];

      // For LEFT JOIN, add $match with $exists: false for null values
      if ($join['type'] === 'LEFT') {
        $pipeline[] = $lookup;
      } else {
        // For INNER JOIN, filter out documents with no matches
        $pipeline[] = $lookup;
        $pipeline[] = [
          '$match' => [
            $join['table'] . '_data' => ['$ne' => []]
          ]
        ];
      }
    }

    // Add projection to flatten the joined data
    if (!empty($this->joins)) {
      $projection = [];

      // Include all fields from main collection
      foreach ($this->select as $field) {
        if ($field !== '*' && !strpos($field, '.')) {
          $projection[$field] = 1;
        }
      }

      // Add joined fields
      foreach ($this->joins as $join) {
        $projection[$join['table'] . '_data'] = 1;
      }

      $pipeline[] = ['$project' => $projection];
    }

    // Add sort
    if (!empty($this->orderBy)) {
      $sort = [];
      foreach ($this->orderBy as $order) {
        $sort[$order['column']] = $order['direction'] === 'ASC' ? 1 : -1;
      }
      $pipeline[] = ['$sort' => $sort];
    }

    // Add limit
    if ($this->limit > 0) {
      $pipeline[] = ['$limit' => $this->limit];
    }

    // Add skip
    if ($this->offset > 0) {
      $pipeline[] = ['$skip' => $this->offset];
    }

    // Execute aggregation
    $connection = $this->connection;
    $collection = $connection->getConnection()->selectCollection($this->table);
    $cursor = $collection->aggregate($pipeline);

    $results = [];
    foreach ($cursor as $document) {
      $data = (array) $document;

      // Convert _id to id for consistency
      if (isset($data['_id'])) {
        $data['id'] = (string) $data['_id'];
        unset($data['_id']);
      }

      // Flatten joined data
      foreach ($this->joins as $join) {
        $joinKey = $join['table'] . '_data';
        if (isset($data[$joinKey])) {
          $joinedData = $data[$joinKey];
          if (is_array($joinedData) && count($joinedData) > 0) {
            // Take first match for simplicity (MongoDB can have multiple matches)
            $data[$join['table']] = $joinedData[0];
          } else {
            $data[$join['table']] = null;
          }
          unset($data[$joinKey]);
        }
      }

      $results[] = $data;
    }

    return $results;
  }

  /**
   * Extract field name from table.field notation
   */
  private function extractFieldName(string $field): string
  {
    if (strpos($field, '.') !== false) {
      return explode('.', $field)[1];
    }
    return $field;
  }

  /**
   * Build MongoDB filter from where clauses
   */
  private function buildMongoFilter(): array
  {
    if (empty($this->where)) {
      return [];
    }

    $filter = [];
    $orConditions = [];

    foreach ($this->where as $where) {
      $condition = $this->buildMongoCondition($where);

      if ($where['boolean'] === 'OR') {
        $orConditions[] = $condition;
      } else {
        $filter = array_merge($filter, $condition);
      }
    }

    // Handle OR conditions
    if (!empty($orConditions)) {
      if (!empty($filter)) {
        $orConditions[] = $filter;
        return ['$or' => $orConditions];
      } else {
        return ['$or' => $orConditions];
      }
    }

    return $filter;
  }

  /**
   * Build single MongoDB condition
   */
  private function buildMongoCondition(array $where): array
  {
    $column = $where['column'];
    $operator = $where['operator'];
    $value = $where['value'];

    // Convert 'id' to '_id' for MongoDB
    if ($column === 'id') {
      $column = '_id';
      // Convert to MongoDB ObjectId if needed
      if (is_string($value) && strlen($value) === 24 && ctype_xdigit($value)) {
        $value = new \MongoDB\BSON\ObjectId($value);
      } elseif (is_array($value) && isset($value['$oid'])) {
        $value = new \MongoDB\BSON\ObjectId($value['$oid']);
      }
    }

    return match ($operator) {
      '=' => [$column => $value],
      '!=' => [$column => ['$ne' => $value]],
      '>' => [$column => ['$gt' => $value]],
      '>=' => [$column => ['$gte' => $value]],
      '<' => [$column => ['$lt' => $value]],
      '<=' => [$column => ['$lte' => $value]],
      'LIKE' => [$column => ['$regex' => str_replace('%', '.*', $value)]],
      'NOT LIKE' => [$column => ['$not' => ['$regex' => str_replace('%', '.*', $value)]]],
      'IN' => [$column => ['$in' => $value]],
      'NOT IN' => [$column => ['$nin' => $value]],
      'BETWEEN' => [$column => ['$gte' => $value[0], '$lte' => $value[1]]],
      'IS NULL' => [$column => ['$exists' => false]],
      'IS NOT NULL' => [$column => ['$exists' => true]],
      default => [$column => $value]
    };
  }

  /**
   * Build MongoDB options (sort, limit, skip, projection)
   */
  private function buildMongoOptions(): array
  {
    $options = [];

    // Projection (select fields)
    if ($this->select !== ['*']) {
      $projection = [];
      foreach ($this->select as $field) {
        $projection[$field] = 1;
      }
      $options['projection'] = $projection;
    }

    // Sort (orderBy)
    if (!empty($this->orderBy)) {
      $sort = [];
      foreach ($this->orderBy as $order) {
        $sort[$order['column']] = $order['direction'] === 'ASC' ? 1 : -1;
      }
      $options['sort'] = $sort;
    }

    // Limit
    if ($this->limit > 0) {
      $options['limit'] = $this->limit;
    }

    // Skip (offset)
    if ($this->offset > 0) {
      $options['skip'] = $this->offset;
    }

    return $options;
  }

  /**
   * Execute query and get first result
   * Works for both SQL and MongoDB
   */
  public function first(): ?array
  {
    if ($this->isMongoDb()) {
      $filter = $this->buildMongoFilter();
      $options = $this->buildMongoOptions();
      return $this->connection->first($this->table, $filter, $options);
    }

    $this->limit(1);
    $results = $this->get();
    return $results[0] ?? null;
  }

  /**
   * Execute query and get first result or throw exception
   */
  public function firstOrFail(): array
  {
    $result = $this->first();

    if ($result === null) {
      throw new \Exception('Model not found.');
    }

    return $result;
  }

  /**
   * Execute query and get count
   * Works for both SQL and MongoDB
   */
  public function count(): int
  {
    if ($this->isMongoDb()) {
      $filter = $this->buildMongoFilter();
      return $this->connection->count($this->table, $filter);
    }

    $originalSelect = $this->select;
    $this->select = ['COUNT(*) as count'];
    $result = $this->first();
    $this->select = $originalSelect;
    return (int) ($result['count'] ?? 0);
  }

  /**
   * Check if any records exist
   */
  public function exists(): bool
  {
    return $this->count() > 0;
  }

  /**
   * Execute query and get single value
   */
  public function value(string $column): mixed
  {
    $originalSelect = $this->select;
    $this->select = [$column];
    $result = $this->first();
    $this->select = $originalSelect;
    return $result[$column] ?? null;
  }

  /**
   * Get maximum value of a column
   */
  public function max(string $column): mixed
  {
    if ($this->isMongoDb()) {
      $results = $this->orderBy($column, 'DESC')->limit(1)->get();
      return $results[0][$column] ?? null;
    }

    $originalSelect = $this->select;
    // Handle table.column notation properly
    if (strpos($column, '.') !== false) {
      [$table, $col] = explode('.', $column, 2);
      $quotedColumn = $this->quote($table) . '.' . $this->quote($col);
    } else {
      $quotedColumn = $this->quote($column);
    }
    $this->select = ["MAX({$quotedColumn}) as max_value"];
    $result = $this->first();
    $this->select = $originalSelect;
    return $result['max_value'] ?? null;
  }

  /**
   * Get minimum value of a column
   */
  public function min(string $column): mixed
  {
    if ($this->isMongoDb()) {
      $results = $this->orderBy($column, 'ASC')->limit(1)->get();
      return $results[0][$column] ?? null;
    }

    $originalSelect = $this->select;
    // Handle table.column notation properly
    if (strpos($column, '.') !== false) {
      [$table, $col] = explode('.', $column, 2);
      $quotedColumn = $this->quote($table) . '.' . $this->quote($col);
    } else {
      $quotedColumn = $this->quote($column);
    }
    $this->select = ["MIN({$quotedColumn}) as min_value"];
    $result = $this->first();
    $this->select = $originalSelect;
    return $result['min_value'] ?? null;
  }

  /**
   * Get average value of a column
   */
  public function avg(string $column): mixed
  {
    if ($this->isMongoDb()) {
      $results = $this->get();
      if (empty($results)) return null;
      $sum = array_sum(array_column($results, $column));
      return $sum / count($results);
    }

    $originalSelect = $this->select;
    // Handle table.column notation properly
    if (strpos($column, '.') !== false) {
      [$table, $col] = explode('.', $column, 2);
      $quotedColumn = $this->quote($table) . '.' . $this->quote($col);
    } else {
      $quotedColumn = $this->quote($column);
    }
    $this->select = ["AVG({$quotedColumn}) as avg_value"];
    $result = $this->first();
    $this->select = $originalSelect;
    return $result['avg_value'] ?? null;
  }

  /**
   * Get sum of a column
   */
  public function sum(string $column): mixed
  {
    if ($this->isMongoDb()) {
      $results = $this->get();
      return array_sum(array_column($results, $column));
    }

    $originalSelect = $this->select;
    // Handle table.column notation properly
    if (strpos($column, '.') !== false) {
      [$table, $col] = explode('.', $column, 2);
      $quotedColumn = $this->quote($table) . '.' . $this->quote($col);
    } else {
      $quotedColumn = $this->quote($column);
    }
    $this->select = ["SUM({$quotedColumn}) as sum_value"];
    $result = $this->first();
    $this->select = $originalSelect;
    return $result['sum_value'] ?? null;
  }

  /**
   * Pluck a single column from results
   */
  public function pluck(string $column, ?string $key = null): array
  {
    $results = $this->get();

    if ($key === null) {
      return array_column($results, $column);
    }

    $plucked = [];
    foreach ($results as $result) {
      $plucked[$result[$key]] = $result[$column];
    }
    return $plucked;
  }

  /**
   * Insert data
   * Works for both SQL and MongoDB
   */
  public function insert(array $data): mixed
  {
    if ($this->isMongoDb()) {
      /** @var \ApnaPHP\Database\Drivers\MongoDB $mongoConnection */
      $mongoConnection = $this->connection;
      return $mongoConnection->insert($this->table, $data);
    }

    $columns = array_keys($data);
    $values = array_values($data);
    $placeholders = str_repeat('?,', count($values) - 1) . '?';

    $quotedTable = $this->quote($this->table);
    $quotedColumns = array_map(fn($col) => $this->quote($col), $columns);
    $sql = "INSERT INTO {$quotedTable} (" . implode(', ', $quotedColumns) . ") VALUES ({$placeholders})";

    $this->connection->query($sql, $values);
    $lastId = $this->connection->lastInsertId();

    // Convert to integer if numeric
    if (is_numeric($lastId)) {
      $lastId = (int) $lastId;
    }

    return $lastId;
  }

  /**
   * Update data and return updated records
   * Works for both SQL and MongoDB
   * Returns: array of updated records or single record if limit(1)
   */
  public function update(array $data): array|int
  {
    if ($this->isMongoDb()) {
      /** @var \ApnaPHP\Database\Drivers\MongoDB $mongoConnection */
      $mongoConnection = $this->connection;
      $filter = $this->buildMongoFilter();
      $update = ['$set' => $data];
      return $mongoConnection->update($this->table, $filter, $update);
    }

    // First get the records that will be updated
    $recordsToUpdate = $this->get();

    if (empty($recordsToUpdate)) {
      return 0;
    }

    $setClause = [];
    $values = [];

    foreach ($data as $column => $value) {
      $setClause[] = $this->quote($column) . " = ?";
      $values[] = $value;
    }

    $sql = "UPDATE " . $this->quote($this->table) . " SET " . implode(', ', $setClause);

    if (!empty($this->where)) {
      $sql .= " WHERE " . $this->buildWhereClause();
      $values = array_merge($values, $this->bindings);
    }

    $result = $this->connection->query($sql, $values);

    if ($result === false) {
      return 0;
    }

    // Get updated records by fetching again with same conditions
    // Rebuild the query with original conditions
    $updatedRecords = [];
    foreach ($recordsToUpdate as $record) {
      $updatedRecord = array_merge($record, $data);
      $updatedRecords[] = $updatedRecord;
    }

    return $updatedRecords;
  }

  /**
   * Delete records and return deleted data
   * Works for both SQL and MongoDB
   * Returns: array of deleted records
   */
  public function delete(): array|int
  {
    // First get the records that will be deleted
    $recordsToDelete = $this->get();

    if (empty($recordsToDelete)) {
      return 0;
    }

    if ($this->isMongoDb()) {
      /** @var \ApnaPHP\Database\Drivers\MongoDB $mongoConnection */
      $mongoConnection = $this->connection;
      $filter = $this->buildMongoFilter();
      $result = $mongoConnection->delete($this->table, $filter);
      return $result > 0 ? $recordsToDelete : 0;
    }

    $sql = "DELETE FROM " . $this->quote($this->table);

    if (!empty($this->where)) {
      $sql .= " WHERE " . $this->buildWhereClause();
    }

    $result = $this->connection->query($sql, $this->bindings);

    if ($result === false) {
      return 0;
    }

    return $recordsToDelete;
  }

  /**
   * Get bindings
   */
  public function getBindings(): array
  {
    return $this->bindings;
  }

  /**
   * Reset query builder
   */
  public function reset(): self
  {
    $this->select = ['*'];
    $this->where = [];
    $this->orderBy = [];
    $this->groupBy = [];
    $this->having = [];
    $this->limit = 0;
    $this->offset = 0;
    $this->joins = [];
    $this->bindings = [];
    return $this;
  }
}
