<?php

namespace ApnaPHP\Support;

/**
 * ApnaPHP Environment Loader
 * 
 * Loads environment variables from .env file
 */
class Env
{
  private static bool $loaded = false;
  private static array $variables = [];

  /**
   * Load environment variables from .env file
   */
  public static function load(string $path): void
  {
    if (self::$loaded) {
      return;
    }

    $envFile = $path . '/.env';

    if (!file_exists($envFile)) {
      return;
    }

    $content = file_get_contents($envFile);

    // Remove BOM if present
    if (str_starts_with($content, "\xEF\xBB\xBF")) {
      $content = substr($content, 3);
    }

    $lines = explode("\n", $content);
    $lines = array_map('trim', $lines);
    $lines = array_filter($lines, function ($line) {
      return !empty($line) && !str_starts_with($line, '#');
    });

    foreach ($lines as $line) {
      // Parse key=value pairs
      if (str_contains($line, '=')) {
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        // Remove quotes if present
        if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
          (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
          $value = substr($value, 1, -1);
        }

        // Convert boolean values
        if (in_array(strtolower($value), ['true', 'false', '1', '0', 'yes', 'no', 'on', 'off'])) {
          $lowerValue = strtolower($value);
          if (in_array($lowerValue, ['true', '1', 'yes', 'on'])) {
            $value = true;
          } else {
            $value = false;
          }
        }

        self::$variables[$key] = $value;

        // Set in $_ENV if not already set
        if (!isset($_ENV[$key])) {
          $_ENV[$key] = $value;
        }
      }
    }

    self::$loaded = true;
  }

  /**
   * Get environment variable
   */
  public static function get(string $key, mixed $default = null): mixed
  {
    if (isset(self::$variables[$key])) {
      return self::$variables[$key];
    }

    if (isset($_ENV[$key])) {
      return $_ENV[$key];
    }

    $envValue = getenv($key);
    if ($envValue !== false) {
      return $envValue;
    }

    return $default;
  }

  /**
   * Reload environment variables (for testing/debugging)
   */
  public static function reload(string $path): void
  {
    self::$variables = [];
    self::$loaded = false;
    self::load($path);
  }

  /**
   * Set environment variable
   */
  public static function set(string $key, mixed $value): void
  {
    self::$variables[$key] = $value;
    $_ENV[$key] = $value;
    putenv("{$key}={$value}");
  }

  /**
   * Check if environment variable exists
   */
  public static function has(string $key): bool
  {
    return isset(self::$variables[$key]) ||
      isset($_ENV[$key]) ||
      getenv($key) !== false;
  }

  /**
   * Get all environment variables
   */
  public static function all(): array
  {
    return self::$variables;
  }

  /**
   * Get boolean environment variable
   */
  public static function bool(string $key, bool $default = false): bool
  {
    $value = self::get($key, $default);

    if (is_bool($value)) {
      return $value;
    }

    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
  }

  /**
   * Get integer environment variable
   */
  public static function int(string $key, int $default = 0): int
  {
    $value = self::get($key, $default);
    return (int) $value;
  }

  /**
   * Get float environment variable
   */
  public static function float(string $key, float $default = 0.0): float
  {
    $value = self::get($key, $default);
    return (float) $value;
  }

  /**
   * Get array environment variable
   */
  public static function array(string $key, array $default = []): array
  {
    $value = self::get($key, $default);

    if (is_array($value)) {
      return $value;
    }

    if (is_string($value)) {
      return explode(',', $value);
    }

    return $default;
  }

  /**
   * Check if environment is production
   */
  public static function isProduction(): bool
  {
    return self::get('APP_ENV', 'production') === 'production';
  }

  /**
   * Check if environment is development
   */
  public static function isDevelopment(): bool
  {
    return self::get('APP_ENV', 'production') === 'development';
  }

  /**
   * Check if environment is testing
   */
  public static function isTesting(): bool
  {
    return self::get('APP_ENV', 'production') === 'testing';
  }

