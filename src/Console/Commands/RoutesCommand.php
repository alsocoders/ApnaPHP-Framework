<?php

namespace ApnaPHP\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Finder\Finder;

/**
 * Routes Command
 * 
 * List all available routes
 */
class RoutesCommand extends Command
{

  protected function configure(): void
  {
    $this->setName('routes')
      ->setDescription('List all available routes');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $this->displayLogo($output);
    $io = new SymfonyStyle($input, $output);
    $io->newLine();

    $io->title('📁 ApnaPHP Framework - Available Routes');
    $io->newLine();

    $routesDir = 'app';

    if (!is_dir($routesDir)) {
      $io->error("Routes directory not found: {$routesDir}");
      return Command::FAILURE;
    }

    $allRoutes = $this->discoverRoutes($routesDir);

    if (empty($allRoutes)) {
      $io->warning('No routes found in the routes directory.');
      $io->note('Create your first route with: php apna make:route home');
      return Command::SUCCESS;
    }

    // Separate regular routes and API routes
    $regularRoutes = [];
    $apiRoutes = [];

    foreach ($allRoutes as $route) {
      if (str_starts_with($route['route'], '/api/')) {
        $apiRoutes[] = $route;
      } else {
        $regularRoutes[] = $route;
      }
    }

    // Display regular routes
    if (!empty($regularRoutes)) {
      $io->section('📄 Regular Routes');
      $io->table(
        ['Route', 'Methods', 'Type', 'File'],
        array_map(function ($route) {
          return [
            $route['route'],
            $route['method'],
            $route['type'],
            $route['file']
          ];
        }, $regularRoutes)
      );
      $io->newLine();
    }

    // Display API routes
    if (!empty($apiRoutes)) {
      $io->section('🔌 API Routes');
      $io->table(
        ['Route', 'Methods', 'Type', 'File'],
        array_map(function ($route) {
          return [
            $route['route'],
            $route['method'],
            $route['type'],
            $route['file']
          ];
        }, $apiRoutes)
      );
      $io->newLine();
    }

    $totalRoutes = count($allRoutes);
    $regularCount = count($regularRoutes);
    $apiCount = count($apiRoutes);

    $io->info('Total routes: ' . $totalRoutes . ' (Regular: ' . $regularCount . ', API: ' . $apiCount . ')');
    $io->note('Start the server with: php apna serve');

    return Command::SUCCESS;
  }

  /**
   * Discover routes from the routes directory
   */
  private function discoverRoutes(string $routesDir): array
  {
    $routes = [];
    $finder = new Finder();

    $finder->files()
      ->in($routesDir)
      ->name('*.apna.php')
      ->sortByName();

    foreach ($finder as $file) {
      $relativePath = str_replace($routesDir . DIRECTORY_SEPARATOR, '', $file->getPathname());


      // Skip middleware and layout files from routes list
      if (
        str_ends_with($relativePath, 'middleware.apna.php') ||
        str_ends_with($relativePath, 'layout.apna.php')
      ) {
        continue;
      }

      // For API routes, only show route.apna.php files, skip page.apna.php
      if (str_contains($relativePath, 'api') && str_ends_with($relativePath, 'page.apna.php')) {
        continue;
      }

      // For regular routes, only show page.apna.php files, skip route.apna.php
      if (!str_contains($relativePath, 'api') && str_ends_with($relativePath, 'route.apna.php')) {
        continue;
      }


      $route = $this->filePathToRoute($relativePath);
      $type = $this->getRouteType($relativePath);
      $method = $this->getRouteMethod($file->getPathname());

      $routes[] = [
        'route' => $route,
        'method' => $method,
        'type' => $type,
        'file' => $relativePath
      ];
    }

    return $routes;
  }

  /**
   * Convert file path to route
   */
  private function filePathToRoute(string $filePath): string
  {
    // Remove .apna.php extension
    $filePath = str_replace('.apna.php', '', $filePath);

    // Convert backslashes to forward slashes for Windows compatibility
    $filePath = str_replace('\\', '/', $filePath);

    // Remove 'app/' prefix if it exists
    $filePath = preg_replace('/^app\//', '', $filePath);

    // Remove 'page' from the end if it exists
    $filePath = preg_replace('/\/page$/', '', $filePath);

    // Remove 'page' from the beginning if it exists (for root level pages)
    $filePath = preg_replace('/^page$/', '', $filePath);

    // Remove 'route' from the end if it exists (for API routes)
    $filePath = preg_replace('/\/route$/', '', $filePath);

    // Remove 'layout' from the end if it exists
    $filePath = preg_replace('/\/layout$/', '', $filePath);

    // Convert [param] to :param for dynamic routes
    $filePath = preg_replace('/\[([^\]]+)\]/', ':$1', $filePath);

    // Convert (group) to empty string for route groups
    $filePath = preg_replace('/\([^)]+\)/', '', $filePath);

    // Clean up path and ensure it starts with /
    $filePath = '/' . trim($filePath, '/');

    // Handle root route
    if ($filePath === '/' || $filePath === '') {
      return '/';
    }

    // Remove trailing slash for non-root routes
    return rtrim($filePath, '/');
  }

  /**
   * Get route type
   */
  private function getRouteType(string $filePath): string
  {
    if (str_ends_with($filePath, 'layout.apna.php')) {
      return 'Layout';
    } elseif (str_ends_with($filePath, 'not-found.apna.php')) {
      return '404';
    } elseif (str_ends_with($filePath, 'route.apna.php')) {
      return 'API';
    } elseif (str_ends_with($filePath, 'middleware.apna.php')) {
      return 'Middleware';
    } else {
      return 'Page';
    }
  }

