<?php

namespace ApnaPHP\Routing;

use ApnaPHP\Support\Helpers;
use ApnaPHP\Middleware\MiddlewareHandler;
use Symfony\Component\Finder\Finder;

/**
 * ApnaPHP Router
 * 
 * File-based routing system inspired by Next.js App Router
 * Supports dynamic routes, nested layouts, and 404 handling
 */
class Router
{
  private string $routesPath;
  private array $routes = [];
  private array $layouts = [];
  private array $notFoundHandlers = [];
  private bool $routesLoaded = false;
  private MiddlewareHandler $middlewareHandler;

  public function __construct(string $routesPath)
  {
    $this->routesPath = $routesPath;
    $this->middlewareHandler = new MiddlewareHandler($routesPath);
    $this->loadRoutes();
  }

  /**
   * Load all routes from the routes directory
   */
  private function loadRoutes(): void
  {
    if ($this->routesLoaded || !is_dir($this->routesPath)) {
      return;
    }

    $finder = new Finder();
    $finder->files()
      ->in($this->routesPath)
      ->name('*.apna.php')
      ->sortByName();

    foreach ($finder as $file) {
      $this->loadRouteFile($file->getPathname());
    }

    $this->routesLoaded = true;
  }

  /**
   * Load a single route file
   */
  private function loadRouteFile(string $filePath): void
  {
    // Normalize path separators
    $filePath = str_replace('\\', '/', $filePath);
    $routesPath = str_replace('\\', '/', $this->routesPath);

    $relativePath = str_replace($routesPath . '/', '', $filePath);
    $relativePath = str_replace('.apna.php', '', $relativePath);

    // Check for special files first (before converting to route)
    if (str_ends_with($relativePath, '/not-found') || $relativePath === 'not-found') {
      // Don't register not-found files as routes
      // They are handled by the 404 system
      return;
    }

    // Convert file path to route pattern
    $route = $this->filePathToRoute($relativePath);

    // Determine route type
    if (str_ends_with($relativePath, '/layout')) {
      $this->layouts[$route] = $filePath;
    } else {
      $this->routes[$route] = $filePath;
    }
  }

  /**
   * Convert file path to route pattern
   */
  private function filePathToRoute(string $filePath): string
  {
    // Remove 'page' from the end if it exists (only for regular routes)
    if (!str_contains($filePath, 'api/')) {
      $filePath = preg_replace('/\/page$/', '', $filePath);
    } else {
      // For API routes, remove 'route' from the end
      $filePath = preg_replace('/\/route$/', '', $filePath);
    }

    // Convert [param] to :param for dynamic routes
    $filePath = preg_replace('/\[([^\]]+)\]/', ':$1', $filePath);

    // Convert (group) to empty string for route groups
    $filePath = preg_replace('/\([^)]+\)/', '', $filePath);

    // Clean up path
    $filePath = '/' . trim($filePath, '/');

    // Special case: if the file is just 'page' (root), return '/'
    if ($filePath === '/page' || $filePath === '/') {
      return '/';
    }

    return rtrim($filePath, '/');
  }

  /**
   * Dispatch request to appropriate route
   */
  public function dispatch(Request $request = null): Response
  {
    if (!$request) {
      $request = Request::createFromGlobals();
    }

    // Check for maintenance mode (framework default)
    if ($this->isMaintenanceMode()) {
      return $this->handleMaintenanceMode();
    }

    $path = $request->path();
    $method = $request->method();

    // Try to find exact route match first
    $route = $this->findExactRoute($path);

    if ($route) {
      return $this->handleRoute($route, $request);
    }

    // Try to find dynamic route match
    $route = $this->findDynamicRoute($path);

    if ($route) {
      return $this->handleRoute($route, $request, $path);
    }

    // Handle 404
    return $this->handle404($request);
  }

  /**
   * Find exact route match
   */
  private function findExactRoute(string $path): ?string
  {
    $path = $path === '/' ? '/' : rtrim($path, '/');
    return $this->routes[$path] ?? null;
  }

  /**
   * Find dynamic route match
   */
  private function findDynamicRoute(string $path): ?string
  {
    $path = $path === '/' ? '/' : rtrim($path, '/');
    $pathSegments = explode('/', trim($path, '/'));

    foreach ($this->routes as $pattern => $filePath) {
      if ($this->matchesPattern($pattern, $pathSegments)) {
        return $filePath;
      }
    }

    return null;
  }

