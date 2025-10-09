<?php

namespace ApnaPHP\Core;

use ApnaPHP\Routing\Request;
use ApnaPHP\Routing\Response;
use ApnaPHP\Routing\Router;
use ApnaPHP\Support\Helpers;

/**
 * ApnaPHP Kernel
 * 
 * Handles HTTP requests and responses
 * Manages middleware and request lifecycle
 */
class Kernel
{
  private Application $app;
  private array $middleware = [];
  private array $globalMiddleware = [];

  public function __construct(Application $app)
  {
    $this->app = $app;
    $this->registerGlobalMiddleware();
  }

  /**
   * Register global middleware
   */
  private function registerGlobalMiddleware(): void
  {
    $this->globalMiddleware = [
      \ApnaPHP\Middleware\CorsMiddleware::class,
      \ApnaPHP\Middleware\SecurityMiddleware::class,
    ];
  }

  /**
   * Handle HTTP request
   */
  public function handle(Request $request): Response
  {
    try {
      // Run global middleware
      $response = $this->runMiddleware($this->globalMiddleware, $request);

      if ($response) {
        return $response;
      }

      // Dispatch to router
      $response = $this->app->router()->dispatch($request);

      // Run response middleware
      $response = $this->runResponseMiddleware($response, $request);

      return $response;
    } catch (\Throwable $e) {
      return $this->handleException($e, $request);
    }
  }

  /**
   * Run middleware stack
   */
  private function runMiddleware(array $middleware, Request $request): ?Response
  {
    foreach ($middleware as $middlewareClass) {
      if (is_string($middlewareClass)) {
        $middlewareClass = $this->app->make($middlewareClass);
      }

      if (is_callable($middlewareClass)) {
        $response = $middlewareClass($request, function ($request) {
          return null; // Continue to next middleware
        });

        if ($response instanceof Response) {
          return $response;
        }
      }
    }

    return null;
  }

  /**
   * Run response middleware
   */
  private function runResponseMiddleware(Response $response, Request $request): Response
  {
    // Add security headers
    $response->header('X-Frame-Options', 'DENY');
    $response->header('X-Content-Type-Options', 'nosniff');
    $response->header('X-XSS-Protection', '1; mode=block');
    $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

    // Add framework headers
    $response->header('X-Powered-By', 'ApnaPHP Framework');

    return $response;
  }

  /**
   * Handle exceptions
   */
  private function handleException(\Throwable $e, Request $request): Response
  {
    if ($this->app->isDebug()) {
      return Response::json([
        'error' => 'Internal Server Error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }

    // Log error
    error_log("ApnaPHP Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());

    return Response::json([
      'error' => 'Internal Server Error',
      'message' => 'Something went wrong. Please try again later.'
    ], 500);
  }

  /**
   * Register middleware
   */
  public function middleware(string $name, callable $middleware): void
  {
    $this->middleware[$name] = $middleware;
  }

  /**
   * Get middleware by name
   */
  public function getMiddleware(string $name): ?callable
  {
    return $this->middleware[$name] ?? null;
  }

  /**
   * Add global middleware
   */
  public function addGlobalMiddleware(string $middleware): void
  {
    $this->globalMiddleware[] = $middleware;
  }

  /**
   * Remove global middleware
   */
  public function removeGlobalMiddleware(string $middleware): void
  {
    $this->globalMiddleware = array_filter(
      $this->globalMiddleware,
      fn($m) => $m !== $middleware
    );
  }
}
