<?php

namespace ApnaPHP\Database;

use ApnaPHP\Database\DatabaseDriver;

/**
 * ApnaPHP Schema Builder
 * 
 * Database schema management and migrations
 */
class SchemaBuilder
{
  private \ApnaPHP\Database\DatabaseDriver $connection;
  private array $columns = [];
  private array $indexes = [];
  private array $foreignKeys = [];
  private string $tableName = '';
  private string $action = 'create';

  public function __construct(\ApnaPHP\Database\DatabaseDriver $connection)
  {
    $this->connection = $connection;
  }

  /**
   * Get quote character based on driver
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
   * Create a new table
   */
  public function create(string $table, callable $callback): void
  {
    $this->tableName = $table;
    $this->action = 'create';
    $this->columns = [];
    $this->indexes = [];
    $this->foreignKeys = [];

    $callback($this);

    $sql = $this->buildCreateTableSql();
    $this->connection->query($sql);
  }

  /**
   * Modify an existing table
   */
  public function table(string $table, callable $callback): void
  {
    $this->tableName = $table;
    $this->action = 'alter';
    $this->columns = [];
    $this->indexes = [];
    $this->foreignKeys = [];

    $callback($this);

    $sql = $this->buildAlterTableSql();
    if ($sql) {
      $this->connection->query($sql);
    }
  }

  /**
   * Drop a table
   */
  public function drop(string $table): void
  {
    $quotedTable = $this->quote($table);
    $sql = "DROP TABLE IF EXISTS {$quotedTable}";
    $this->connection->query($sql);
  }

  /**
   * Drop a table if it exists
   */
  public function dropIfExists(string $table): void
  {
    $this->drop($table);
  }

  /**
   * Rename a table
   */
  public function rename(string $from, string $to): void
  {
    $quotedFrom = $this->quote($from);
    $quotedTo = $this->quote($to);
    $sql = "RENAME TABLE {$quotedFrom} TO {$quotedTo}";
    $this->connection->query($sql);
  }

  /**
   * Add a column
   */
  public function addColumn(string $name, string $type, array $options = []): self
  {
    $this->columns[] = [
      'name' => $name,
      'type' => $type,
      'options' => $options,
      'action' => 'add'
    ];
    return $this;
  }

  /**
   * Modify a column
   */
  public function modifyColumn(string $name, string $type, array $options = []): self
  {
    $this->columns[] = [
      'name' => $name,
      'type' => $type,
      'options' => $options,
      'action' => 'modify'
    ];
    return $this;
  }

  /**
   * Drop a column
   */
  public function dropColumn(string $name): self
  {
    $this->columns[] = [
      'name' => $name,
      'action' => 'drop'
    ];
    return $this;
  }

  /**
   * Add an index
   */
  public function addIndex(string $name, array $columns, string $type = 'INDEX'): self
  {
    $this->indexes[] = [
      'name' => $name,
      'columns' => $columns,
      'type' => $type,
      'action' => 'add'
    ];
    return $this;
  }

  /**
   * Drop an index
   */
  public function dropIndex(string $name): self
  {
    $this->indexes[] = [
      'name' => $name,
      'action' => 'drop'
    ];
    return $this;
  }

  /**
   * Add a foreign key
   */
  public function addForeignKey(string $name, string $column, string $references, string $on, string $onDelete = 'RESTRICT', string $onUpdate = 'RESTRICT'): self
  {
    $this->foreignKeys[] = [
      'name' => $name,
      'column' => $column,
      'references' => $references,
      'on' => $on,
      'onDelete' => $onDelete,
      'onUpdate' => $onUpdate,
      'action' => 'add'
    ];
    return $this;
  }

  /**
   * Drop a foreign key
   */
  public function dropForeignKey(string $name): self
  {
    $this->foreignKeys[] = [
      'name' => $name,
      'action' => 'drop'
    ];
    return $this;
  }

  /**
   * Add an ID column
   */
  public function id(string $name = 'id'): self
  {
    $driverClass = get_class($this->connection);

    // PostgreSQL uses BIGSERIAL
    if (strpos($driverClass, 'PostgreSQL') !== false) {
      return $this->addColumn($name, 'BIGSERIAL PRIMARY KEY');
    }

    // SQLite uses INTEGER PRIMARY KEY AUTOINCREMENT
    if (strpos($driverClass, 'SQLite') !== false) {
      return $this->addColumn($name, 'INTEGER PRIMARY KEY AUTOINCREMENT');
    }

    // MySQL/MariaDB
    return $this->addColumn($name, 'BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY');
  }

  /**
   * Add a string column
   */
  public function string(string $name, int $length = 255): self
  {
    return $this->addColumn($name, "VARCHAR({$length})");
  }

  /**
   * Add a text column
   */
  public function text(string $name): self
  {
    return $this->addColumn($name, 'TEXT');
  }

  /**
   * Add a long text column
   */
  public function longText(string $name): self
  {
    return $this->addColumn($name, 'LONGTEXT');
  }

