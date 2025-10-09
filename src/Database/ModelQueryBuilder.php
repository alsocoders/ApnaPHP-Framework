<?php

namespace ApnaPHP\Database;

use ApnaPHP\Database\QueryBuilder;

/**
 * Model Query Builder
 * 
 * Wraps QueryBuilder to return Model objects instead of arrays
 */
class ModelQueryBuilder
{
  private QueryBuilder $queryBuilder;
  private string $modelClass;

  public function __construct(DatabaseDriver $connection, string $table, string $modelClass)
  {
    $this->queryBuilder = new QueryBuilder($connection, $table);
    $this->modelClass = $modelClass;
  }

  /**
   * Execute query and get all results as model objects
   */
  public function get(): array
  {
    $results = $this->queryBuilder->get();
    $models = [];

    foreach ($results as $attributes) {
      $model = new $this->modelClass();
      $model->fillFromDatabase($attributes);
      $models[] = $model;
    }


    return $models;
  }

  /**
   * Execute query and get first result as model object
   */
  public function first(): ?object
  {
    $attributes = $this->queryBuilder->first();

    if ($attributes) {
      $model = new $this->modelClass();
      $model->fillFromDatabase($attributes);
      return $model;
    }

    return null;
  }

  /**
   * Execute query and get first result or throw exception
   */
  public function firstOrFail(): object
  {
    $result = $this->first();

    if ($result === null) {
      throw new \Exception('Model not found.');
    }

    return $result;
  }

  /**
   * Find model by ID
   */
  public function find(mixed $id): ?object
  {
    $model = new $this->modelClass();
    $primaryKey = $model->getPrimaryKey();

    // Create a fresh query builder for find operation
    $connection = $this->queryBuilder->getConnection();
    $table = $this->queryBuilder->getTable();
    $freshQueryBuilder = new QueryBuilder($connection, $table);
    $attributes = $freshQueryBuilder->where($primaryKey, $id)->first();

    if ($attributes) {
      $model = new $this->modelClass();
      $model->fillFromDatabase($attributes);
      return $model;
    }

    return null;
  }

  /**
   * Create new model instance
   */
  public function create(array $attributes): object
  {
    $model = new $this->modelClass($attributes);
    $model->save();
    return $model;
  }

  /**
   * Update or create model
   */
  public function updateOrCreate(array $search, array $attributes): object
  {
    $existing = null;
    $query = clone $this;

    foreach ($search as $key => $value) {
      $query = $query->where($key, $value);
    }

    $existingAttributes = $query->first();

    if ($existingAttributes) {
      // Create model object from attributes
      $model = new $this->modelClass();
      $model->fillFromDatabase($existingAttributes);
      $model->fill($attributes);
      $model->save();
      return $model;
    } else {
      return $this->create(array_merge($search, $attributes));
    }
  }

  /**
   * Add where condition (fluent)
   */
  public function where(string $column, mixed $operator, mixed $value = null): self
  {
    $this->queryBuilder->where($column, $operator, $value);
    return $this;
  }

  /**
   * Add OR where condition (fluent)
   */
  public function orWhere(string $column, mixed $operator, mixed $value = null): self
  {
    $this->queryBuilder->orWhere($column, $operator, $value);
    return $this;
  }

  /**
   * Add whereIn condition (fluent)
   */
  public function whereIn(string $column, array $values): self
  {
    $this->queryBuilder->whereIn($column, $values);
    return $this;
  }

  /**
   * Add whereNotIn condition (fluent)
   */
  public function whereNotIn(string $column, array $values): self
  {
    $this->queryBuilder->whereNotIn($column, $values);
    return $this;
  }

  /**
   * Add whereNull condition (fluent)
   */
  public function whereNull(string $column): self
  {
    $this->queryBuilder->whereNull($column);
    return $this;
  }

  /**
   * Add whereNotNull condition (fluent)
   */
  public function whereNotNull(string $column): self
  {
    $this->queryBuilder->whereNotNull($column);
    return $this;
  }

