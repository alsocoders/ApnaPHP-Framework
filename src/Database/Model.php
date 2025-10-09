<?php

namespace ApnaPHP\Database;

use ApnaPHP\Support\Helpers;

/**
 * ApnaPHP Model
 * 
 * Base model class with schema definition and CRUD operations
 * Inspired by Laravel Eloquent and Mongoose
 * 
 * Schema format (Pipe-separated):
 * protected array $schema = [
 *   'name' => 'required|type:string|length:255',
 *   'email' => 'required|unique|type:string|length:255',
 *   'phone' => 'required|unique|type:string|length:20|min:10|max:15',
 *   'age' => 'type:integer|min:18|max:120|default:18',
 *   'bio' => 'nullable|type:text|max:1000',
 *   'price' => 'required|type:decimal|precision:10|scale:2|min:0|default:0.00',
 *   'status' => 'type:string|in:active,inactive,pending|default:active',
 *   'role' => 'type:string|in:admin,user,guest|default:user',
 *   'published_at' => 'nullable|type:datetime',
 * ];
 * 
 * Available rules:
 * - required: NOT NULL
 * - nullable: NULL (default if not required)
 * - type:xxx: Column type (string, text, integer, boolean, decimal, float, date, datetime, timestamp, json, uuid, longtext)
 * - length:xxx: VARCHAR length (default 255)
 * - min:xxx: Minimum value/length constraint
 * - max:xxx: Maximum value/length constraint
 * - unique: UNIQUE constraint
 * - default:xxx: Default value
 * - precision:xxx: Decimal precision (for decimal/float)
 * - scale:xxx: Decimal scale (for decimal/float)
 * - unsigned: UNSIGNED (for integers)
 * - auto_increment: AUTO_INCREMENT (for primary keys)
 * - index: Add index on column
 * - comment:xxx: Add column comment
 */
abstract class Model implements \JsonSerializable
{
  protected string $table = '';
  protected string $primaryKey = 'id';
  protected array $schema = [];
  protected array $fillable = [];
  protected array $guarded = [];
  protected array $hidden = [];
  protected array $casts = [];
  protected array $attributes = [];
  protected array $original = [];
  protected bool $exists = false;
  protected bool $timestamps = true;
  protected bool $autoMigrate = false; // Enable auto-migration from schema
  protected string $createdAt = 'created_at';
  protected string $updatedAt = 'updated_at';
  protected static ?Handler $db = null;
  protected static array $booted = []; // Track booted models

  public function __construct(array $attributes = [])
  {
    $this->bootIfNotBooted();
    $this->fill($attributes);
    $this->original = $this->attributes;
  }

  /**
   * Boot model if not already booted
   */
  protected function bootIfNotBooted(): void
  {
    $class = static::class;
    if (!isset(static::$booted[$class])) {
      static::$booted[$class] = true;
      $this->boot();
    }
  }

  /**
   * Boot model (called once per model class)
   * Override this to add custom boot logic
   */
  protected function boot(): void
  {
    // Auto-migrate if enabled
    if ($this->autoMigrate && !empty($this->schema)) {
      $this->autoMigrateSchema();
    }
  }

  /**
   * Auto-migrate schema (Mongoose-style)
   * Creates or updates table based on schema definition
   */
  protected function autoMigrateSchema(): void
  {
    try {
      $db = static::getDatabase();
      $schemaBuilder = $db->schema();
      $tableName = $this->getTable();

      // Check if table exists
      if (!$schemaBuilder->hasTable($tableName)) {
        // Create table from schema
        $schemaBuilder->create($tableName, function ($table) {
          // Add ID column
          $table->id($this->primaryKey);

          // Add schema columns
          foreach ($this->schema as $field => $definition) {
            $this->addSchemaColumn($table, $field, $definition);
          }

          // Add timestamps if enabled
          if ($this->timestamps) {
            $table->timestamps();
          }
        });
      } else {
        // Table exists - check for schema changes and update
        $this->updateTableSchema($schemaBuilder, $tableName);
      }
    } catch (\Throwable $e) {
      // Silently fail - don't break application if migration fails
      // Re-throw in debug mode
      if (($_ENV['APP_DEBUG'] ?? false)) {
        throw $e;
      }
    }
  }