  /**
   * Add an integer column
   */
  public function integer(string $name, bool $unsigned = false, bool $autoIncrement = false): self
  {
    $driverClass = get_class($this->connection);
    $isSQLite = strpos($driverClass, 'SQLite') !== false;

    $type = 'INT';
    if ($unsigned && !$isSQLite) $type .= ' UNSIGNED'; // SQLite doesn't support UNSIGNED
    if ($autoIncrement) {
      $type .= $isSQLite ? ' AUTOINCREMENT' : ' AUTO_INCREMENT';
    }
    return $this->addColumn($name, $type);
  }

  /**
   * Add a big integer column
   */
  public function bigInteger(string $name, bool $unsigned = false, bool $autoIncrement = false): self
  {
    $driverClass = get_class($this->connection);
    $isSQLite = strpos($driverClass, 'SQLite') !== false;

    // SQLite uses INTEGER for all integer types
    $type = $isSQLite ? 'INTEGER' : 'BIGINT';
    if ($unsigned && !$isSQLite) $type .= ' UNSIGNED';
    if ($autoIncrement) {
      $type .= $isSQLite ? ' AUTOINCREMENT' : ' AUTO_INCREMENT';
    }
    return $this->addColumn($name, $type);
  }

  /**
   * Add a boolean column
   */
  public function boolean(string $name): self
  {
    return $this->addColumn($name, 'TINYINT(1)');
  }

  /**
   * Add a decimal column
   */
  public function decimal(string $name, int $precision = 8, int $scale = 2): self
  {
    return $this->addColumn($name, "DECIMAL({$precision}, {$scale})");
  }

  /**
   * Add a float column
   */
  public function float(string $name, int $precision = 8, int $scale = 2): self
  {
    return $this->addColumn($name, "FLOAT({$precision}, {$scale})");
  }

  /**
   * Add a date column
   */
  public function date(string $name): self
  {
    return $this->addColumn($name, 'DATE');
  }

  /**
   * Add a datetime column
   */
  public function dateTime(string $name): self
  {
    return $this->addColumn($name, 'DATETIME');
  }

  /**
   * Add a timestamp column
   */
  public function timestamp(string $name): self
  {
    return $this->addColumn($name, 'TIMESTAMP');
  }

  /**
   * Add timestamps (created_at, updated_at)
   */
  public function timestamps(): self
  {
    $this->timestamp('created_at')->nullable();
    $this->timestamp('updated_at')->nullable();
    return $this;
  }

  /**
   * Add a JSON column
   */
  public function json(string $name): self
  {
    return $this->addColumn($name, 'JSON');
  }

  /**
   * Add a UUID column
   */
  public function uuid(string $name): self
  {
    return $this->addColumn($name, 'CHAR(36)');
  }

  /**
   * Set column as nullable
   */
  public function nullable(): self
  {
    if (!empty($this->columns)) {
      $lastColumn = &$this->columns[count($this->columns) - 1];
      $lastColumn['options']['nullable'] = true;
    }
    return $this;
  }

  /**
   * Set column as not null
   */
  public function notNull(): self
  {
    if (!empty($this->columns)) {
      $lastColumn = &$this->columns[count($this->columns) - 1];
      $lastColumn['options']['nullable'] = false;
    }
    return $this;
  }

  /**
   * Set column default value
   */
  public function default(mixed $value): self
  {
    if (!empty($this->columns)) {
      $lastColumn = &$this->columns[count($this->columns) - 1];
      $lastColumn['options']['default'] = $value;
    }
    return $this;
  }

  /**
   * Set column as unique
   */
  public function unique(): self
  {
    if (!empty($this->columns)) {
      $lastColumn = &$this->columns[count($this->columns) - 1];
      $lastColumn['options']['unique'] = true;
    }
    return $this;
  }

  /**
   * Set column as primary key
   */
  public function primary(): self
  {
    if (!empty($this->columns)) {
      $lastColumn = &$this->columns[count($this->columns) - 1];
      $lastColumn['options']['primary'] = true;
    }
    return $this;
  }

  /**
   * Set column as auto increment
   */
  public function autoIncrement(): self
  {
    if (!empty($this->columns)) {
      $lastColumn = &$this->columns[count($this->columns) - 1];
      $lastColumn['options']['auto_increment'] = true;
    }
    return $this;
  }

  /**
   * Build CREATE TABLE SQL
   */
  private function buildCreateTableSql(): string
  {
    $quotedTable = $this->quote($this->tableName);
    $sql = "CREATE TABLE {$quotedTable} (\n";

    $columnDefinitions = [];
    foreach ($this->columns as $column) {
      $columnDefinitions[] = $this->buildColumnDefinition($column);
    }

    $sql .= "  " . implode(",\n  ", $columnDefinitions);

    // Add indexes
    foreach ($this->indexes as $index) {
      $sql .= ",\n  " . $this->buildIndexDefinition($index);
    }

    // Add foreign keys
    foreach ($this->foreignKeys as $foreignKey) {
      $sql .= ",\n  " . $this->buildForeignKeyDefinition($foreignKey);
    }

    // Add engine and charset only for MySQL/MariaDB
    $driverClass = get_class($this->connection);
    if (strpos($driverClass, 'MySQL') !== false) {
      $sql .= "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    } else {
      $sql .= "\n)";
    }

    return $sql;
  }

