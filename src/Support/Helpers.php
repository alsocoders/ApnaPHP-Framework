<?php

namespace ApnaPHP\Support;

/**
 * ApnaPHP Helpers
 * 
 * Collection of utility helper functions
 */
class Helpers
{
  /**
   * Get array value using dot notation
   */
  public static function arrayGet(array $array, string $key, mixed $default = null): mixed
  {
    if (str_contains($key, '.')) {
      $keys = explode('.', $key);
      $value = $array;

      foreach ($keys as $k) {
        if (is_array($value) && array_key_exists($k, $value)) {
          $value = $value[$k];
        } else {
          return $default;
        }
      }

      return $value;
    }

    return $array[$key] ?? $default;
  }

  /**
   * Set array value using dot notation
   */
  public static function arraySet(array &$array, string $key, mixed $value): void
  {
    if (str_contains($key, '.')) {
      $keys = explode('.', $key);
      $current = &$array;

      foreach ($keys as $k) {
        if (!isset($current[$k]) || !is_array($current[$k])) {
          $current[$k] = [];
        }
        $current = &$current[$k];
      }

      $current = $value;
    } else {
      $array[$key] = $value;
    }
  }

  /**
   * Check if array has key using dot notation
   */
  public static function arrayHas(array $array, string $key): bool
  {
    if (str_contains($key, '.')) {
      $keys = explode('.', $key);
      $current = $array;

      foreach ($keys as $k) {
        if (!is_array($current) || !array_key_exists($k, $current)) {
          return false;
        }
        $current = $current[$k];
      }

      return true;
    }

    return array_key_exists($key, $array);
  }

  /**
   * Remove array value using dot notation
   */
  public static function arrayRemove(array &$array, string $key): void
  {
    if (str_contains($key, '.')) {
      $keys = explode('.', $key);
      $current = &$array;

      foreach ($keys as $k) {
        if (!is_array($current) || !array_key_exists($k, $current)) {
          return;
        }
        $current = &$current[$k];
      }

      unset($current);
    } else {
      unset($array[$key]);
    }
  }

  /**
   * Flatten array with dot notation
   */
  public static function arrayFlatten(array $array, string $prefix = ''): array
  {
    $result = [];

    foreach ($array as $key => $value) {
      $newKey = $prefix ? "{$prefix}.{$key}" : $key;

      if (is_array($value)) {
        $result = array_merge($result, self::arrayFlatten($value, $newKey));
      } else {
        $result[$newKey] = $value;
      }
    }

    return $result;
  }

  /**
   * Convert string to camelCase
   */
  public static function camelCase(string $string): string
  {
    return lcfirst(self::studlyCase($string));
  }