  /**
   * Get route method
   */
  private function getRouteMethod(string $filePath): string
  {
    if (str_ends_with($filePath, 'middleware.apna.php')) {
      return 'N/A';
    } elseif (str_ends_with($filePath, 'layout.apna.php')) {
      return 'N/A';
    }

    // Read the file content to determine methods
    if (!file_exists($filePath)) {
      return 'UNKNOWN';
    }

    $content = file_get_contents($filePath);
    $methods = [];

    // Check for API route methods
    if (str_contains($filePath, 'api') && str_ends_with($filePath, 'route.apna.php')) {
      if (str_contains($content, 'handleGET') || str_contains($content, 'function handleGET')) {
        $methods[] = 'GET';
      }
      if (str_contains($content, 'handlePOST') || str_contains($content, 'function handlePOST')) {
        $methods[] = 'POST';
      }
      if (str_contains($content, 'handlePUT') || str_contains($content, 'function handlePUT')) {
        $methods[] = 'PUT';
      }
      if (str_contains($content, 'handlePATCH') || str_contains($content, 'function handlePATCH')) {
        $methods[] = 'PATCH';
      }
      if (str_contains($content, 'handleDELETE') || str_contains($content, 'function handleDELETE')) {
        $methods[] = 'DELETE';
      }
      if (str_contains($content, 'handleOPTIONS') || str_contains($content, 'function handleOPTIONS')) {
        $methods[] = 'OPTIONS';
      }
    } else {
      // For regular page routes, check for method handling
      if (str_contains($content, '$request->method()') || str_contains($content, 'Request $request')) {
        // Check for specific method handling
        if (str_contains($content, 'GET') || str_contains($content, 'get')) {
          $methods[] = 'GET';
        }
        if (str_contains($content, 'POST') || str_contains($content, 'post')) {
          $methods[] = 'POST';
        }
        if (str_contains($content, 'PUT') || str_contains($content, 'put')) {
          $methods[] = 'PUT';
        }
        if (str_contains($content, 'DELETE') || str_contains($content, 'delete')) {
          $methods[] = 'DELETE';
        }
      }
    }

    // If no specific methods found, return default based on file type
    if (empty($methods)) {
      if (str_ends_with($filePath, 'route.apna.php')) {
        return 'GET/POST/PUT/DELETE';
      } else {
        return 'GET/POST';
      }
    }

    return implode('/', $methods);
  }

  /**
   * Output methods (matching old_style approach)
   */
  private function success(string $message): void
  {
    echo "\033[32m{$message}\033[0m\n";
  }

  private function error(string $message): void
  {
    echo "\033[31m❌ {$message}\033[0m\n";
  }

  private function warning(string $message): void
  {
    echo "\033[33m{$message}\033[0m\n";
  }

  private function info(string $message): void
  {
    echo "\033[36m{$message}\033[0m\n";
  }

  private function text(string $message): void
  {
    echo "{$message}\n";
  }

  private function displayLogo(OutputInterface $output): void
  {
    // Gradient colors and animated effect
    echo "\033[2J\033[H"; // Clear screen and move cursor to top

    echo "\033[95m"; // Bright magenta
    echo "
    ╔══════════════════════════════════════════════════════════════════╗
    ║                                                                  ║";
    echo "\033[96m"; // Bright cyan
    echo "
    ║    ░█████╗░██████╗░███╗░░██╗░█████╗░██████╗░██╗░░██╗██████╗░    ║";
    echo "\033[94m"; // Bright blue  
    echo "
    ║    ██╔══██╗██╔══██╗████╗░██║██╔══██╗██╔══██╗██║░░██║██╔══██╗    ║";
    echo "\033[92m"; // Bright green
    echo "
    ║    ███████║██████╔╝██╔██╗██║███████║██████╔╝███████║██████╔╝    ║";
    echo "\033[93m"; // Bright yellow
    echo "
    ║    ██╔══██║██╔═══╝░██║╚████║██╔══██║██╔═══╝░██╔══██║██╔═══╝░    ║";
    echo "\033[91m"; // Bright red
    echo "
    ║    ██║░░██║██║░░░░░██║░╚███║██║░░██║██║░░░░░██║░░██║██║░░░░░    ║";
    echo "\033[95m"; // Bright magenta
    echo "
    ║    ╚═╝░░╚═╝╚═╝░░░░░╚═╝░░╚══╝╚═╝░░╚═╝╚═╝░░░░░╚═╝░░╚═╝╚═╝░░░░░    ║
    ║                                                                  ║";
    echo "\033[97m"; // Bright white
    echo "
    ║                  🚀 \033[93mFast\033[97m • \033[92mLightweight\033[97m • \033[96mPowerful\033[97m 🚀                  ║";
    echo "\033[90m"; // Dark gray
    echo "
    ║                        ⚡ PHP Framework v1.0 ⚡                    ║";
    echo "\033[95m"; // Bright magenta
    echo "
    ║                                                                  ║
    ╚══════════════════════════════════════════════════════════════════╝";
    echo "\033[0m"; // Reset color

    // Add some sparkle effect - properly centered
    echo "\n";
    echo "    \033[93m✨ \033[96mBuilt with ❤️  for developers who love simplicity\033[93m ✨\033[0m\n";
    echo "    \033[90m━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\033[0m\n\n";
  }
}
