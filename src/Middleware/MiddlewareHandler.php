<?php

namespace ApnaPHP\Middleware;

use ApnaPHP\Routing\Request;
use ApnaPHP\Routing\Response;

/**
 * ApnaPHP Middleware Handler
 * 
 * Handles middleware execution for normal pages (Next.js 15 style)
 * Supports hierarchical middleware system
 */
class MiddlewareHandler
{
  private array $middleware = [];
  private string $appPath;

  public function __construct(string $appPath)
  {
    $this->appPath = $appPath;
  }

  /**
   * Load middleware for a given route path
   */
  public function loadMiddlewareForRoute(string $routePath): array
  {
    $middleware = [];
    $pathSegments = explode('/', trim($routePath, '/'));

    // Always check for root middleware first
    $rootMiddleware = $this->appPath . '/middleware.apna.php';
    if (file_exists($rootMiddleware)) {
      $middleware[] = $rootMiddleware;
    }

    // Build path from root to current directory
    $currentPath = $this->appPath;

    foreach ($pathSegments as $segment) {
      if (empty($segment)) continue;

      $currentPath .= '/' . $segment;
      $middlewareFile = $currentPath . '/middleware.apna.php';

      if (file_exists($middlewareFile)) {
        $middleware[] = $middlewareFile;
      }
    }

    return $middleware;
  }

  /**
   * Execute middleware chain
   */
  public function executeMiddleware(array $middlewareFiles, Request $request): ?Response
  {
    foreach ($middlewareFiles as $middlewareFile) {
      $result = $this->executeMiddlewareFile($middlewareFile, $request);

      // If middleware returns a Response, stop execution
      if ($result instanceof Response) {
        return $result;
      }
    }

    return null; // No middleware returned a response, continue to page
  }

  /**
   * Execute a single middleware file
   */
  private function executeMiddlewareFile(string $middlewareFile, Request $request): mixed
  {
    // Create isolated scope for middleware execution
    $app = $GLOBALS['app'] ?? null;

    $result = (function () use ($middlewareFile, $request, $app) {
      // Make request and app available globally
      $GLOBALS['request'] = $request;
      $GLOBALS['app'] = $app;

      // Load global helpers for middleware
      require_once __DIR__ . '/../Support/GlobalHelpers.php';

      // Start output buffering to capture any direct output
      ob_start();

      // Include the middleware file and capture its return value
      $middlewareResult = include $middlewareFile;

      // Get any captured output
      $output = ob_get_clean();

      // If middleware returned a Response object, return it
      if ($middlewareResult instanceof Response) {
        return $middlewareResult;
      }

      // If there's output, return it as HTML response
      if (!empty($output)) {
        return Response::html($output);
      }

      return null;
    })();

    return $result;
  }

  /**
   * Get all middleware files for a route
   */
  public function getMiddlewareForRoute(string $routePath): array
  {
    return $this->loadMiddlewareForRoute($routePath);
  }
}