  /**
   * Check if path matches route pattern
   */
  private function matchesPattern(string $pattern, array $pathSegments): bool
  {
    // Special case: root route should only match root path
    if ($pattern === '/' && count($pathSegments) === 1 && empty($pathSegments[0])) {
      return true;
    }

    // Special case: root route should not match non-root paths
    if ($pattern === '/' && count($pathSegments) > 0 && !empty($pathSegments[0])) {
      return false;
    }

    $patternSegments = explode('/', trim($pattern, '/'));

    if (count($patternSegments) !== count($pathSegments)) {
      return false;
    }

    for ($i = 0; $i < count($patternSegments); $i++) {
      $patternSegment = $patternSegments[$i];
      $pathSegment = $pathSegments[$i];

      // Skip route groups (empty segments) - but only if both are empty
      if (empty($patternSegment) && empty($pathSegment)) {
        continue;
      }

      // If pattern segment is empty but path segment is not, no match
      if (empty($patternSegment) && !empty($pathSegment)) {
        return false;
      }

      // Check for dynamic parameter
      if (str_starts_with($patternSegment, ':')) {
        continue; // Dynamic parameter matches any value
      }

      // Check for exact match
      if ($patternSegment !== $pathSegment) {
        return false;
      }
    }

    return true;
  }

  /**
   * Extract parameters from dynamic route
   */
  private function extractParameters(string $pattern, string $path): array
  {
    $patternSegments = explode('/', trim($pattern, '/'));
    $pathSegments = explode('/', trim($path, '/'));
    $params = [];

    for ($i = 0; $i < count($patternSegments); $i++) {
      $patternSegment = $patternSegments[$i];

      if (str_starts_with($patternSegment, ':')) {
        $paramName = substr($patternSegment, 1);
        $params[$paramName] = $pathSegments[$i] ?? null;
      }
    }

    return $params;
  }

  /**
   * Handle route execution
   */
  private function handleRoute(string $filePath, Request $request, string $path = null): Response
  {
    // Extract parameters if this is a dynamic route
    if ($path) {
      $pattern = $this->getPatternForFile($filePath);
      if ($pattern) {
        $params = $this->extractParameters($pattern, $path);
        $request->setParams($params);
      }
    }

    // Check if this is a layout file
    if (str_ends_with($filePath, '/layout.apna.php')) {
      // Layout files should not be executed directly
      // They are handled by the Layout system
      return Response::html('<!-- Layout file: ' . basename($filePath) . ' -->');
    }

    // Check if this is an API route
    if ($this->isApiRoute($filePath)) {
      return $this->handleApiRoute($filePath, $request);
    }

    // Execute middleware for regular routes (Next.js 15 style)
    $middlewareFiles = $this->middlewareHandler->loadMiddlewareForRoute($request->path());
    $middlewareResponse = $this->middlewareHandler->executeMiddleware($middlewareFiles, $request);

    if ($middlewareResponse instanceof Response) {
      return $middlewareResponse;
    }

    // Execute route with layout system
    return $this->executeRouteWithLayouts($filePath, $request);
  }


  /**
   * Check if this is an API route
   */
  private function isApiRoute(string $filePath): bool
  {
    // Normalize path separators for cross-platform compatibility
    $normalizedPath = str_replace('\\', '/', $filePath);
    return str_contains($normalizedPath, '/api/') && str_ends_with($normalizedPath, '/route.apna.php');
  }

