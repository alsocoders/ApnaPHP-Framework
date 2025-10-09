<?php

namespace ApnaPHP\Support;

use ApnaPHP\Routing\Response;

/**
 * Not Found Helper
 * 
 * Provides utilities for handling 404 errors in Next.js 15 style
 */
class NotFound
{
  /**
   * Load and process 404 template
   */
  private static function load404Template(string $title, string $message): string
  {
    $templatePath = __DIR__ . '/../../templates/404.html';

    if (!file_exists($templatePath)) {
      // Fallback to inline template if file doesn't exist
      return self::getFallback404Template($title, $message);
    }

    $template = file_get_contents($templatePath);

    // Replace placeholders
    $template = str_replace('{{TITLE}}', htmlspecialchars($title), $template);
    $template = str_replace('{{MESSAGE}}', htmlspecialchars($message), $template);

    return $template;
  }

  /**
   * Load and process 500 template
   */
  private static function load500Template(string $title, string $message): string
  {
    $templatePath = __DIR__ . '/../../templates/500.html';

    if (!file_exists($templatePath)) {
      // Fallback to inline template if file doesn't exist
      return self::getFallback500Template($title, $message);
    }

    $template = file_get_contents($templatePath);

    // Replace placeholders
    $template = str_replace('{{TITLE}}', htmlspecialchars($title), $template);
    $template = str_replace('{{MESSAGE}}', htmlspecialchars($message), $template);

    return $template;
  }

  /**
   * Load and process 503 template
   */
  private static function load503Template(string $title, string $message): string
  {
    $templatePath = __DIR__ . '/../../templates/503.html';

    if (!file_exists($templatePath)) {
      // Fallback to inline template if file doesn't exist
      return self::getFallback503Template($title, $message);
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
  private static function getFallback404Template(string $title, string $message): string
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
   * Fallback 500 template if file doesn't exist
   */
  private static function getFallback500Template(string $title, string $message): string
  {
    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - ' . htmlspecialchars($title) . '</title>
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
        <span class="error-message">' . htmlspecialchars($message) . '</span>
    </div>
</body>
</html>';
  }

  /**
   * Fallback 503 template if file doesn't exist
   */
  private static function getFallback503Template(string $title, string $message): string
  {
    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 - ' . htmlspecialchars($title) . '</title>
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
        <span class="error-message">' . htmlspecialchars($message) . '</span>
    </div>
</body>
</html>';
  }

  /**
   * Trigger a 404 response programmatically
   * Similar to Next.js 15's notFound() function
   */
  public static function notFound(string $message = 'Page not found', int $status = 404): Response
  {
    // Set the 404 status
    http_response_code($status);

    // Load template and replace placeholders
    $html = self::load404Template($message, $message);

    return Response::html($html)->status($status);
  }

  /**
   * Check if a route exists
   */
  public static function routeExists(string $path): bool
  {
    // This would be used by the router to check if a route exists
    // Implementation depends on the router's route registry
    return false;
  }

  /**
   * Get the appropriate not-found handler for a path
   */
  public static function getNotFoundHandler(string $path, string $routesPath): ?string
  {
    $pathSegments = explode('/', trim($path, '/'));

    // Try to find handler at each level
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
   * Create a custom 404 response with data
   */
  public static function customNotFound(array $data = []): Response
  {
    $title = $data['title'] ?? 'Page Not Found';
    $message = $data['message'] ?? 'This page could not be found.';
    $suggestions = $data['suggestions'] ?? [];

    // Load template and replace placeholders
    $html = self::load404Template($title, $message);

    return Response::html($html)->status(404);
  }

  /**
   * Trigger a 500 response programmatically
   */
  public static function serverError(string $message = 'Internal Server Error', int $status = 500): Response
  {
    // Set the 500 status
    http_response_code($status);

    // Load template and replace placeholders
    $html = self::load500Template($message, $message);

    return Response::html($html)->status($status);
  }

  /**
   * Create a custom 500 response with data
   */
  public static function customServerError(array $data = []): Response
  {
    $title = $data['title'] ?? 'Internal Server Error';
    $message = $data['message'] ?? 'Something went wrong. Please try again later.';

    // Load template and replace placeholders
    $html = self::load500Template($title, $message);

    return Response::html($html)->status(500);
  }

  /**
   * Trigger a 503 maintenance mode response
   */
  public static function maintenanceMode(string $message = 'Site is under maintenance', int $status = 503): Response
  {
    // Set the 503 status
    http_response_code($status);

    // Load template and replace placeholders
    $html = self::load503Template($message, $message);

    return Response::html($html)->status($status);
  }

  /**
   * Create a custom 503 maintenance response with data
   */
  public static function customMaintenanceMode(array $data = []): Response
  {
    $title = $data['title'] ?? 'Site is under maintenance';
    $message = $data['message'] ?? 'We are currently performing scheduled maintenance. Please check back later.';

    // Load template and replace placeholders
    $html = self::load503Template($title, $message);

    return Response::html($html)->status(503);
  }
}