  /**
   * Update existing table schema
   * Adds new columns in correct position, removes deleted columns (if safe)
   */
  protected function updateTableSchema($schemaBuilder, string $tableName): void
  {
    // Get existing columns from database
    $db = static::getDatabase();
    $existingColumns = $db->connection()->getTableInfo($tableName);
    $existingColumnNames = [];
    $columnPositions = [];

    $position = 0;
    foreach ($existingColumns as $col) {
      $colName = $col['Field'] ?? $col['column_name'] ?? $col['name'] ?? '';
      if ($colName) {
        $existingColumnNames[] = $colName;
        $columnPositions[$colName] = $position++;
      }
    }

    // Add primary key and timestamps to exclude from checks
    $systemColumns = [$this->primaryKey];
    if ($this->timestamps) {
      $systemColumns[] = $this->createdAt;
      $systemColumns[] = $this->updatedAt;
    }

    // Check for new columns in schema
    $schemaColumns = array_keys($this->schema);
    $columnsToAdd = array_diff($schemaColumns, $existingColumnNames);

    // Add missing columns in order with AFTER clause
    if (!empty($columnsToAdd)) {
      $schemaKeys = array_keys($this->schema);

      foreach ($columnsToAdd as $field) {
        if (isset($this->schema[$field])) {
          // Find position in schema
          $schemaPosition = array_search($field, $schemaKeys);

          // Find previous column in schema that exists in table
          $afterColumn = null;
          for ($i = $schemaPosition - 1; $i >= 0; $i--) {
            if (in_array($schemaKeys[$i], $existingColumnNames)) {
              $afterColumn = $schemaKeys[$i];
              break;
            }
          }

          // Add column with position
          $this->addColumnWithPosition($schemaBuilder, $tableName, $field, $this->schema[$field], $afterColumn);
        }
      }
    }

    // Check for removed columns (columns in DB but not in schema)
    $columnsToRemove = array_diff($existingColumnNames, $schemaColumns, $systemColumns);

    // Remove columns that are no longer in schema (optional - can be risky)
    // Commented out by default to prevent data loss
    // if (!empty($columnsToRemove)) {
    //   $schemaBuilder->table($tableName, function ($table) use ($columnsToRemove) {
    //     foreach ($columnsToRemove as $field) {
    //       $table->dropColumn($field);
    //     }
    //   });
    // }
  }

  /**
   * Add column with correct position (MySQL AFTER clause)
   */
  protected function addColumnWithPosition($schemaBuilder, string $tableName, string $field, string $definition, ?string $afterColumn): void
  {
    // Parse definition to build column
    $rules = explode('|', $definition);
    $config = [];

    foreach ($rules as $rule) {
      if (str_contains($rule, ':')) {
        [$key, $value] = explode(':', $rule, 2);
        $config[trim($key)] = trim($value);
      } else {
        $config[trim($rule)] = true;
      }
    }

    $type = $config['type'] ?? 'string';
    $length = (int)($config['length'] ?? 255);

    // Build column definition SQL
    $columnType = match ($type) {
      'string' => "VARCHAR({$length})",
      'text' => 'TEXT',
      'longtext' => 'LONGTEXT',
      'integer', 'int' => 'INT',
      'bigint' => 'BIGINT',
      'boolean', 'bool' => 'TINYINT(1)',
      'decimal' => 'DECIMAL(' . ($config['precision'] ?? 8) . ',' . ($config['scale'] ?? 2) . ')',
      'float' => 'FLOAT(' . ($config['precision'] ?? 8) . ',' . ($config['scale'] ?? 2) . ')',
      'date' => 'DATE',
      'datetime' => 'DATETIME',
      'timestamp' => 'TIMESTAMP',
      'json' => 'JSON',
      'uuid' => 'CHAR(36)',
      default => 'VARCHAR(255)'
    };

    // Build modifiers
    $nullable = isset($config['nullable']) || !isset($config['required']) ? 'NULL' : 'NOT NULL';
    $default = isset($config['default']) ? "DEFAULT '" . $config['default'] . "'" : '';

    // Build position clause
    $positionClause = $afterColumn ? "AFTER `{$afterColumn}`" : 'FIRST';

    // Execute raw SQL for precise control
    $sql = "ALTER TABLE `{$tableName}` ADD COLUMN `{$field}` {$columnType} {$nullable} {$default} {$positionClause}";

    $db = static::getDatabase();
    $db->query($sql);
  }