  /**
   * Build ALTER TABLE SQL
   */
  private function buildAlterTableSql(): string
  {
    $quotedTable = $this->quote($this->tableName);
    $sql = "ALTER TABLE {$quotedTable} ";

    $alterStatements = [];

    foreach ($this->columns as $column) {
      if ($column['action'] === 'add') {
        $alterStatements[] = "ADD COLUMN " . $this->buildColumnDefinition($column);
      } elseif ($column['action'] === 'modify') {
        $alterStatements[] = "MODIFY COLUMN " . $this->buildColumnDefinition($column);
      } elseif ($column['action'] === 'drop') {
        $quotedName = $this->quote($column['name']);
        $alterStatements[] = "DROP COLUMN {$quotedName}";
      }
    }

    foreach ($this->indexes as $index) {
      if ($index['action'] === 'add') {
        $alterStatements[] = "ADD " . $this->buildIndexDefinition($index);
      } elseif ($index['action'] === 'drop') {
        $alterStatements[] = "DROP INDEX `{$index['name']}`";
      }
    }

    foreach ($this->foreignKeys as $foreignKey) {
      if ($foreignKey['action'] === 'add') {
        $alterStatements[] = "ADD " . $this->buildForeignKeyDefinition($foreignKey);
      } elseif ($foreignKey['action'] === 'drop') {
        $alterStatements[] = "DROP FOREIGN KEY `{$foreignKey['name']}`";
      }
    }

    return $sql . implode(', ', $alterStatements);
  }

  /**
   * Build column definition
   */
  private function buildColumnDefinition(array $column): string
  {
    $quotedName = $this->quote($column['name']);
    $definition = "{$quotedName} {$column['type']}";

    if (isset($column['options']['nullable']) && !$column['options']['nullable']) {
      $definition .= ' NOT NULL';
    } elseif (isset($column['options']['nullable']) && $column['options']['nullable']) {
      $definition .= ' NULL';
    }

    if (isset($column['options']['default'])) {
      $default = $column['options']['default'];
      if (is_string($default)) {
        $default = "'{$default}'";
      }
      $definition .= " DEFAULT {$default}";
    }

    if (isset($column['options']['auto_increment']) && $column['options']['auto_increment']) {
      $driverClass = get_class($this->connection);
      $isSQLite = strpos($driverClass, 'SQLite') !== false;
      $definition .= $isSQLite ? ' AUTOINCREMENT' : ' AUTO_INCREMENT';
    }

    if (isset($column['options']['unique']) && $column['options']['unique']) {
      $definition .= ' UNIQUE';
    }

    if (isset($column['options']['primary']) && $column['options']['primary']) {
      $definition .= ' PRIMARY KEY';
    }

    return $definition;
  }

  /**
   * Build index definition
   */
  private function buildIndexDefinition(array $index): string
  {
    $columns = implode('`, `', $index['columns']);
    return "{$index['type']} `{$index['name']}` (`{$columns}`)";
  }

  /**
   * Build foreign key definition
   */
  private function buildForeignKeyDefinition(array $foreignKey): string
  {
    return "CONSTRAINT `{$foreignKey['name']}` FOREIGN KEY (`{$foreignKey['column']}`) REFERENCES `{$foreignKey['on']}` (`{$foreignKey['references']}`) ON DELETE {$foreignKey['onDelete']} ON UPDATE {$foreignKey['onUpdate']}";
  }

  /**
   * Check if table exists
   * Uses driver-specific implementation
   */
  public function hasTable(string $table): bool
  {
    return $this->connection->tableExists($table);
  }

  /**
   * Check if column exists
   * Uses driver-specific implementation
   */
  public function hasColumn(string $table, string $column): bool
  {
    $columns = $this->connection->getTableInfo($table);
    foreach ($columns as $col) {
      // Handle different driver column name formats
      $colName = $col['Field'] ?? $col['column_name'] ?? $col['name'] ?? '';
      if ($colName === $column) {
        return true;
      }
    }
    return false;
  }

  /**
   * Check if index exists
   * Uses driver-specific implementation
   */
  public function hasIndex(string $table, string $index): bool
  {
    $indexes = $this->connection->getTableIndexes($table);
    foreach ($indexes as $idx) {
      // Handle different driver index name formats
      $idxName = $idx['Key_name'] ?? $idx['indexname'] ?? $idx['name'] ?? '';
      if ($idxName === $index) {
        return true;
      }
    }
    return false;
  }

  /**
   * Get all tables
   * Uses driver-specific implementation
   */
  public function getTables(): array
  {
    return $this->connection->getAllTables();
  }
}
