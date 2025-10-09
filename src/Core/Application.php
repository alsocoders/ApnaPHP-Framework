<?php

namespace ApnaPHP\Core;

use ApnaPHP\Routing\Router;
use ApnaPHP\Database\Handler;
use ApnaPHP\Support\Env;
use ApnaPHP\Support\Helpers;
use ApnaPHP\Support\GlobalHelpers;
use ApnaPHP\Support\ErrorBoundary;
use Illuminate\Container\Container;

/**
 * ApnaPHP Application Core
 * 
 * Main application class that bootstraps the framework
 * and manages all core services
 */
class Application
{
  private Container $container;
  private Router $router;
  private Handler $database;
  private array $config = [];
  private string $basePath;
  private bool $booted = false;

  public function __construct(string $basePath = null)
  {
    $this->basePath = $basePath ?: getcwd();
    $this->container = new Container();
    $this->setupContainer();
    $this->loadConfiguration();
    $this->bootstrapServices();
    $this->setupErrorHandling();
  }

  /**
   * Setup the service container
   */
  private function setupContainer(): void
  {
    $this->container->singleton(Application::class, fn() => $this);
    $this->container->singleton(Container::class, fn() => $this->container);
  }

  /**
   * Load configuration from config files
   */
  private function loadConfiguration(): void
  {
    // Load environment variables
    Env::load($this->basePath);

    // Load config files
    $configPath = $this->basePath . '/config';
    if (is_dir($configPath)) {
      $files = glob($configPath . '/*.php');
      foreach ($files as $file) {
        $key = pathinfo($file, PATHINFO_FILENAME);
        $this->config[$key] = require $file;
      }
    }

    // Set default configuration
    $this->config = array_merge([
      'app' => [
        'name' => 'ApnaPHP Application',
        'env' => $_ENV['APP_ENV'] ?? 'production',
        'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'url' => $_ENV['APP_URL'] ?? 'http://localhost',
        'timezone' => $_ENV['APP_TIMEZONE'] ?? 'UTC',
        'maintenance_mode' => filter_var($_ENV['MAINTENANCE_MODE'] ?? false, FILTER_VALIDATE_BOOLEAN),
      ],
      'database' => [
        'driver' => $_ENV['DB_DRIVER'] ?? 'mysql',
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'port' => $_ENV['DB_PORT'] ?? 3306,
        'database' => $_ENV['DB_DATABASE'] ?? '',
        'username' => $_ENV['DB_USERNAME'] ?? '',
        'password' => $_ENV['DB_PASSWORD'] ?? '',
        'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
      ],
    ], $this->config);
  }

  /**
   * Bootstrap core services
   */
  private function bootstrapServices(): void
  {
    // Set timezone
    date_default_timezone_set($this->config['app']['timezone']);

    // Load global helpers
    require_once __DIR__ . '/../Support/GlobalHelpers.php';

    // Initialize Router
    $this->router = new Router($this->basePath . '/app');

    // Initialize Database
    $dbConfig = $this->config['database'] ?? [];

    // If config has 'connections' array, get the default driver config
    if (isset($dbConfig['connections']) && isset($dbConfig['default'])) {
      $defaultDriver = $dbConfig['default'];
      $dbConfig = $dbConfig['connections'][$defaultDriver] ?? $dbConfig;
    }

    $this->database = new Handler($dbConfig);

    // Register services in container
    $this->container->singleton(Router::class, fn() => $this->router);
    $this->container->singleton(Handler::class, fn() => $this->database);
  }

  /**
   * Setup error handling
   */
  private function setupErrorHandling(): void
  {
    // Error boundary is already initialized in index.php
    // No additional error handling needed
  }

  /**
   * Handle PHP errors
   */
  private function handleError(string $message, string $file, int $line): void
  {
    // Clear any previous output
    if (ob_get_level()) {
      ob_clean();
    }

    // Load 500 template
    $templatePath = __DIR__ . '/../../templates/500.html';
    $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Internal Server Error</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif; background: white; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .error-container { display: flex; align-items: center; gap: 20px; }
        .error-code { font-size: 24px; font-weight: 600; color: #333; }
        .separator { width: 1px; height: 24px; background: #333; }
        .error-message { font-size: 16px; color: #333; }
    </style>
</head>
<body>
    <div class="error-container">
        <span class="error-code">500</span>
        <div class="separator"></div>
        <span class="error-message">Internal Server Error</span>
    </div>
</body>
</html>';

    if (file_exists($templatePath)) {
      $html = file_get_contents($templatePath);
      $html = str_replace('{{TITLE}}', 'Internal Server Error', $html);
      $html = str_replace('{{MESSAGE}}', 'Internal Server Error', $html);
    }

    // Send response
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    echo $html;
    exit;
  }


  /**
   * Boot the application
   */
  public function boot(): void
  {
    if ($this->booted) {
      return;
    }

    // Set error reporting based on environment
    if ($this->config['app']['debug']) {
      error_reporting(E_ALL);
      ini_set('display_errors', 1);
    } else {
      error_reporting(0);
      ini_set('display_errors', 0);
    }

    $this->booted = true;
  }

  /**
   * Handle incoming HTTP request
   */
  public function handle(): void
  {
    $this->boot();

    // Let error boundary handle exceptions
    $response = $this->router->dispatch();
    $response->send();
  }

  /**
   * Handle exceptions
   */
  private function handleException(\Throwable $e): void
  {
    // Clear any previous output
    if (ob_get_level()) {
      ob_clean();
    }

    // Load 500 template
    $templatePath = __DIR__ . '/../../templates/500.html';
    $html = '<!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>500 - Internal Server Error</title>
                    <style>
                        * { margin: 0; padding: 0; box-sizing: border-box; }
                        body { font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif; background: white; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
                        .error-container { display: flex; align-items: center; gap: 20px; }
                        .error-code { font-size: 24px; font-weight: 600; color: #333; }
                        .separator { width: 1px; height: 24px; background: #333; }
                        .error-message { font-size: 16px; color: #333; }
                    </style>
                </head>
                <body>
                    <div class="error-container">
                        <span class="error-code">500</span>
                        <div class="separator"></div>
                        <span class="error-message">Internal Server Error</span>
                    </div>
                </body>
                </html>';

    if (file_exists($templatePath)) {
      $html = file_get_contents($templatePath);
      $html = str_replace('{{TITLE}}', 'Internal Server Error', $html);
      $html = str_replace('{{MESSAGE}}', 'Internal Server Error', $html);
    }

    // Send response
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    echo $html;
    exit;
  }

  /**
   * Get configuration value
   */
  public function config(string $key, mixed $default = null): mixed
  {
    return Helpers::arrayGet($this->config, $key, $default);
  }

  /**
   * Get service from container
   */
  public function make(string $abstract): mixed
  {
    return $this->container->make($abstract);
  }

  /**
   * Get router instance
   */
  public function router(): Router
  {
    return $this->router;
  }

  /**
   * Get database handler
   */
  public function database(): Handler
  {
    return $this->database;
  }


  /**
   * Get base path
   */
  public function basePath(): string
  {
    return $this->basePath;
  }

  /**
   * Check if application is in debug mode
   */
  public function isDebug(): bool
  {
    return $this->config['app']['debug'];
  }

  /**
   * Get application environment
   */
  public function environment(): string
  {
    return $this->config['app']['env'];
  }
}