  /**
   * Add column to table from schema definition
   * Format: 'required|length:255|type:string|unique|default:value'
   * 
   * @param mixed $table SchemaBuilder instance
   * @param string $field Column name
   * @param string $definition Schema definition
   * @param bool $isAlter Whether this is being added to existing table
   */
  protected function addSchemaColumn($table, string $field, string $definition, bool $isAlter = false): void
  {
    // Parse schema definition
    $rules = explode('|', $definition);
    $config = [];

    foreach ($rules as $rule) {
      if (str_contains($rule, ':')) {
        [$key, $value] = explode(':', $rule, 2);
        $config[trim($key)] = trim($value);
      } else {
        $config[trim($rule)] = true;
      }
    }

    $type = $config['type'] ?? 'string';
    $length = (int)($config['length'] ?? 255);

    // Create column based on type
    $column = match ($type) {
      'string' => $table->string($field, $length),
      'text' => $table->text($field),
      'longtext' => $table->longText($field),
      'integer', 'int' => $table->integer($field),
      'bigint' => $table->bigInteger($field),
      'boolean', 'bool' => $table->boolean($field),
      'decimal' => $table->decimal($field, (int)($config['precision'] ?? 8), (int)($config['scale'] ?? 2)),
      'float' => $table->float($field, (int)($config['precision'] ?? 8), (int)($config['scale'] ?? 2)),
      'date' => $table->date($field),
      'datetime' => $table->dateTime($field),
      'timestamp' => $table->timestamp($field),
      'json' => $table->json($field),
      'uuid' => $table->uuid($field),
      default => $table->string($field, 255)
    };

    // Apply modifiers
    if (isset($config['required']) && $config['required']) {
      // When altering table, make it nullable first to avoid errors
      if ($isAlter) {
        $column->nullable();
      } else {
        $column->notNull();
      }
    } elseif (isset($config['nullable']) && $config['nullable']) {
      $column->nullable();
    } else {
      $column->nullable();
    }

    if (isset($config['default'])) {
      $column->default($config['default']);
    }

    // Don't add unique constraint when altering existing table
    // User can add it manually later if needed
    if (isset($config['unique']) && $config['unique'] && !$isAlter) {
      $column->unique();
    }
  }

  /**
   * Set database handler
   */
  public static function setDatabase(Handler $db): void
  {
    static::$db = $db;
  }

  /**
   * Get database handler
   */
  protected static function getDatabase(): Handler
  {
    if (!static::$db) {
      // Try to get from global app instance
      if (isset($GLOBALS['app'])) {
        static::$db = $GLOBALS['app']->database();
      } else {
        throw new \RuntimeException('Database handler not set. Call Model::setDatabase() first.');
      }
    }
    return static::$db;
  }

  /**
   * Get table name
   */
  public function getTable(): string
  {
    return $this->table ?: $this->getTableNameFromClass();
  }

