<?php

namespace ApnaPHP\Support;

/**
 * Console Logging Helper Class
 * 
 * Provides console-style logging functions for debugging
 * All functions are globally accessible
 */
class Console
{
  private static array $logs = [];
  private static bool $enabled = true;
  private static string $logFile = '';

  /**
   * Enable or disable console logging
   */
  public static function enable(bool $enabled = true): void
  {
    self::$enabled = $enabled;
  }

  /**
   * Initialize log file path
   */
  private static function initializeLogFile(): void
  {
    if (empty(self::$logFile)) {
      // Use ROOT_PATH if defined, otherwise fallback to current working directory
      if (defined('ROOT_PATH')) {
        $projectRoot = ROOT_PATH;
      } else {
        $projectRoot = getcwd();
      }

      self::$logFile = $projectRoot . '/storage/logs/console.log';
    }
  }

  /**
   * Set custom log file path
   */
  public static function setLogFile(string $path): void
  {
    self::$logFile = $path;
  }

  /**
   * Get all logs
   */
  public static function getLogs(): array
  {
    return self::$logs;
  }

  /**
   * Clear all logs
   */
  public static function clear(): void
  {
    self::$logs = [];
  }

  /**
   * Write log to file
   */
  private static function writeToFile(string $message): void
  {
    if (!self::$enabled) return;

    // Initialize log file path if not set
    self::initializeLogFile();

    // Create log directory if it doesn't exist
    $logDir = dirname(self::$logFile);
    if (!is_dir($logDir)) {
      mkdir($logDir, 0755, true);
    }

    // Append to log file with proper encoding
    file_put_contents(self::$logFile, $message . PHP_EOL, FILE_APPEND | LOCK_EX);
  }

  /**
   * Format log message
   */
  private static function formatMessage(string $level, string $message, array $context = []): string
  {
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? ' ' . json_encode($context) : '';

    return "[{$timestamp}] [{$level}] {$message}{$contextStr}";
  }

  /**
   * Add log entry
   */
  private static function addLog(string $level, string $message, array $context = []): void
  {
    if (!self::$enabled) return;

    $formattedMessage = self::formatMessage($level, $message, $context);

    // Add to memory
    self::$logs[] = [
      'timestamp' => date('Y-m-d H:i:s'),
      'level' => $level,
      'message' => $message,
      'context' => $context,
      'formatted' => $formattedMessage
    ];

    // Write to file
    self::writeToFile($formattedMessage);

    // Output to terminal if running in CLI
    if (php_sapi_name() === 'cli') {
      $color = self::getColorForLevel($level);
      echo "\033[{$color}m{$formattedMessage}\033[0m" . PHP_EOL;
    }
  }

  /**
   * Get color code for log level
   */
  private static function getColorForLevel(string $level): string
  {
    return match ($level) {
      'ERROR' => '31', // Red
      'WARNING' => '33', // Yellow
      'SUCCESS' => '32', // Green
      'INFO' => '36', // Cyan
      'DEBUG' => '35', // Magenta
      default => '37' // White
    };
  }

  /**
   * Log error message
   */
  public static function error(string $message, array $context = []): void
  {
    self::addLog('ERROR', $message, $context);
  }

  /**
   * Log warning message
   */
  public static function warning(string $message, array $context = []): void
  {
    self::addLog('WARNING', $message, $context);
  }

  /**
   * Log success message
   */
  public static function success(string $message, array $context = []): void
  {
    self::addLog('SUCCESS', $message, $context);
  }

  /**
   * Log info message
   */
  public static function info(string $message, array $context = []): void
  {
    self::addLog('INFO', $message, $context);
  }

  /**
   * Log debug message
   */
  public static function debug(string $message, array $context = []): void
  {
    self::addLog('DEBUG', $message, $context);
  }

  /**
   * Log with custom level
   */
  public static function log(string $level, string $message, array $context = []): void
  {
    self::addLog(strtoupper($level), $message, $context);
  }

  /**
   * Dump variable
   */
  public static function dump(mixed $var, string $label = ''): void
  {
    $message = $label ? "{$label}: " : '';
    $message .= print_r($var, true);
    self::addLog('DEBUG', $message);
  }

  /**
   * Log execution time
   */
  public static function time(string $label = 'Execution'): void
  {
    $time = microtime(true);
    $message = "{$label} time: " . number_format($time, 4) . 's';
    self::addLog('DEBUG', $message);
  }

  /**
   * Log memory usage
   */
  public static function memory(string $label = 'Memory'): void
  {
    $memory = memory_get_usage(true);
    $peak = memory_get_peak_usage(true);
    $message = "{$label} usage: " . self::formatBytes($memory) . " (Peak: " . self::formatBytes($peak) . ")";
    self::addLog('DEBUG', $message);
  }

  /**
   * Format bytes to human readable
   */
  private static function formatBytes(int $bytes): string
  {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, 2) . ' ' . $units[$pow];
  }

  /**
   * Log SQL query
   */
  public static function query(string $sql, array $bindings = []): void
  {
    $message = "SQL Query: {$sql}";
    if (!empty($bindings)) {
      $message .= " | Bindings: " . json_encode($bindings);
    }
    self::addLog('DEBUG', $message);
  }

  /**
   * Log HTTP request
   */
  public static function request(string $method, string $url, array $data = []): void
  {
    $message = "HTTP {$method} {$url}";
    if (!empty($data)) {
      $message .= " | Data: " . json_encode($data);
    }
    self::addLog('INFO', $message);
  }

  /**
   * Log HTTP response
   */
  public static function response(int $status, mixed $data = null): void
  {
    $message = "HTTP Response {$status}";
    if ($data !== null) {
      $message .= " | Data: " . json_encode($data);
    }
    self::addLog('INFO', $message);
  }

  /**
   * Log file operation
   */
  public static function file(string $operation, string $path, bool $success = true): void
  {
    $status = $success ? 'SUCCESS' : 'ERROR';
    $message = "File {$operation}: {$path}";
    self::addLog($status, $message);
  }

  /**
   * Log database operation
   */
  public static function database(string $operation, string $table, int $affected = 0): void
  {
    $message = "Database {$operation} on {$table} | Affected: {$affected} rows";
    self::addLog('INFO', $message);
  }

  /**
   * Log cache operation
   */
  public static function cache(string $operation, string $key, bool $success = true): void
  {
    $status = $success ? 'SUCCESS' : 'WARNING';
    $message = "Cache {$operation}: {$key}";
    self::addLog($status, $message);
  }

  /**
   * Log security event
   */
  public static function security(string $event, string $details = ''): void
  {
    $message = "Security: {$event}";
    if ($details) {
      $message .= " | {$details}";
    }
    self::addLog('WARNING', $message);
  }

  /**
   * Log performance metrics
   */
  public static function performance(string $metric, float $value, string $unit = 'ms'): void
  {
    $message = "Performance {$metric}: {$value}{$unit}";
    self::addLog('INFO', $message);
  }

  /**
   * Get log statistics
   */
  public static function stats(): array
  {
    $stats = [
      'total_logs' => count(self::$logs),
      'by_level' => [],
      'memory_usage' => memory_get_usage(true),
      'peak_memory' => memory_get_peak_usage(true)
    ];

    foreach (self::$logs as $log) {
      $level = $log['level'];
      $stats['by_level'][$level] = ($stats['by_level'][$level] ?? 0) + 1;
    }

    return $stats;
  }

  /**
   * Export logs to JSON
   */
  public static function export(): string
  {
    return json_encode([
      'logs' => self::$logs,
      'stats' => self::stats(),
      'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT);
  }
}