  /**
   * Handle API route with method-based function calls
   */
  private function handleApiRoute(string $filePath, Request $request): Response
  {
    console_info("Handling API route: {$filePath}", ['path' => $request->path(), 'method' => $request->method()]);

    // Load the API route file
    $apiHandler = $this->loadApiHandler($filePath);

    if (!$apiHandler) {
      console_error("API handler not found for: {$filePath}");
      return Response::json([
        'error' => 'Not Found',
        'message' => 'The requested API endpoint was not found',
        'path' => $request->path()
      ], 404);
    }

    $method = strtoupper($request->method());
    $handlerMethod = $method;
    console_debug("Looking for method: {$handlerMethod}");

    // Check if the method handler exists
    if (!method_exists($apiHandler, $handlerMethod)) {
      console_error("Method not found: {$handlerMethod}", ['available_methods' => get_class_methods($apiHandler)]);
      return Response::json([
        'error' => 'Method Not Allowed',
        'message' => "The {$method} method is not allowed for this endpoint",
        'path' => $request->path(),
        'method' => $method
      ], 405);
    }

    console_success("Method found: {$handlerMethod}");

    try {
      // Apply middleware if any
      $middleware = $this->getApiMiddleware($filePath);
      if ($middleware) {
        $middlewareResponse = $this->applyMiddleware($middleware, $request, function ($req) use ($apiHandler, $handlerMethod) {
          return $apiHandler->$handlerMethod($req);
        });

        if ($middlewareResponse instanceof Response) {
          return $middlewareResponse;
        }
      }

      // Call the method handler
      $result = $apiHandler->$handlerMethod($request);

      // Handle different return types
      if ($result instanceof Response) {
        return $result;
      }

      if (is_array($result) || is_object($result)) {
        return Response::json($result);
      }

      if (is_string($result)) {
        return Response::json(['data' => $result]);
      }

      return Response::json(['data' => null]);
    } catch (\Exception $e) {
      $isDebugMode = env('APP_DEBUG', false);

      $errorResponse = [
        'error' => 'Internal Server Error',
        'message' => 'An unexpected error occurred while processing your request',
        'path' => $request->path(),
        'method' => $request->method()
      ];

      // Only show detailed error information in debug mode
      if ($isDebugMode) {
        $errorResponse['details'] = $e->getMessage();
        $errorResponse['file'] = $e->getFile();
        $errorResponse['line'] = $e->getLine();

        // Convert trace to array of objects for better readability
        $traceArray = [];
        foreach ($e->getTrace() as $index => $trace) {
          $traceArray[] = [
            'step' => $index,
            'file' => $trace['file'] ?? 'Unknown',
            'line' => $trace['line'] ?? 0,
            'function' => $trace['function'] ?? 'Unknown',
            'class' => $trace['class'] ?? null,
            'type' => $trace['type'] === '->' ? 'instance_method' : ($trace['type'] === '::' ? 'static_method' : $trace['type']),
            'args' => isset($trace['args']) ? array_map(function ($arg) {
              if (is_object($arg)) {
                return get_class($arg);
              } elseif (is_array($arg)) {
                return 'Array(' . count($arg) . ')';
              } elseif (is_string($arg)) {
                return strlen($arg) > 50 ? substr($arg, 0, 50) . '...' : $arg;
              }
              return gettype($arg);
            }, $trace['args']) : []
          ];
        }
        $errorResponse['trace'] = $traceArray;
      }

      return Response::json($errorResponse, 500);
    }
  }

  /**
   * Load API handler class
   */
  private function loadApiHandler(string $filePath)
  {
    if (!file_exists($filePath)) {
      console_error("API handler file not found: {$filePath}");
      return null;
    }

    // Extract class name from file path
    $className = $this->getApiClassName($filePath);
    console_debug("Generated class name: {$className}", ['file' => $filePath]);

    // Include the file
    include_once $filePath;

    // Check if class exists with namespace
    $fullClassName = $this->getFullClassName($filePath, $className);
    console_debug("Generated full class name: {$fullClassName}", ['file' => $filePath]);

    if (!class_exists($fullClassName)) {
      console_warning("Class not found with namespace: {$fullClassName}");
      // Try without namespace as fallback
      if (!class_exists($className)) {
        console_error("Class not found without namespace either: {$className}");
        return null;
      }
      console_success("Using class without namespace: {$className}");
      $fullClassName = $className;
    } else {
      console_success("Class found with namespace: {$fullClassName}");
    }

    try {
      $instance = new $fullClassName();
      console_success("API handler instantiated successfully: {$fullClassName}");
      return $instance;
    } catch (\Exception $e) {
      console_error("Failed to instantiate API handler: {$fullClassName}", ['error' => $e->getMessage()]);
      return null;
    }
  }

  /**
   * Get API class name from file path
   */
  private function getApiClassName(string $filePath): string
  {
    // Convert file path to class name
    // e.g., /app/api/users/route.apna.php -> UsersHandler

    // Normalize both paths to use forward slashes
    $normalizedFilePath = str_replace('\\', '/', $filePath);
    $normalizedRoutesPath = str_replace('\\', '/', $this->routesPath);

    $path = str_replace($normalizedRoutesPath . '/', '', $normalizedFilePath);
    $path = str_replace('/route.apna.php', '', $path);
    $path = str_replace('/', '\\', $path);

    // Remove 'api' from the beginning (for root API route)
    if ($path === 'api') {
      $path = '';
    } else {
      $path = str_replace('api\\', '', $path);
    }

    // Remove 'app' prefix if it exists
    $path = preg_replace('/^app\\\\/', '', $path);

    // Remove square brackets from dynamic route parameters
    $path = preg_replace('/\[([^\]]+)\]/', '$1', $path);

    // Replace hyphens with spaces for camelCase (keep underscores as separators)
    $path = str_replace('-', ' ', $path);

    $parts = explode('\\', $path);
    $className = '';

    foreach ($parts as $part) {
      if (!empty($part)) {
        // Convert to camelCase
        $part = str_replace(' ', '', ucwords($part));
        $className .= $part;
      }
    }

    return $className . 'Handler';
  }