  /**
   * Convert string to StudlyCase
   */
  public static function studlyCase(string $string): string
  {
    return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $string)));
  }

  /**
   * Convert string to snake_case
   */
  public static function snakeCase(string $string): string
  {
    return strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $string));
  }


  /**
   * Convert string to kebab-case
   */
  public static function kebabCase(string $string): string
  {
    return strtolower(preg_replace('/([a-z])([A-Z])/', '$1-$2', $string));
  }

  /**
   * Generate random string
   */
  public static function randomString(int $length = 16, string $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'): string
  {
    $result = '';
    $charactersLength = strlen($characters);

    for ($i = 0; $i < $length; $i++) {
      $result .= $characters[random_int(0, $charactersLength - 1)];
    }

    return $result;
  }

  /**
   * Generate UUID v4
   */
  public static function uuid(): string
  {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
  }

  /**
   * Check if string starts with given substring
   */
  public static function startsWith(string $haystack, string $needle): bool
  {
    return str_starts_with($haystack, $needle);
  }

  /**
   * Check if string ends with given substring
   */
  public static function endsWith(string $haystack, string $needle): bool
  {
    return str_ends_with($haystack, $needle);
  }

  /**
   * Check if string contains given substring
   */
  public static function contains(string $haystack, string $needle): bool
  {
    return str_contains($haystack, $needle);
  }

  /**
   * Limit string length
   */
  public static function limit(string $string, int $limit = 100, string $end = '...'): string
  {
    if (strlen($string) <= $limit) {
      return $string;
    }

    return substr($string, 0, $limit) . $end;
  }

  /**
   * Convert bytes to human readable format
   */
  public static function formatBytes(int $bytes, int $precision = 2): string
  {
    $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];

    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
      $bytes /= 1024;
    }

    return round($bytes, $precision) . ' ' . $units[$i];
  }

  /**
   * Format number with thousands separator
   */
  public static function formatNumber(int|float $number, int $decimals = 0, string $decimalSeparator = '.', string $thousandsSeparator = ','): string
  {
    return number_format($number, $decimals, $decimalSeparator, $thousandsSeparator);
  }

  /**
   * Format currency
   */
  public static function formatCurrency(float $amount, string $currency = 'USD', string $locale = 'en_US'): string
  {
    $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
    return $formatter->formatCurrency($amount, $currency);
  }

  /**
   * Format date
   */
  public static function formatDate(string|int $date, string $format = 'Y-m-d H:i:s'): string
  {
    if (is_string($date)) {
      $timestamp = strtotime($date);
    } else {
      $timestamp = $date;
    }

    return date($format, $timestamp);
  }

  /**
   * Get relative time (e.g., "2 hours ago")
   */
  public static function timeAgo(string|int $date): string
  {
    if (is_string($date)) {
      $timestamp = strtotime($date);
    } else {
      $timestamp = $date;
    }

    $time = time() - $timestamp;

    if ($time < 60) {
      return 'just now';
    } elseif ($time < 3600) {
      $minutes = floor($time / 60);
      return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
    } elseif ($time < 86400) {
      $hours = floor($time / 3600);
      return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($time < 2592000) {
      $days = floor($time / 86400);
      return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } elseif ($time < 31536000) {
      $months = floor($time / 2592000);
      return $months . ' month' . ($months > 1 ? 's' : '') . ' ago';
    } else {
      $years = floor($time / 31536000);
      return $years . ' year' . ($years > 1 ? 's' : '') . ' ago';
    }
  }

  /**
   * Sanitize string for HTML output
   */
  public static function e(string $string): string
  {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
  }

  /**
   * Generate CSRF token
   */
  public static function csrfToken(): string
  {
    if (!isset($_SESSION)) {
      session_start();
    }

    if (!isset($_SESSION['_token'])) {
      $_SESSION['_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_token'];
  }

  /**
   * Verify CSRF token
   */
  public static function verifyCsrfToken(string $token): bool
  {
    if (!isset($_SESSION)) {
      session_start();
    }

    return isset($_SESSION['_token']) && hash_equals($_SESSION['_token'], $token);
  }

  /**
   * Generate password hash
   */
  public static function passwordHash(string $password, int $algo = PASSWORD_DEFAULT, array $options = []): string
  {
    return password_hash($password, $algo, $options);
  }

  /**
   * Verify password
   */
  public static function passwordVerify(string $password, string $hash): bool
  {
    return password_verify($password, $hash);
  }

  /**
   * Generate slug from string
   */
  public static function slug(string $string, string $separator = '-'): string
  {
    // Convert to lowercase
    $string = strtolower($string);

    // Replace spaces and special characters
    $string = preg_replace('/[^a-z0-9]+/', $separator, $string);

    // Remove leading/trailing separators
    $string = trim($string, $separator);

    return $string;
  }

  /**
   * Get class name without namespace
   */
  public static function classBasename(string|object $class): string
  {
    if (is_object($class)) {
      $class = get_class($class);
    }

    return basename(str_replace('\\', '/', $class));
  }

  /**
   * Check if class exists
   */
  public static function classExists(string $class): bool
  {
    return class_exists($class);
  }

  /**
   * Check if method exists
   */
  public static function methodExists(string|object $class, string $method): bool
  {
    return method_exists($class, $method);
  }

  /**
   * Get file extension
   */
  public static function fileExtension(string $filename): string
  {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
  }

  /**
   * Get file name without extension
   */
  public static function fileName(string $filename): string
  {
    return pathinfo($filename, PATHINFO_FILENAME);
  }

  /**
   * Check if file is image
   */
  public static function isImage(string $filename): bool
  {
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'];
    return in_array(self::fileExtension($filename), $imageExtensions);
  }

  /**
   * Get file size
   */
  public static function fileSize(string $filename): int
  {
    return file_exists($filename) ? filesize($filename) : 0;
  }

  /**
   * Create directory if it doesn't exist
   */
  public static function ensureDirectory(string $path, int $permissions = 0755): bool
  {
    if (!is_dir($path)) {
      return mkdir($path, $permissions, true);
    }

    return true;
  }

  /**
   * Delete directory recursively
   */
  public static function deleteDirectory(string $path): bool
  {
    if (!is_dir($path)) {
      return false;
    }

    $files = array_diff(scandir($path), ['.', '..']);

    foreach ($files as $file) {
      $filePath = $path . '/' . $file;

      if (is_dir($filePath)) {
        self::deleteDirectory($filePath);
      } else {
        unlink($filePath);
      }
    }

    return rmdir($path);
  }

  /**
   * Copy directory recursively
   */
  public static function copyDirectory(string $source, string $destination): bool
  {
    if (!is_dir($source)) {
      return false;
    }

    if (!self::ensureDirectory($destination)) {
      return false;
    }

    $files = array_diff(scandir($source), ['.', '..']);

    foreach ($files as $file) {
      $sourcePath = $source . '/' . $file;
      $destPath = $destination . '/' . $file;

      if (is_dir($sourcePath)) {
        if (!self::copyDirectory($sourcePath, $destPath)) {
          return false;
        }
      } else {
        if (!copy($sourcePath, $destPath)) {
          return false;
        }
      }
    }

    return true;
  }

  /**
   * Create metadata instance
   */
  public static function metadata(array $data = []): \ApnaPHP\Support\Metadata
  {
    return new \ApnaPHP\Support\Metadata($data);
  }

  /**
   * Get current page metadata
   */
  public static function getMetadata(): ?\ApnaPHP\Support\Metadata
  {
    return $GLOBALS['page_metadata'] ?? null;
  }

  /**
   * Set page metadata
   */
  public static function setMetadata(\ApnaPHP\Support\Metadata $metadata): void
  {
    $GLOBALS['page_metadata'] = $metadata;
  }

  /**
   * Merge metadata with existing
   */
  public static function mergeMetadata(array $data): void
  {
    $existing = self::getMetadata() ?? \ApnaPHP\Support\Metadata::createDefault();
    $new = \ApnaPHP\Support\Metadata::fromArray($data);
    self::setMetadata($existing->merge($new));
  }
}
