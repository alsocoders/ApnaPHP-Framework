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
 * Make Route Command
 * 
 * Create a new route file
 */
class MakeRouteCommand extends Command
{

  protected function configure(): void
  {
    $this->setName('make:route')
      ->setDescription('Create a new API route file')
      ->addArgument('name', InputArgument::REQUIRED, 'The name/path of the API route')
      ->addOption('title', null, InputOption::VALUE_OPTIONAL, 'The title for the route');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $io = new SymfonyStyle($input, $output);

    $name = $input->getArgument('name');
    $title = $input->getOption('title') ?: Helpers::studlyCase(str_replace(['/', '-', '_'], ' ', $name));

    // Create routes directory if it doesn't exist
    $routesDir = 'app';
    if (!is_dir($routesDir)) {
      mkdir($routesDir, 0755, true);
    }

    // Generate API route content
    $routeContent = $this->generateApiRouteContent($name, $title);

    // Determine file path (always API route)
    $filePath = 'api/' . trim($name, '/') . '/route.apna.php';
    $fullPath = $routesDir . '/' . $filePath;

    // Create directory if needed
    $dir = dirname($fullPath);
    if (!is_dir($dir)) {
      mkdir($dir, 0755, true);
    }

    // Write route file
    if (file_put_contents($fullPath, $routeContent)) {
      $io->success("API route created successfully: {$fullPath}");
      $io->info("API URL: /api/" . trim($name, '/'));
      $io->text("Available methods: GET, POST, PUT, PATCH, DELETE");
    } else {
      $io->error("Failed to create route file: {$fullPath}");
      return Command::FAILURE;
    }

    return Command::SUCCESS;
  }

  /**
   * Generate API route content
   */
  private function generateApiRouteContent(string $name, string $title): string
  {
    // Generate namespace from path
    $namespace = 'App\\Api';
    $pathParts = array_filter(explode('/', trim($name, '/')));
    if (!empty($pathParts)) {
      $namespaceParts = array_map(function ($part) {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $part)));
      }, $pathParts);
      $namespace .= '\\' . implode('\\', $namespaceParts);
    }

    return "<?php

namespace {$namespace};

use ApnaPHP\Routing\Request;
use ApnaPHP\Routing\Response;

// API Route: {$title}
// Route: /api/{$name}
// Next.js Style API Route

class {$title}Handler
{
    /**
     * Handle GET requests
     */
    public function GET(Request \$request)
    {
        // Get route parameters
        \$params = \$request->params();
        
        // Get query parameters
        \$query = \$request->query();
        
        return Response::json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => [
                'params' => \$params,
                'query' => \$query
            ]
        ]);
    }
    
    /**
     * Handle POST requests
     */
    public function POST(Request \$request)
    {
        // Get request data
        \$data = \$request->all();
        
        return Response::json([
            'success' => true,
            'message' => 'Data created successfully',
            'data' => \$data
        ], 201);
    }
    
    /**
     * Handle PUT requests
     */
    public function PUT(Request \$request)
    {
        // Get request data
        \$data = \$request->all();
        
        return Response::json([
            'success' => true,
            'message' => 'Data updated successfully',
            'data' => \$data
        ]);
    }
    
    /**
     * Handle PATCH requests
     */
    public function PATCH(Request \$request)
    {
        // Get request data
        \$data = \$request->all();
        
        return Response::json([
            'success' => true,
            'message' => 'Data updated successfully',
            'data' => \$data
        ]);
    }
    
    /**
     * Handle DELETE requests
     */
    public function DELETE(Request \$request)
    {
        // Get route parameters
        \$params = \$request->params();
        
        return Response::json([
            'success' => true,
            'message' => 'Data deleted successfully',
            'data' => \$params
        ]);
    }
}";
  }
}