  /**
   * Get full class name with namespace from file path
   */
  private function getFullClassName(string $filePath, string $className): string
  {
    // Convert file path to namespace
    // e.g., /app/api/console/test/route.apna.php -> App\Api\Console\Test

    // Normalize both paths to use forward slashes
    $normalizedFilePath = str_replace('\\', '/', $filePath);
    $normalizedRoutesPath = str_replace('\\', '/', $this->routesPath);

    $path = str_replace($normalizedRoutesPath . '/', '', $normalizedFilePath);
    $path = str_replace('/route.apna.php', '', $path);
    $path = str_replace('/', '\\', $path);

    // Remove 'api' from the beginning (for root API route)
    if ($path === 'api') {
      $path = '';
    } else {
      $path = str_replace('api\\', '', $path);
    }

    // Remove 'app' prefix if it exists
    $path = preg_replace('/^app\\\\/', '', $path);

    // Remove square brackets from dynamic route parameters
    $path = preg_replace('/\[([^\]]+)\]/', '$1', $path);

    // Replace hyphens with spaces for camelCase (keep underscores as separators)
    $path = str_replace('-', ' ', $path);

    $parts = explode('\\', $path);
    $namespace = '';

    foreach ($parts as $part) {
      if (!empty($part)) {
        // Convert to camelCase
        $part = str_replace(' ', '', ucwords($part));
        $namespace .= $part . '\\';
      }
    }

    // Remove trailing backslash
    $namespace = rtrim($namespace, '\\');

    // Add App\Api prefix for API routes
    if (empty($namespace)) {
      // Root API route
      $fullNamespace = 'App\\Api';
    } else {
      $fullNamespace = 'App\\Api\\' . $namespace;
    }

    return $fullNamespace . '\\' . $className;
  }

  /**
   * Get hierarchical middleware for any route (regular or API)
   */
  private function getHierarchicalMiddleware(string $filePath): ?array
  {
    $middlewareStack = [];

    // Normalize path separators
    $filePath = str_replace('\\', '/', $filePath);
    $routesPath = str_replace('\\', '/', $this->routesPath);

    // Get the directory path relative to routes path
    $relativePath = str_replace($routesPath . '/', '', dirname($filePath));

    // Handle case where filePath is exactly the routesPath (root level)
    if ($relativePath === dirname($filePath)) {
      $relativePath = '';
    }

    $pathParts = explode('/', $relativePath);

    // Build path from root to current directory
    $currentPath = $routesPath;

    foreach ($pathParts as $part) {
      if (empty($part)) continue; // Skip empty parts

      $currentPath .= '/' . $part;
      $middlewareFile = $currentPath . '/middleware.apna.php';

      if (file_exists($middlewareFile)) {
        $middleware = $this->loadMiddlewareFile($middlewareFile);
        if ($middleware) {
          $middlewareStack = array_merge($middlewareStack, $middleware);
        }
      }
    }

    return !empty($middlewareStack) ? $middlewareStack : null;
  }

  /**
   * Get hierarchical middleware for API routes (alias for getHierarchicalMiddleware)
   */
  private function getApiMiddleware(string $filePath): ?array
  {
    return $this->getHierarchicalMiddleware($filePath);
  }

  /**
   * Load middleware from middleware.apna.php file
   */
  private function loadMiddlewareFile(string $filePath): ?array
  {
    if (!file_exists($filePath)) {
      return null;
    }

    // Include the middleware file
    $middleware = include $filePath;

    // If it's a class, instantiate it
    if (is_string($middleware) && class_exists($middleware)) {
      return [new $middleware()];
    }

    // If it's an array of class names, instantiate them
    if (is_array($middleware)) {
      $instances = [];
      foreach ($middleware as $item) {
        if (is_string($item) && class_exists($item)) {
          $instances[] = new $item();
        } elseif (is_object($item)) {
          $instances[] = $item;
        }
      }
      return $instances;
    }

    return null;
  }

