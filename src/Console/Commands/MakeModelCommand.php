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
 * Make Model Command
 * 
 * Create a new model class
 */
class MakeModelCommand extends Command
{

  protected function configure(): void
  {
    $this->setName('make:model')
      ->setDescription('Create a new model class')
      ->addArgument('name', InputArgument::REQUIRED, 'The name of the model')
      ->addOption('table', null, InputOption::VALUE_OPTIONAL, 'The table name for the model')
      ->addOption('migration', null, InputOption::VALUE_NONE, 'Create a migration for the model')
      ->addOption('schema', null, InputOption::VALUE_OPTIONAL, 'Define the schema for the model');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $io = new SymfonyStyle($input, $output);

    $name = $input->getArgument('name');
    $table = $input->getOption('table');
    $migration = $input->getOption('migration');
    $schema = $input->getOption('schema');

    // Ensure name is in StudlyCase
    $name = Helpers::studlyCase($name);

    // Generate table name if not provided
    if (!$table) {
      $table = Helpers::snakeCase($name) . 's';
    }

    // Create models directory if it doesn't exist
    $modelsDir = 'models';
    if (!is_dir($modelsDir)) {
      mkdir($modelsDir, 0755, true);
    }

    // Generate model content
    $modelContent = $this->generateModelContent($name, $table, $schema);

    // Write model file
    $modelFile = $modelsDir . '/' . $name . '.apna.php';
    if (file_put_contents($modelFile, $modelContent)) {
      $io->success("Model created successfully: {$modelFile}");
    } else {
      $io->error("Failed to create model file: {$modelFile}");
      return Command::FAILURE;
    }

    // Create migration if requested
    if ($migration) {
      $migrationCommand = $this->getApplication()->find('make:migration');
      $migrationInput = new \Symfony\Component\Console\Input\ArrayInput([
        'command' => 'make:migration',
        'name' => 'create_' . Helpers::snakeCase($table) . '_table',
        '--table' => $table,
        '--schema' => $schema
      ]);
      $migrationCommand->run($migrationInput, $output);
    }

    return Command::SUCCESS;
  }

  /**
   * Generate model content
   */
  private function generateModelContent(string $name, string $table, ?string $schema): string
  {
    $schemaArray = $schema ? json_decode($schema, true) : [];
    $schemaContent = $this->generateSchemaContent($schemaArray);

    return "<?php

namespace App\Models;

use ApnaPHP\Database\Model;

class {$name} extends Model
{
    protected string \$table = '{$table}';
    protected string \$primaryKey = 'id';
    
    // Define the schema for this model
    protected array \$schema = {$schemaContent};
    
    // Define fillable attributes
    protected array \$fillable = [
        // Add your fillable attributes here
    ];
    
    // Define guarded attributes
    protected array \$guarded = [
        'id', 'created_at', 'updated_at'
    ];
    
    // Define hidden attributes
    protected array \$hidden = [
        // Add attributes to hide from JSON output
    ];
    
    // Define attribute casts
    protected array \$casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    // Define relationships here
    // Example:
    // public function posts()
    // {
    //     return \$this->hasMany(Post::class);
    // }
}";
  }

  /**
   * Generate schema content
   */
  private function generateSchemaContent(array $schema): string
  {
    if (empty($schema)) {
      return "[]";
    }

    $schemaString = "[\n";
    foreach ($schema as $field => $type) {
      $schemaString .= "        '{$field}' => '{$type}',\n";
    }
    $schemaString .= "    ]";

    return $schemaString;
  }
}