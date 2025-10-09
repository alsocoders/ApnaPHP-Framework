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
      ->setDescription('Create a new route file')
      ->addArgument('name', InputArgument::REQUIRED, 'The name/path of the route')
      ->addOption('method', null, InputOption::VALUE_OPTIONAL, 'The HTTP method for the route', 'GET')
      ->addOption('type', null, InputOption::VALUE_OPTIONAL, 'The type of route (page, api, layout)', 'page')
      ->addOption('title', null, InputOption::VALUE_OPTIONAL, 'The title for the route');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $io = new SymfonyStyle($input, $output);

    $name = $input->getArgument('name');
    $method = strtoupper($input->getOption('method'));
    $type = $input->getOption('type');
    $title = $input->getOption('title');

    // Create routes directory if it doesn't exist
    $routesDir = 'app';
    if (!is_dir($routesDir)) {
      mkdir($routesDir, 0755, true);
    }

    // Generate route content based on type
    $routeContent = $this->generateRouteContent($name, $method, $type, $title);

    // Determine file path
    $filePath = $this->getRouteFilePath($name, $type);
    $fullPath = $routesDir . '/' . $filePath;

    // Create directory if needed
    $dir = dirname($fullPath);
    if (!is_dir($dir)) {
      mkdir($dir, 0755, true);
    }

    // Write route file
    if (file_put_contents($fullPath, $routeContent)) {
      $io->success("Route created successfully: {$fullPath}");

      // Display appropriate URL based on type
      if ($type === 'api') {
        $io->info("API URL: /api/" . trim($name, '/'));
      } else {
        $io->info("Route URL: /" . trim($name, '/'));
      }

      $io->info("HTTP Method: {$method}");
      $io->info("Type: {$type}");
    } else {
      $io->error("Failed to create route file: {$fullPath}");
      return Command::FAILURE;
    }

    return Command::SUCCESS;
  }

  /**
   * Get route file path
   */
  private function getRouteFilePath(string $name, string $type): string
  {
    $name = trim($name, '/');

    if ($type === 'api') {
      return 'api/' . $name . '/route.apna.php';
    } elseif ($type === 'layout') {
      return $name . '/layout.apna.php';
    } elseif ($type === 'not-found') {
      return $name . '/not-found.apna.php';
    } else {
      return $name . '/page.apna.php';
    }
  }

  /**
   * Generate route content
   */
  private function generateRouteContent(string $name, string $method, string $type, ?string $title): string
  {
    $title = $title ?: Helpers::studlyCase(str_replace(['/', '-', '_'], ' ', $name));

    switch ($type) {
      case 'api':
        return $this->generateApiRouteContent($name, $method, $title);
      case 'layout':
        return $this->generateLayoutRouteContent($name, $title);
      case 'not-found':
        return $this->generateNotFoundRouteContent($name, $title);
      default:
        return $this->generatePageRouteContent($name, $method, $title);
    }
  }

  /**
   * Generate page route content
   */
  private function generatePageRouteContent(string $name, string $method, string $title): string
  {
    return "<?php
// Page: {$title}
// Route: /{$name}
// Method: {$method}

// Set page metadata (optional)
\$metadata = metadata([
  'title' => '{$title}',
  'description' => 'Welcome to the {$title} page',
]);
?>
<!DOCTYPE html>
<html lang=\"en\">

<head>
  <meta charset=\"UTF-8\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
  <style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: #fafafa;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .container {
    max-width: 600px;
  }

  .logo {
    width: 180px;
    height: auto;
    margin-bottom: 12px;
  }

  .title {
    font-size: 64px;
    font-weight: 700;
    color: #000;
    margin-bottom: 24px;
    letter-spacing: -2px;
  }

  .steps {
    color: #666;
    font-size: 16px;
    line-height: 1.8;
    margin-bottom: 24px;
  }

  .buttons {
    display: flex;
    gap: 16px;
    margin-bottom: 28px;
  }

  .btn {
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .btn-primary {
    background: #000;
    color: #fff;
  }

  .btn-primary:hover {
    background: #333;
  }

  .btn-secondary {
    background: transparent;
    color: #000;
    border: 1px solid #e0e0e0;
  }

  .btn-secondary:hover {
    border-color: #000;
  }

  .footer-links {
    display: flex;
    gap: 24px;
    color: #666;
    font-size: 14px;
  }

  .footer-link {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #666;
    text-decoration: none;
    transition: color 0.2s;
  }

  .footer-link:hover {
    color: #000;
  }

  .icon {
    width: 16px;
    height: 16px;
  }

  .arrow {
    margin-left: -4px;
    font-size: 16px;
  }
  </style>
</head>

<body>
  <div class=\"container\">
    <img src=\"/apnaphp.png\" alt=\"ApnaPHP Logo\" class=\"logo\"><br />

    <div class=\"steps\">
      1. Get started by editing <strong>app/{$name}/page.apna.php</strong>.<br>
      2. Save and see your changes instantly.
    </div>

    <div class=\"buttons\">
      <a href=\"#\" class=\"btn btn-primary\">
        <svg class=\"icon\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\">
          <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13 10V3L4
            14h7v7l9-11h-7z\" />
        </svg>
        Deploy now
      </a>
      <a href=\"#\" class=\"btn btn-secondary\">Read our docs</a>
    </div>

    <div class=\"footer-links\">
      <a href=\"#\" class=\"footer-link\">
        <img src=\"/file.svg\" alt=\"Learn\" class=\"icon\">
        Learn
      </a>
      <a href=\"#\" class=\"footer-link\">
        <img src=\"/window.svg\" alt=\"Examples\" class=\"icon\">
        Examples
      </a>
      <a href=\"#\" class=\"footer-link\">
        <img src=\"/globe.svg\" alt=\"Go to\" class=\"icon\">
        Go to apnaphp.com<span class=\"arrow\">➡</span>
      </a>
    </div>
  </div>
</body>

</html>";
  }

  /**
   * Generate API route content
   */
  private function generateApiRouteContent(string $name, string $method, string $title): string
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

  /**
   * Generate layout route content
   */
  private function generateLayoutRouteContent(string $name, string $title): string
  {
    return "<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{{ \$title ?? '{$title}' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .content {
            min-height: 400px;
        }
        .footer {
            border-top: 1px solid #eee;
            padding-top: 20px;
            margin-top: 20px;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <h1>{{ \$title ?? '{$title}' }}</h1>
            <nav>
                <a href=\"/\">Home</a> |
                <a href=\"/about\">About</a> |
                <a href=\"/contact\">Contact</a>
            </nav>
        </div>
        
        <div class=\"content\">
            {{ \$children }}
        </div>
        
        <div class=\"footer\">
            <p>&copy; 2024 ApnaPHP Framework. All rights reserved.</p>
        </div>
    </div>
</body>
</html>";
  }

  /**
   * Generate not-found route content
   */
  private function generateNotFoundRouteContent(string $name, string $title): string
  {
    return "<?php
// 404 Handler: {$title}
// Route: /{$name}/*
// This file will be rendered when a page is not found in this route
?>
<!DOCTYPE html>
<html lang=\"en\">

<head>
  <meta charset=\"UTF-8\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
  <title>404 - Page Not Found</title>
  <style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
  }

  .error-container {
    display: flex;
    align-items: center;
    gap: 20px;
  }

  .error-code {
    font-size: 24px;
    font-weight: 600;
    color: #333;
  }

  .separator {
    width: 1px;
    height: 24px;
    background: #333;
  }

  .error-message {
    font-size: 16px;
    color: #333;
  }
  </style>
</head>

<body>
  <div class=\"error-container\">
    <span class=\"error-code\">404</span>
    <div class=\"separator\"></div>
    <span class=\"error-message\">This page could not be found.</span>
  </div>
</body>

</html>";
  }
}