  /**
   * Apply middleware to API route
   */
  private function applyMiddleware(array $middleware, Request $request, callable $handler): Response
  {
    $middlewareStack = $middleware;
    $middlewareStack[] = $handler;

    $index = 0;

    $next = function ($req) use (&$middlewareStack, &$index) {
      if ($index >= count($middlewareStack)) {
        return Response::json(['error' => 'No response from middleware stack'], 500);
      }

      $current = $middlewareStack[$index++];

      if (is_object($current)) {
        // Try different handler methods
        $handlerMethods = ['handle', 'handleCORS', 'handleSecurity', 'handleLogging', 'handleDebug', 'handleAuth', 'handleActivity', 'handlePermissions', 'handleCustom', 'handleRateLimit', 'handleVersioning'];

        foreach ($handlerMethods as $method) {
          if (method_exists($current, $method)) {
            return $current->$method($req, $this->createNextHandler($middlewareStack, $index));
          }
        }

        // Fallback to handle method if it exists
        if (method_exists($current, 'handle')) {
          return $current->handle($req, $this->createNextHandler($middlewareStack, $index));
        }
      } elseif (is_string($current)) {
        // Load middleware class
        $middlewareClass = "App\\Middleware\\{$current}";
        if (class_exists($middlewareClass)) {
          $middlewareInstance = new $middlewareClass();
          return $middlewareInstance->handle($req, $this->createNextHandler($middlewareStack, $index));
        }
      } elseif (is_callable($current)) {
        return $current($req);
      }

      return Response::json(['error' => 'Invalid middleware'], 500);
    };

    return $next($request);
  }

  /**
   * Create next handler for middleware
   */
  private function createNextHandler(array $middlewareStack, int $index): callable
  {
    return function ($req) use ($middlewareStack, $index) {
      if ($index >= count($middlewareStack)) {
        return Response::json(['error' => 'No response from middleware stack'], 500);
      }

      $current = $middlewareStack[$index];

      if (is_object($current)) {
        // Try different handler methods
        $handlerMethods = ['handle', 'handleCORS', 'handleSecurity', 'handleLogging', 'handleDebug', 'handleAuth', 'handleActivity', 'handlePermissions', 'handleCustom', 'handleRateLimit', 'handleVersioning'];

        foreach ($handlerMethods as $method) {
          if (method_exists($current, $method)) {
            return $current->$method($req, $this->createNextHandler($middlewareStack, $index + 1));
          }
        }

        // Fallback to handle method if it exists
        if (method_exists($current, 'handle')) {
          return $current->handle($req, $this->createNextHandler($middlewareStack, $index + 1));
        }
      } elseif (is_string($current)) {
        $middlewareClass = "App\\Middleware\\{$current}";
        if (class_exists($middlewareClass)) {
          $middlewareInstance = new $middlewareClass();
          return $middlewareInstance->handle($req, $this->createNextHandler($middlewareStack, $index + 1));
        }
      } elseif (is_callable($current)) {
        return $current($req);
      }

      return Response::json(['error' => 'Invalid middleware'], 500);
    };
  }

  /**
   * Get pattern for a file path
   */
  private function getPatternForFile(string $filePath): ?string
  {
    foreach ($this->routes as $pattern => $routeFilePath) {
      if ($routeFilePath === $filePath) {
        return $pattern;
      }
    }
    return null;
  }

  /**
   * Execute route with Next.js 15 style layout system
   */
  private function executeRouteWithLayouts(string $filePath, Request $request): Response
  {
    // Start with default metadata
    $finalMetadata = \ApnaPHP\Support\Metadata::createDefault();

    // Get all layouts for this route (hierarchical)
    $layouts = $this->getLayoutsForRoute($filePath);

    // Apply layout metadata hierarchically (from outermost to innermost)
    // Each layout builds upon the previous one
    foreach ($layouts as $layoutPath) {
      // Execute layout to get its metadata
      $layoutMetadata = $this->executeLayoutForMetadata($layoutPath, $request);

      // Merge layout metadata with current metadata (layout overrides current)
      if ($layoutMetadata) {
        $finalMetadata = $finalMetadata->merge($layoutMetadata);
      }
    }

    // Execute the page to get its metadata
    $pageMetadata = $this->executePageForMetadata($filePath, $request);

    // Merge page metadata with layout metadata (page overrides layout)
    if ($pageMetadata) {
      $finalMetadata = $finalMetadata->merge($pageMetadata);
    }

    // Set the final merged metadata
    \ApnaPHP\Support\Helpers::setMetadata($finalMetadata);

    // Get the page content (without allowing metadata override)
    $pageContent = $this->executeRouteFileForContent($filePath, $request);

    // If it's already a Response (like redirect), return it as-is
    if ($pageContent instanceof Response) {
      return $pageContent;
    }

    // Start with page content
    $content = $pageContent;

    // Apply layouts from innermost to outermost (reverse order)
    foreach (array_reverse($layouts) as $layoutPath) {
      $content = $this->executeLayoutFileForContent($layoutPath, $request, $content);
    }

    // Get final metadata and inject into HTML
    $metadata = \ApnaPHP\Support\Helpers::getMetadata();
    if ($metadata) {
      $content = $this->injectMetadata($content, $metadata);
    }

    return Response::html($content);
  }