  /**
   * Check if debug mode is enabled
   */
  public static function isDebug(): bool
  {
    return self::bool('APP_DEBUG', false);
  }

  /**
   * Get application environment
   */
  public static function environment(): string
  {
    return self::get('APP_ENV', 'production');
  }

  /**
   * Get application URL
   */
  public static function url(): string
  {
    return self::get('APP_URL', 'http://localhost');
  }

  /**
   * Get application name
   */
  public static function appName(): string
  {
    return self::get('APP_NAME', 'ApnaPHP Application');
  }

  /**
   * Get application timezone
   */
  public static function timezone(): string
  {
    return self::get('APP_TIMEZONE', 'UTC');
  }

  /**
   * Get database configuration
   */
  public static function database(): array
  {
    return [
      'driver' => self::get('DB_DRIVER', 'mysql'),
      'host' => self::get('DB_HOST', 'localhost'),
      'port' => self::int('DB_PORT', 3306),
      'database' => self::get('DB_DATABASE', ''),
      'username' => self::get('DB_USERNAME', ''),
      'password' => self::get('DB_PASSWORD', ''),
      'charset' => self::get('DB_CHARSET', 'utf8mb4'),
    ];
  }

  /**
   * Get cache configuration
   */
  public static function cache(): array
  {
    return [
      'driver' => self::get('CACHE_DRIVER', 'file'),
      'host' => self::get('CACHE_HOST', 'localhost'),
      'port' => self::int('CACHE_PORT', 6379),
      'password' => self::get('CACHE_PASSWORD', ''),
    ];
  }

  /**
   * Get session configuration
   */
  public static function session(): array
  {
    return [
      'driver' => self::get('SESSION_DRIVER', 'file'),
      'lifetime' => self::int('SESSION_LIFETIME', 120),
      'encrypt' => self::bool('SESSION_ENCRYPT', false),
      'path' => self::get('SESSION_PATH', '/'),
      'domain' => self::get('SESSION_DOMAIN', null),
      'secure' => self::bool('SESSION_SECURE', false),
      'http_only' => self::bool('SESSION_HTTP_ONLY', true),
      'same_site' => self::get('SESSION_SAME_SITE', 'lax'),
    ];
  }

  /**
   * Get mail configuration
   */
  public static function mail(): array
  {
    return [
      'driver' => self::get('MAIL_DRIVER', 'smtp'),
      'host' => self::get('MAIL_HOST', 'localhost'),
      'port' => self::int('MAIL_PORT', 587),
      'username' => self::get('MAIL_USERNAME', ''),
      'password' => self::get('MAIL_PASSWORD', ''),
      'encryption' => self::get('MAIL_ENCRYPTION', 'tls'),
      'from' => [
        'address' => self::get('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => self::get('MAIL_FROM_NAME', 'ApnaPHP'),
      ],
    ];
  }

  /**
   * Get queue configuration
   */
  public static function queue(): array
  {
    return [
      'driver' => self::get('QUEUE_DRIVER', 'sync'),
      'host' => self::get('QUEUE_HOST', 'localhost'),
      'port' => self::int('QUEUE_PORT', 6379),
      'password' => self::get('QUEUE_PASSWORD', ''),
      'queue' => self::get('QUEUE_NAME', 'default'),
    ];
  }

  /**
   * Get storage configuration
   */
  public static function storage(): array
  {
    return [
      'driver' => self::get('STORAGE_DRIVER', 'local'),
      'path' => self::get('STORAGE_PATH', 'storage/app'),
      'url' => self::get('STORAGE_URL', '/storage'),
    ];
  }

  /**
   * Get logging configuration
   */
  public static function logging(): array
  {
    return [
      'level' => self::get('LOG_LEVEL', 'info'),
      'path' => self::get('LOG_PATH', 'storage/logs'),
      'max_files' => self::int('LOG_MAX_FILES', 5),
    ];
  }

  /**
   * Reset loaded state (for testing)
   */
  public static function reset(): void
  {
    self::$loaded = false;
    self::$variables = [];
  }
}