  /**
   * Get table name from class name
   */
  private function getTableNameFromClass(): string
  {
    $className = (new \ReflectionClass($this))->getShortName();
    return strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $className)) . 's';
  }

  /**
   * Get primary key
   */
  public function getPrimaryKey(): string
  {
    return $this->primaryKey;
  }

  /**
   * Get primary key value
   */
  public function getKey(): mixed
  {
    return $this->attributes[$this->primaryKey] ?? null;
  }

  /**
   * Set primary key value
   */
  public function setKey(mixed $value): void
  {
    $this->attributes[$this->primaryKey] = $value;
  }

  /**
   * Fill model with attributes
   */
  public function fill(array $attributes): self
  {
    foreach ($attributes as $key => $value) {
      if ($this->isFillable($key)) {
        $this->setAttribute($key, $value);
      }
    }
    return $this;
  }

  /**
   * Fill model from database (bypass fillable check)
   * Used internally when hydrating models from query results
   */
  public function fillFromDatabase(array $attributes): self
  {
    foreach ($attributes as $key => $value) {
      $this->attributes[$key] = $value;
    }
    $this->exists = true;
    $this->original = $this->attributes;
    return $this;
  }

  /**
   * Check if attribute is fillable
   */
  public function isFillable(string $key): bool
  {
    if (in_array($key, $this->guarded)) {
      return false;
    }

    if (empty($this->fillable)) {
      return true;
    }

    return in_array($key, $this->fillable);
  }

  /**
   * Set attribute value
   */
  public function setAttribute(string $key, mixed $value): self
  {
    // Check for mutator method (e.g., setPasswordAttribute)
    $mutator = 'set' . str_replace('_', '', ucwords($key, '_')) . 'Attribute';

    if (method_exists($this, $mutator)) {
      $this->$mutator($value);
      return $this;
    }

    // Apply casts
    if (isset($this->casts[$key])) {
      $value = $this->castAttribute($key, $value);
    }

    $this->attributes[$key] = $value;
    return $this;
  }

  /**
   * Get attribute value
   */
  public function getAttribute(string $key): mixed
  {
    if (array_key_exists($key, $this->attributes)) {
      $value = $this->attributes[$key];

      // Apply casts
      if (isset($this->casts[$key])) {
        return $this->castAttribute($key, $value);
      }

      return $value;
    }

    return null;
  }

  /**
   * Cast attribute value
   */
  protected function castAttribute(string $key, mixed $value): mixed
  {
    $cast = $this->casts[$key];

    switch ($cast) {
      case 'int':
      case 'integer':
        return (int) $value;

      case 'float':
      case 'double':
        return (float) $value;

      case 'bool':
      case 'boolean':
        return (bool) $value;

      case 'string':
        return (string) $value;

      case 'array':
      case 'json':
        return is_string($value) ? json_decode($value, true) : $value;

      case 'object':
        return is_string($value) ? json_decode($value) : $value;

      case 'date':
      case 'datetime':
        // Don't cast to DateTime object - keep as string for JSON serialization
        return is_object($value) ? $value->format('Y-m-d H:i:s') : $value;

      default:
        return $value;
    }
  }

  /**
   * Get all attributes
   */
  public function getAttributes(): array
  {
    return $this->attributes;
  }

  /**
   * Get visible attributes in schema order
   */
  public function toArray(): array
  {
    $orderedAttributes = [];

    // First, add primary key
    if (isset($this->attributes[$this->primaryKey])) {
      $orderedAttributes[$this->primaryKey] = $this->attributes[$this->primaryKey];
    }

    // Then add schema fields in order (excluding hidden fields)
    if (!empty($this->schema)) {
      foreach ($this->schema as $field => $definition) {
        if (isset($this->attributes[$field]) && !in_array($field, $this->hidden)) {
          $orderedAttributes[$field] = $this->attributes[$field];
        }
      }
    }

    // Add any remaining attributes not in schema (excluding hidden)
    foreach ($this->attributes as $key => $value) {
      if (!isset($orderedAttributes[$key]) && !in_array($key, $this->hidden)) {
        $orderedAttributes[$key] = $value;
      }
    }

    // Apply casts (but keep dates as strings for JSON)
    foreach ($this->casts as $key => $cast) {
      if (isset($orderedAttributes[$key])) {
        // For datetime casts, keep as string
        if (in_array($cast, ['date', 'datetime']) && is_string($orderedAttributes[$key])) {
          // Already string, keep as is
          continue;
        }
        $orderedAttributes[$key] = $this->castAttribute($key, $orderedAttributes[$key]);
      }
    }

    return $orderedAttributes;
  }

  /**
   * Convert to JSON
   */
  public function toJson(int $options = 0): string
  {
    return json_encode($this->toArray(), $options);
  }

  /**
   * Specify data which should be serialized to JSON
   * Implements JsonSerializable interface
   */
  public function jsonSerialize(): array
  {
    // Use toArray() to properly handle hidden fields and casts
    return $this->toArray();
  }

  /**
   * Save model to database
   */
  public function save(): bool
  {
    if ($this->exists) {
      return $this->update();
    } else {
      return $this->insert();
    }
  }

  /**
   * Insert model into database
   */
  protected function insert(): bool
  {
    $attributes = $this->getAttributes();

    // Don't include primary key if it's auto-increment
    if (isset($attributes[$this->primaryKey])) {
      unset($attributes[$this->primaryKey]);
    }

    // Add timestamps
    if ($this->timestamps) {
      $now = date('Y-m-d H:i:s');
      $attributes[$this->createdAt] = $now;
      $attributes[$this->updatedAt] = $now;
    }

    $db = static::getDatabase();
    $queryBuilder = $db->table($this->getTable());

    $id = $queryBuilder->insert($attributes);

    // Check if ID is valid (can be 0 or string "0" for some drivers)
    if ($id !== null && $id !== false) {
      // Directly set in attributes array
      $this->attributes[$this->primaryKey] = $id;

      if ($this->timestamps) {
        $this->attributes[$this->createdAt] = $attributes[$this->createdAt];
        $this->attributes[$this->updatedAt] = $attributes[$this->updatedAt];
      }

      $this->exists = true;
      $this->original = $this->attributes;

      return true;
    }

    return false;
  }

  /**
   * Update model in database
   */
  public function update(): bool
  {
    if (!$this->exists) {
      return false;
    }

    $attributes = $this->getAttributes();
    $original = $this->original;

    // Only update changed attributes
    $changes = array_diff_assoc($attributes, $original);

    if (empty($changes)) {
      return true;
    }

    // Add updated timestamp
    if ($this->timestamps) {
      $changes[$this->updatedAt] = date('Y-m-d H:i:s');
      $this->attributes[$this->updatedAt] = $changes[$this->updatedAt];
    }

    $db = static::getDatabase();
    $queryBuilder = $db->table($this->getTable());

    $result = $queryBuilder
      ->where($this->primaryKey, $this->getKey())
      ->update($changes);

    // Check if result is an array (updated records) or int (count)
    if (is_array($result) && !empty($result)) {
      // Merge updated data back into model
      if (count($result) === 1) {
        $this->attributes = array_merge($this->attributes, $result[0]);
      }
      $this->original = $this->attributes;
      return true;
    } elseif (is_int($result) && $result > 0) {
      $this->original = $this->attributes;
      return true;
    }

    return false;
  }

  /**
   * Delete model from database
   */
  public function delete(): bool
  {
    if (!$this->exists) {
      return false;
    }

    $db = static::getDatabase();
    $queryBuilder = $db->table($this->getTable());

    $result = $queryBuilder
      ->where($this->primaryKey, $this->getKey())
      ->delete();

    // Check if result is an array (deleted records) or int (count)
    if (is_array($result) && !empty($result)) {
      $this->exists = false;
      return true;
    } elseif (is_int($result) && $result > 0) {
      $this->exists = false;
      return true;
    }

    return false;
  }

  /**
   * Find model by primary key
   */
  public static function find(mixed $id): ?static
  {
    $db = static::getDatabase();
    $queryBuilder = $db->table((new static())->getTable());

    $attributes = $queryBuilder
      ->where((new static())->getPrimaryKey(), $id)
      ->first();

    if ($attributes) {
      $model = new static();
      $model->fillFromDatabase($attributes);
      return $model;
    }

    return null;
  }

  /**
   * Find all models
   */
  public static function all(): array
  {
    $db = static::getDatabase();
    $queryBuilder = $db->table((new static())->getTable());

    $results = $queryBuilder->get();
    $models = [];

    foreach ($results as $attributes) {
      $model = new static();
      $model->fillFromDatabase($attributes);
      $models[] = $model;
    }

    return $models;
  }

  /**
   * Create new model instance
   */
  public static function create(array $attributes): static
  {
    $model = new static($attributes);
    $model->save();
    return $model;
  }

  /**
   * Update or create model
   */
  public static function updateOrCreate(array $search, array $attributes): static
  {
    $db = static::getDatabase();
    $queryBuilder = $db->table((new static())->getTable());

    $existing = null;
    $query = $queryBuilder;
    foreach ($search as $key => $value) {
      $query = $query->where($key, $value);
    }
    $existing = $query->first();

    if ($existing) {
      $model = new static();
      $model->fillFromDatabase($existing);
      $model->fill($attributes);
      $model->save();
      return $model;
    } else {
      return static::create(array_merge($search, $attributes));
    }
  }

  /**
   * Get query builder for this model
   */
  public static function query(): ModelQueryBuilder
  {
    $db = static::getDatabase();
    $table = (new static())->getTable();
    return new ModelQueryBuilder($db->connection(), $table, static::class);
  }


  /**
   * Add where clause (static)
   * Usage: User::where('email', 'test@example.com')->first()
   */
  public static function where(string $column, mixed $operator, mixed $value = null): ModelQueryBuilder
  {
    return static::query()->where($column, $operator, $value);
  }

  /**
   * Find records where field is in array
   * Usage: User::whereIn('role', ['admin', 'moderator'])->get()
   */
  public static function whereIn(string $column, array $values): ModelQueryBuilder
  {
    return static::query()->whereIn($column, $values);
  }

  /**
   * Find records where field is between values
   * Usage: User::whereBetween('age', [18, 65])->get()
   */
  public static function whereBetween(string $column, array $values): ModelQueryBuilder
  {
    return static::query()->whereBetween($column, $values[0] ?? null, $values[1] ?? null);
  }

  /**
   * Find records where field is null
   * Usage: User::whereNull('deleted_at')->get()
   */
  public static function whereNull(string $column): ModelQueryBuilder
  {
    return static::query()->whereNull($column);
  }

  /**
   * Find records where field is not null
   * Usage: User::whereNotNull('email_verified_at')->get()
   */
  public static function whereNotNull(string $column): ModelQueryBuilder
  {
    return static::query()->whereNotNull($column);
  }

  /**
   * Find records where field matches pattern
   * Usage: User::whereLike('name', 'John%')->get()
   */
  public static function whereLike(string $column, string $pattern): ModelQueryBuilder
  {
    return static::query()->whereLike($column, $pattern);
  }

  /**
   * Order results
   * Usage: User::orderBy('created_at', 'DESC')->get()
   */
  public static function orderBy(string $column, string $direction = 'ASC'): ModelQueryBuilder
  {
    return static::query()->orderBy($column, $direction);
  }

  /**
   * Limit results
   * Usage: User::limit(10)->get()
   */
  public static function limit(int $limit): ModelQueryBuilder
  {
    return static::query()->limit($limit);
  }

  /**
   * Select specific columns
   * Usage: User::select(['id', 'name', 'email'])->get()
   */
  public static function select(array $columns): ModelQueryBuilder
  {
    return static::query()->select($columns);
  }

  /**
   * Get maximum value of a column
   * Usage: User::max('id')
   */
  public static function max(string $column): mixed
  {
    return static::query()->max($column);
  }

  /**
   * Get minimum value of a column
   * Usage: User::min('id')
   */
  public static function min(string $column): mixed
  {
    return static::query()->min($column);
  }

  /**
   * Get average value of a column
   * Usage: User::avg('age')
   */
  public static function avg(string $column): mixed
  {
    return static::query()->avg($column);
  }

  /**
   * Get sum of a column
   * Usage: User::sum('amount')
   */
  public static function sum(string $column): mixed
  {
    return static::query()->sum($column);
  }

  /**
   * Pluck a single column from results
   * Usage: User::pluck('email')
   */
  public static function pluck(string $column, ?string $key = null): array
  {
    return static::query()->pluck($column, $key);
  }

  /**
   * Get count of records
   */
  public static function count(): int
  {
    return static::query()->count();
  }

  /**
   * Get all records as model objects
   * Usage: User::where('status', 'active')->get()
   */
  public static function get(): array
  {
    // ModelQueryBuilder already returns model objects with fillFromDatabase
    return static::query()->get();
  }

  /**
   * Get first record
   */
  public static function first(): ?static
  {
    // ModelQueryBuilder already returns model object with fillFromDatabase
    return static::query()->first();
  }

  /**
   * Get last record
   */
  public static function last(): ?static
  {
    $model = static::query()
      ->orderBy((new static())->getPrimaryKey(), 'DESC')
      ->first();
    return $model;
  }

  /**
   * Check if model has been modified
   */
  public function isDirty(string $key = null): bool
  {
    if ($key) {
      return isset($this->attributes[$key]) &&
        $this->attributes[$key] !== ($this->original[$key] ?? null);
    }

    return $this->attributes !== $this->original;
  }

  /**
   * Get dirty attributes
   */
  public function getDirty(): array
  {
    $dirty = [];

    foreach ($this->attributes as $key => $value) {
      if ($this->isDirty($key)) {
        $dirty[$key] = $value;
      }
    }

    return $dirty;
  }

  /**
   * Refresh model from database
   */
  public function refresh(): bool
  {
    if (!$this->exists) {
      return false;
    }

    $fresh = static::find($this->getKey());

    if ($fresh) {
      $this->attributes = $fresh->attributes;
      $this->original = $fresh->original;
      return true;
    }

    return false;
  }

  /**
   * Magic method to get attributes
   */
  public function __get(string $key): mixed
  {
    return $this->getAttribute($key);
  }

  /**
   * Magic method to set attributes
   */
  public function __set(string $key, mixed $value): void
  {
    $this->setAttribute($key, $value);
  }

  /**
   * Magic method to check if attribute exists
   */
  public function __isset(string $key): bool
  {
    return isset($this->attributes[$key]);
  }

  /**
   * Magic method to unset attribute
   */
  public function __unset(string $key): void
  {
    unset($this->attributes[$key]);
  }

  /**
   * Convert to string
   */
  public function __toString(): string
  {
    return $this->toJson();
  }


  // ==========================================
  // Relationships (Mongoose/Eloquent-style)
  // ==========================================

  /**
   * Define a one-to-many relationship
   * 
   * @param string $related The related model class
   * @param string|null $foreignKey Foreign key on the related table
   * @param string|null $localKey Local key on this table
   * @return array Array of related models
   */
  protected function hasMany(string $related, ?string $foreignKey = null, ?string $localKey = null): array
  {
    $foreignKey = $foreignKey ?? $this->getForeignKey();
    $localKey = $localKey ?? $this->primaryKey;

    $instance = new $related();
    $results = $instance::query()
      ->where($foreignKey, $this->getAttribute($localKey))
      ->get();

    // Results are already model objects from ModelQueryBuilder
    return $results;
  }

  /**
   * Define a one-to-one relationship
   * 
   * @param string $related The related model class
   * @param string|null $foreignKey Foreign key on the related table
   * @param string|null $localKey Local key on this table
   * @return static|null Related model instance
   */
  protected function hasOne(string $related, ?string $foreignKey = null, ?string $localKey = null): ?static
  {
    $foreignKey = $foreignKey ?? $this->getForeignKey();
    $localKey = $localKey ?? $this->primaryKey;

    $instance = new $related();
    $model = $instance::query()
      ->where($foreignKey, $this->getAttribute($localKey))
      ->first();

    return $model;
  }

  /**
   * Define an inverse one-to-one or one-to-many relationship
   * 
   * @param string $related The related model class
   * @param string|null $foreignKey Foreign key on this table
   * @param string|null $ownerKey Owner key on the related table
   * @return static|null Related model instance
   */
  protected function belongsTo(string $related, ?string $foreignKey = null, ?string $ownerKey = null)
  {
    $instance = new $related();
    $foreignKey = $foreignKey ?? $instance->getForeignKey();
    $ownerKey = $ownerKey ?? $instance->getPrimaryKey();

    $model = $instance::query()
      ->where($ownerKey, $this->getAttribute($foreignKey))
      ->first();

    return $model;
  }

  /**
   * Define a many-to-many relationship
   * 
   * @param string $related The related model class
   * @param string|null $table Pivot table name
   * @param string|null $foreignPivotKey Foreign key on the pivot table
   * @param string|null $relatedPivotKey Related key on the pivot table
   * @return array Array of related models
   */
  protected function belongsToMany(
    string $related,
    ?string $table = null,
    ?string $foreignPivotKey = null,
    ?string $relatedPivotKey = null
  ): array {
    $instance = new $related();

    $table = $table ?? $this->getPivotTableName($instance);
    $foreignPivotKey = $foreignPivotKey ?? $this->getForeignKey();
    $relatedPivotKey = $relatedPivotKey ?? $instance->getForeignKey();

    $db = static::getDatabase();

    // Get related IDs from pivot table
    $pivotRecords = $db->table($table)
      ->where($foreignPivotKey, $this->getKey())
      ->get();

    if (empty($pivotRecords)) {
      return [];
    }

    $relatedIds = array_column($pivotRecords, $relatedPivotKey);

    // Get related models
    $results = $instance::query()
      ->whereIn($instance->getPrimaryKey(), $relatedIds)
      ->get();

    // Results are already model objects from ModelQueryBuilder
    return $results;
  }

  /**
   * Get the foreign key for this model
   */
  protected function getForeignKey(): string
  {
    return strtolower(class_basename($this)) . '_' . $this->primaryKey;
  }

  /**
   * Get pivot table name for many-to-many relationship
   */
  protected function getPivotTableName($related): string
  {
    $models = [
      strtolower(class_basename($this)),
      strtolower(class_basename($related))
    ];
    sort($models);
    return implode('_', $models);
  }

  // ==========================================
  // Query Scopes
  // ==========================================

  /**
   * Apply a scope to the query
   * 
   * Usage in child model:
   * public function scopeActive($query) {
   *   return $query->where('status', 'active');
   * }
   * 
   * Then use: Model::active()->get();
   */
  public static function __callStatic(string $method, array $parameters)
  {
    $instance = new static();

    // Check if scope method exists
    $scopeMethod = 'scope' . ucfirst($method);
    if (method_exists($instance, $scopeMethod)) {
      $query = static::query();
      return $instance->$scopeMethod($query, ...$parameters);
    }

    throw new \BadMethodCallException("Method {$method} does not exist on " . static::class);
  }
}