  /**
   * Execute route file for content only (prevents metadata override)
   */
  private function executeRouteFileForContent(string $filePath, Request $request): mixed
  {
    // Store current metadata
    $currentMetadata = \ApnaPHP\Support\Helpers::getMetadata();

    // Set a flag to prevent metadata override during content generation
    $GLOBALS['_APNAPHP_CONTENT_GENERATION'] = true;

    // Execute the route file
    $result = $this->executeRouteFile($filePath, $request);

    // Clear the flag
    unset($GLOBALS['_APNAPHP_CONTENT_GENERATION']);

    // Restore metadata (prevent page from overriding merged metadata)
    \ApnaPHP\Support\Helpers::setMetadata($currentMetadata);

    return $result;
  }

  /**
   * Execute layout file for content only (prevents metadata override)
   */
  private function executeLayoutFileForContent(string $layoutPath, Request $request, string $children): string
  {
    // Store current metadata
    $currentMetadata = \ApnaPHP\Support\Helpers::getMetadata();

    // Set a flag to prevent metadata override during content generation
    $GLOBALS['_APNAPHP_CONTENT_GENERATION'] = true;

    // Execute the layout file
    $result = $this->executeLayoutFile($layoutPath, $request, $children);

    // Clear the flag
    unset($GLOBALS['_APNAPHP_CONTENT_GENERATION']);

    // Restore metadata (prevent layout from overriding merged metadata)
    \ApnaPHP\Support\Helpers::setMetadata($currentMetadata);

    return $result;
  }

  /**
   * Execute page for metadata only (returns metadata object)
   */
  private function executePageForMetadata(string $filePath, Request $request): ?\ApnaPHP\Support\Metadata
  {
    if (!file_exists($filePath)) {
      return null;
    }

    // Store current metadata
    $currentMetadata = \ApnaPHP\Support\Helpers::getMetadata();

    // Create a new empty metadata instance for this page
    $pageMetadata = new \ApnaPHP\Support\Metadata();
    \ApnaPHP\Support\Helpers::setMetadata($pageMetadata);

    // Execute the page file to get its metadata
    ob_start();
    $this->executeRouteFile($filePath, $request);
    ob_end_clean();

    // Get the page's metadata
    $newMetadata = \ApnaPHP\Support\Helpers::getMetadata();

    // Restore current metadata
    if ($currentMetadata) {
      \ApnaPHP\Support\Helpers::setMetadata($currentMetadata);
    } else {
      \ApnaPHP\Support\Helpers::setMetadata(new \ApnaPHP\Support\Metadata());
    }

    return $newMetadata;
  }

  /**
   * Execute layout for metadata only (returns metadata object)
   */
  private function executeLayoutForMetadata(string $layoutPath, Request $request): ?\ApnaPHP\Support\Metadata
  {
    if (!file_exists($layoutPath)) {
      return null;
    }

    // Store current metadata
    $currentMetadata = \ApnaPHP\Support\Helpers::getMetadata();

    // Create a new empty metadata instance for this layout
    $layoutMetadata = new \ApnaPHP\Support\Metadata();
    \ApnaPHP\Support\Helpers::setMetadata($layoutMetadata);

    // Execute the layout file to get its metadata
    ob_start();
    $this->executeRouteFile($layoutPath, $request);
    ob_end_clean();

    // Get the layout's metadata
    $newMetadata = \ApnaPHP\Support\Helpers::getMetadata();

    // Restore current metadata
    if ($currentMetadata) {
      \ApnaPHP\Support\Helpers::setMetadata($currentMetadata);
    } else {
      \ApnaPHP\Support\Helpers::setMetadata(new \ApnaPHP\Support\Metadata());
    }

    return $newMetadata;
  }

  /**
   * Execute layout metadata (for hierarchical metadata merging)
   */
  private function executeLayoutMetadata(string $layoutPath, Request $request): void
  {
    if (!file_exists($layoutPath)) {
      return;
    }

    // Store current metadata
    $currentMetadata = \ApnaPHP\Support\Helpers::getMetadata();

    // Create a new empty metadata instance for this layout
    $layoutMetadata = new \ApnaPHP\Support\Metadata();
    \ApnaPHP\Support\Helpers::setMetadata($layoutMetadata);

    // Execute the layout file to get its metadata
    ob_start();
    $this->executeRouteFile($layoutPath, $request);
    ob_end_clean();

    // Get the layout's metadata
    $newMetadata = \ApnaPHP\Support\Helpers::getMetadata();

    if ($newMetadata && $currentMetadata) {
      // Merge new layout metadata into current metadata (accumulate layouts)
      $mergedMetadata = $newMetadata->merge($currentMetadata);
      \ApnaPHP\Support\Helpers::setMetadata($mergedMetadata);
    } elseif ($newMetadata) {
      // If no current metadata, use layout metadata
      \ApnaPHP\Support\Helpers::setMetadata($newMetadata);
    }
  }