  /**
   * Add whereBetween condition (fluent)
   */
  public function whereBetween(string $column, mixed $first, mixed $second): self
  {
    $this->queryBuilder->whereBetween($column, $first, $second);
    return $this;
  }

  /**
   * Add whereLike condition (fluent)
   */
  public function whereLike(string $column, string $pattern): self
  {
    $this->queryBuilder->whereLike($column, $pattern);
    return $this;
  }

  /**
   * Add orderBy clause (fluent)
   */
  public function orderBy(string $column, string $direction = 'ASC'): self
  {
    $this->queryBuilder->orderBy($column, $direction);
    return $this;
  }

  /**
   * Add groupBy clause (fluent)
   */
  public function groupBy(string|array $columns): self
  {
    $this->queryBuilder->groupBy($columns);
    return $this;
  }

  /**
   * Add having clause (fluent)
   */
  public function having(string $column, mixed $operator, mixed $value = null): self
  {
    $this->queryBuilder->having($column, $operator, $value);
    return $this;
  }

  /**
   * Add limit clause (fluent)
   */
  public function limit(int $limit): self
  {
    $this->queryBuilder->limit($limit);
    return $this;
  }

  /**
   * Add offset clause (fluent)
   */
  public function offset(int $offset): self
  {
    $this->queryBuilder->offset($offset);
    return $this;
  }

  /**
   * Add select clause (fluent)
   */
  public function select(array|string $columns = ['*']): self
  {
    $this->queryBuilder->select($columns);
    return $this;
  }

  /**
   * Add join clause (fluent)
   */
  public function join(string $table, string $first, string $operator, string $second, string $type = 'INNER'): self
  {
    $this->queryBuilder->join($table, $first, $operator, $second, $type);
    return $this;
  }

  /**
   * Add left join clause (fluent)
   */
  public function leftJoin(string $table, string $first, string $operator, string $second): self
  {
    $this->queryBuilder->leftJoin($table, $first, $operator, $second);
    return $this;
  }

  /**
   * Add right join clause (fluent)
   */
  public function rightJoin(string $table, string $first, string $operator, string $second): self
  {
    $this->queryBuilder->rightJoin($table, $first, $operator, $second);
    return $this;
  }

  /**
   * Get count of records
   */
  public function count(): int
  {
    return $this->queryBuilder->count();
  }

  /**
   * Check if any records exist
   */
  public function exists(): bool
  {
    return $this->queryBuilder->exists();
  }

  /**
   * Get maximum value of a column
   */
  public function max(string $column): mixed
  {
    return $this->queryBuilder->max($column);
  }

  /**
   * Get minimum value of a column
   */
  public function min(string $column): mixed
  {
    return $this->queryBuilder->min($column);
  }

  /**
   * Get average value of a column
   */
  public function avg(string $column): mixed
  {
    return $this->queryBuilder->avg($column);
  }

  /**
   * Get sum of a column
   */
  public function sum(string $column): mixed
  {
    return $this->queryBuilder->sum($column);
  }

  /**
   * Pluck a single column from results
   */
  public function pluck(string $column, ?string $key = null): array
  {
    return $this->queryBuilder->pluck($column, $key);
  }

  /**
   * Get single value
   */
  public function value(string $column): mixed
  {
    return $this->queryBuilder->value($column);
  }

  /**
   * Insert data
   */
  public function insert(array $data): mixed
  {
    return $this->queryBuilder->insert($data);
  }

  /**
   * Update data
   */
  public function update(array $data): array|int
  {
    return $this->queryBuilder->update($data);
  }

  /**
   * Delete records
   */
  public function delete(): array|int
  {
    return $this->queryBuilder->delete();
  }

  /**
   * Get SQL query
   */
  public function toSql(): string
  {
    return $this->queryBuilder->toSql();
  }

  /**
   * Get bindings
   */
  public function getBindings(): array
  {
    return $this->queryBuilder->getBindings();
  }



  /**
   * Reset query builder
   */
  public function reset(): self
  {
    $this->queryBuilder->reset();
    return $this;
  }
}
