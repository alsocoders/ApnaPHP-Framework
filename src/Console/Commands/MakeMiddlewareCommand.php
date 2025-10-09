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
 * Make Middleware Command
 * 
 * Creates a new middleware class
 */
class MakeMiddlewareCommand extends Command
{

  protected function configure(): void
  {
    $this->setName('make:middleware')
      ->setDescription('Create a new middleware class')
      ->addArgument('name', InputArgument::REQUIRED, 'The name of the middleware')
      ->addOption('description', 'd', InputOption::VALUE_OPTIONAL, 'Description of the middleware', '');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $io = new SymfonyStyle($input, $output);

    $name = $input->getArgument('name');
    $description = $input->getOption('description');

    // Ensure the name ends with 'Middleware'
    if (!str_ends_with($name, 'Middleware')) {
      $name .= 'Middleware';
    }

    // Create middleware directory if it doesn't exist
    $middlewareDir = 'app';
    if (!is_dir($middlewareDir)) {
      mkdir($middlewareDir, 0755, true);
    }

    // Generate middleware content
    $middlewareContent = $this->generateMiddlewareContent($name, $description);

    // Write the middleware file
    $filePath = $middlewareDir . '/' . $name . '.apna.php';
    if (file_exists($filePath)) {
      $io->error("Middleware already exists: {$filePath}");
      return Command::FAILURE;
    }

    if (file_put_contents($filePath, $middlewareContent) === false) {
      $io->error("Failed to create middleware: {$filePath}");
      return Command::FAILURE;
    }

    $io->success("Middleware created successfully: {$filePath}");
    return Command::SUCCESS;
  }

  /**
   * Generate middleware content
   */
  private function generateMiddlewareContent(string $name, string $description): string
  {
    $className = $name;
    $description = $description ?: "Custom middleware for {$name}";

    return "<?php

use ApnaPHP\Routing\Request;
use ApnaPHP\Routing\Response;

/**
 * {$description}
 * 
 * Supports multiple handler methods:
 * - handle() - Default handler
 * - handleCORS() - CORS handling
 * - handleSecurity() - Security headers
 * - handleLogging() - Request logging
 * - handleDebug() - Debug information
 * - handleAuth() - Authentication
 * - handleActivity() - Activity tracking
 * - handlePermissions() - Permission checking
 * - handleCustom() - Custom logic
 * - handleRateLimit() - Rate limiting
 * - handleVersioning() - API versioning
 */
class {$className}
{
    /**
     * Default handler
     */
    public function handle(Request \$request, callable \$next): Response
    {
        // Add your middleware logic here
        
        // Example: Log the request
        // error_log('Request: ' . \$request->method() . ' ' . \$request->path());
        
        // Continue to next middleware or route handler
        \$response = \$next(\$request);
        
        // You can modify the response here if needed
        // \$response->setHeader('X-Processed-By', '{$className}');
        
        return \$response;
    }

    /**
     * Handle CORS
     */
    public function handleCORS(Request \$request, callable \$next): Response
    {
        \$response = \$next(\$request);
        
        // Add CORS headers
        \$response->setHeader('Access-Control-Allow-Origin', '*');
        \$response->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
        \$response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
        
        return \$response;
    }

    /**
     * Handle Security Headers
     */
    public function handleSecurity(Request \$request, callable \$next): Response
    {
        \$response = \$next(\$request);
        
        // Add security headers
        \$response->setHeader('X-Content-Type-Options', 'nosniff');
        \$response->setHeader('X-Frame-Options', 'DENY');
        \$response->setHeader('X-XSS-Protection', '1; mode=block');
        
        return \$response;
    }

    /**
     * Handle Custom Logic
     */
    public function handleCustom(Request \$request, callable \$next): Response
    {
        // Add your custom logic here
        
        \$response = \$next(\$request);
        
        // Add custom headers
        \$response->setHeader('X-{$className}', 'applied');
        
        return \$response;
    }
}

// Return the middleware instance
return new {$className}();
";
  }
}