  /**
   * Get all layouts for a route (hierarchical)
   */
  private function getLayoutsForRoute(string $filePath): array
  {
    $layouts = [];

    // Normalize path separators
    $filePath = str_replace('\\', '/', $filePath);
    $routesPath = str_replace('\\', '/', $this->routesPath);

    // Get the directory path relative to routes path
    $relativePath = str_replace($routesPath . '/', '', dirname($filePath));

    // Handle case where filePath is exactly the routesPath (root level)
    if ($relativePath === dirname($filePath)) {
      $relativePath = '';
    }

    $pathParts = explode('/', $relativePath);

    // Build path from root to current directory
    $currentPath = $routesPath;

    // Always check for root layout first
    $rootLayoutFile = $currentPath . '/layout.apna.php';
    if (file_exists($rootLayoutFile)) {
      $layouts[] = $rootLayoutFile;
    }

    foreach ($pathParts as $part) {
      if (empty($part)) continue; // Skip empty parts

      $currentPath .= '/' . $part;
      $layoutFile = $currentPath . '/layout.apna.php';

      if (file_exists($layoutFile)) {
        $layouts[] = $layoutFile;
      }
    }

    return $layouts;
  }

  /**
   * Execute layout file with children content
   */
  private function executeLayoutFile(string $layoutPath, Request $request, string $children): string
  {
    // Create isolated scope for layout execution
    $app = $GLOBALS['app'] ?? null;

    $result = (function () use ($layoutPath, $request, $app, $children) {
      // Make request and children available globally
      $GLOBALS['request'] = $request;
      $GLOBALS['app'] = $app;
      $GLOBALS['children'] = $children;

      // Start output buffering to capture HTML output
      ob_start();

      // Include the layout file
      include $layoutPath;

      // Get the captured output
      $html = ob_get_clean();

      return $html;
    })();

    return $result;
  }

  /**
   * Inject metadata into HTML content
   */
  private function injectMetadata(string $content, \ApnaPHP\Support\Metadata $metadata): string
  {
    // Generate only metadata HTML (not complete head)
    $metadataHtml = $metadata->render();

    // Check if content has a <head> tag (but not <header>)
    // Use word boundary to avoid matching <header>
    if (preg_match('/<head[\s>]/i', $content)) {
      // Inject metadata into existing <head> tag
      // Use word boundary to ensure we only match <head>, not <header>
      $content = preg_replace(
        '/(<head[\s>])/i',
        '$1' . "\n    " . $metadataHtml,
        $content,
        1  // Only replace first occurrence
      );
    } else {
      // Add <head> tag with metadata if it doesn't exist
      $headContent = "<head>\n    " . $metadataHtml . "\n</head>";

      // Try to inject before <body> tag
      if (preg_match('/<body[\s>]/i', $content)) {
        $content = preg_replace(
          '/(<body[\s>])/i',
          $headContent . "\n$1",
          $content,
          1  // Only replace first occurrence
        );
      } else {
        // If no <body> tag, add head at the beginning
        $content = $headContent . "\n" . $content;
      }
    }

    return $content;
  }


  /**
   * Execute route file
   */
  private function executeRouteFile(string $filePath, Request $request): mixed
  {
    // Create isolated scope for route execution
    $app = $GLOBALS['app'] ?? null;

    $result = (function () use ($filePath, $request, $app) {
      // Make request available globally
      $GLOBALS['request'] = $request;
      $GLOBALS['app'] = $app;

      // Load global helpers for pages
      require_once __DIR__ . '/../Support/GlobalHelpers.php';

      // Start output buffering to capture HTML output
      ob_start();

      // Include the route file and capture its return value
      $routeResult = include $filePath;

      // Get the captured output
      $html = ob_get_clean();

      // If the file returned a Response object, return it
      if ($routeResult instanceof Response) {
        return $routeResult;
      }

      // If the file returned a callable (function), call it with the request
      if (is_callable($routeResult)) {
        return $routeResult($request);
      }

      // If we have HTML output, return it as a string (for layout processing)
      if (!empty($html)) {
        return $html;
      }

      // If the file returned something else, return it
      return $html;
    })();

    // Handle different return types
    if ($result instanceof Response) {
      return $result;
    }

    if (is_callable($result)) {
      return $result($request);
    }

    if (is_array($result) || is_object($result)) {
      return Response::json($result);
    }

    if (is_string($result)) {
      return $result; // Return string directly for layout processing
    }

    return Response::html('');
  }

