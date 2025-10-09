<?php

namespace ApnaPHP\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use ApnaPHP\Support\Helpers;

/**
 * Make Migration Command
 * 
 * Create a new migration file
 */
class MakeMigrationCommand extends Command
{

  protected function configure(): void
  {
    $this->setName('make:migration')
      ->setDescription('Create a new migration file')
      ->addArgument('name', InputArgument::REQUIRED, 'The name of the migration')
      ->addOption('table', null, InputOption::VALUE_OPTIONAL, 'The table name for the migration')
      ->addOption('schema', null, InputOption::VALUE_OPTIONAL, 'Define the schema for the migration')
      ->addOption('create', null, InputOption::VALUE_NONE, 'Create a new table')
      ->addOption('modify', null, InputOption::VALUE_NONE, 'Modify an existing table');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $io = new SymfonyStyle($input, $output);

    $name = $input->getArgument('name');
    $table = $input->getOption('table');
    $schema = $input->getOption('schema');
    $create = $input->getOption('create');
    $modify = $input->getOption('modify');

    // Create migrations directory if it doesn't exist
    $migrationsDir = 'database/migrations';
    if (!is_dir($migrationsDir)) {
      mkdir($migrationsDir, 0755, true);
    }

    // Generate migration filename
    $timestamp = date('Y_m_d_His');
    $filename = $timestamp . '_' . Helpers::snakeCase($name) . '.php';
    $filePath = $migrationsDir . '/' . $filename;

    // Generate migration content
    $migrationContent = $this->generateMigrationContent($name, $table, $schema, $create, $modify);

    // Write migration file
    if (file_put_contents($filePath, $migrationContent)) {
      $io->success("Migration created successfully: {$filePath}");
      $io->info("Run migration: php apna migrate");
    } else {
      $io->error("Failed to create migration file: {$filePath}");
      return Command::FAILURE;
    }

    return Command::SUCCESS;
  }

  /**
   * Generate migration content
   */
  private function generateMigrationContent(string $name, ?string $table, ?string $schema, bool $create, bool $modify): string
  {
    $className = Helpers::studlyCase($name);
    $tableName = $table ?: 'table_name';
    $schemaArray = $schema ? json_decode($schema, true) : [];

    $upMethod = $this->generateUpMethod($tableName, $schemaArray, $create, $modify);
    $downMethod = $this->generateDownMethod($tableName, $create, $modify);

    return "<?php

use ApnaPHP\Database\SchemaBuilder;

/**
 * Migration: {$name}
 * Created: " . date('Y-m-d H:i:s') . "
 */
class {$className}
{
    /**
     * Run the migrations.
     */
    public function up(SchemaBuilder \$schema): void
    {
{$upMethod}
    }

    /**
     * Reverse the migrations.
     */
    public function down(SchemaBuilder \$schema): void
    {
{$downMethod}
    }
}";
  }

  /**
   * Generate up method content
   */
  private function generateUpMethod(string $tableName, array $schema, bool $create, bool $modify): string
  {
    if ($create) {
      return $this->generateCreateTableMethod($tableName, $schema);
    } elseif ($modify) {
      return $this->generateModifyTableMethod($tableName, $schema);
    } else {
      return $this->generateGenericUpMethod($tableName, $schema);
    }
  }

  /**
   * Generate create table method
   */
  private function generateCreateTableMethod(string $tableName, array $schema): string
  {
    $content = "        \$schema->create('{$tableName}', function(\$table) {\n";

    if (empty($schema)) {
      // Default schema
      $content .= "            \$table->id();\n";
      $content .= "            \$table->string('name');\n";
      $content .= "            \$table->string('email')->unique();\n";
      $content .= "            \$table->timestamps();\n";
    } else {
      // Custom schema
      foreach ($schema as $field => $type) {
        $content .= "            \$table->{$type}('{$field}');\n";
      }
    }

    $content .= "        });";

    return $content;
  }

  /**
   * Generate modify table method
   */
  private function generateModifyTableMethod(string $tableName, array $schema): string
  {
    $content = "        \$schema->table('{$tableName}', function(\$table) {\n";

    if (empty($schema)) {
      $content .= "            // Add your table modifications here\n";
      $content .= "            // Example:\n";
      $content .= "            // \$table->string('new_column');\n";
      $content .= "            // \$table->dropColumn('old_column');\n";
    } else {
      foreach ($schema as $field => $type) {
        $content .= "            \$table->{$type}('{$field}');\n";
      }
    }

    $content .= "        });";

    return $content;
  }

  /**
   * Generate generic up method
   */
  private function generateGenericUpMethod(string $tableName, array $schema): string
  {
    return "        // Add your migration logic here\n";
  }

  /**
   * Generate down method content
   */
  private function generateDownMethod(string $tableName, bool $create, bool $modify): string
  {
    if ($create) {
      return "        \$schema->drop('{$tableName}');";
    } elseif ($modify) {
      return "        \$schema->table('{$tableName}', function(\$table) {\n            // Add your rollback logic here\n        });";
    } else {
      return "        // Add your rollback logic here";
    }
  }
}