  /**
   * Handle 404 errors with Next.js 15 style not-found system
   */
  private function handle404(Request $request): Response
  {
    $path = $request->path();

    // Check if this is an API route - return JSON for API 404s
    if (str_starts_with($path, '/api/') || $path === '/api') {
      return Response::json([
        'error' => 'Not Found',
        'message' => 'The requested API endpoint was not found',
        'path' => $path
      ], 404);
    }

    // Find appropriate 404 handler using hierarchical system
    $notFoundHandler = $this->findNotFoundHandler($path);

    if ($notFoundHandler) {
      // Execute the not-found page with layout system
      $response = $this->executeRouteWithLayouts($notFoundHandler, $request);
      return $response->status(404);
    }

    // Default 404 response
    return Response::html($this->load404Template('Page Not Found', 'This page could not be found.'))->status(404);
  }

  /**
   * Find appropriate 404 handler for path (Next.js 15 style)
   */
  private function findNotFoundHandler(string $path): ?string
  {
    $pathSegments = explode('/', trim($path, '/'));

    // Normalize path separators
    $routesPath = str_replace('\\', '/', $this->routesPath);

    // Try to find handler at each level (hierarchical)
    while (!empty($pathSegments)) {
      $currentPath = '/' . implode('/', $pathSegments);
      $handlerFile = $routesPath . $currentPath . '/not-found.apna.php';

      if (file_exists($handlerFile)) {
        return $handlerFile;
      }

      array_pop($pathSegments);
    }

    // Try root level handler
    $rootHandler = $routesPath . '/not-found.apna.php';
    if (file_exists($rootHandler)) {
      return $rootHandler;
    }

    return null;
  }

  /**
   * Get all registered routes
   */
  public function getRoutes(): array
  {
    return $this->routes;
  }

  /**
   * Get all layouts
   */
  public function getLayouts(): array
  {
    return $this->layouts;
  }

  /**
   * Get all 404 handlers
   */
  public function getNotFoundHandlers(): array
  {
    return $this->notFoundHandlers;
  }

  /**
   * Reload routes (useful for development)
   */
  public function reload(): void
  {
    $this->routes = [];
    $this->layouts = [];
    $this->notFoundHandlers = [];
    $this->routesLoaded = false;
    $this->loadRoutes();
  }

  /**
   * Load and process 404 template
   */
  private function load404Template(string $title, string $message): string
  {
    $templatePath = __DIR__ . '/../../templates/404.html';

    if (!file_exists($templatePath)) {
      // Fallback to inline template if file doesn't exist
      return $this->getFallback404Template($title, $message);
    }

    $template = file_get_contents($templatePath);

    // Replace placeholders
    $template = str_replace('{{TITLE}}', htmlspecialchars($title), $template);
    $template = str_replace('{{MESSAGE}}', htmlspecialchars($message), $template);

    return $template;
  }

  /**
   * Fallback 404 template if file doesn't exist
   */
  private function getFallback404Template(string $title, string $message): string
  {
    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - ' . htmlspecialchars($title) . '</title>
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
        <span class="error-code">404</span>
        <div class="separator"></div>
        <span class="error-message">' . htmlspecialchars($message) . '</span>
    </div>
</body>
</html>';
  }

  /**
   * Check if maintenance mode is enabled
   */
  private function isMaintenanceMode(): bool
  {
    // Check environment variable
    $maintenanceMode = env('MAINTENANCE_MODE', false);

    // Convert string 'true' to boolean
    if (is_string($maintenanceMode)) {
      $maintenanceMode = strtolower($maintenanceMode) === 'true';
    }

    return (bool) $maintenanceMode;
  }

  /**
   * Handle maintenance mode
   */
  private function handleMaintenanceMode(): Response
  {
    // Load 503 template
    $templatePath = __DIR__ . '/../../templates/503.html';

    if (file_exists($templatePath)) {
      $html = file_get_contents($templatePath);
      $html = str_replace('{{TITLE}}', 'Site Under Maintenance', $html);
      $html = str_replace('{{MESSAGE}}', 'We are currently performing scheduled maintenance. Please check back later.', $html);
    } else {
      // Fallback template
      $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 - Site Under Maintenance</title>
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
        <span class="error-code">503</span>
        <div class="separator"></div>
        <span class="error-message">We are currently performing scheduled maintenance. Please check back later.</span>
    </div>
</body>
</html>';
    }

    return Response::html($html)->status(503);
  }
}
