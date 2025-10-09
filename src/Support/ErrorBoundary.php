<?php

namespace ApnaPHP\Support;

class ErrorBoundary
{
  private static array $errors = [];
  private static int $currentErrorIndex = 0;
  private static bool $debugMode = false;
  private static bool $displayed = false;
  private static bool $initialized = false;

  /**
   * Initialize error boundary
   */
  public static function init(): void
  {
    // Prevent multiple initialization
    if (self::$initialized) {
      return;
    }
    self::$initialized = true;

    // Reset errors for new request
    self::reset();

    // Set error handlers
    set_error_handler([self::class, 'handleError']);
    set_exception_handler([self::class, 'handleException']);
    register_shutdown_function([self::class, 'handleShutdown']);
  }

  /**
   * Reset error collection
   */
  public static function reset(): void
  {
    self::$errors = [];
    self::$currentErrorIndex = 0;
    self::$displayed = false;
  }

  /**
   * Check if debug mode is enabled
   */
  public static function isDebugMode(): bool
  {
    $debug = \ApnaPHP\Support\Env::get('APP_DEBUG', false);

    // Handle string values
    if (is_string($debug)) {
      $debug = strtolower($debug);
      return $debug === 'true' || $debug === '1' || $debug === 'on' || $debug === 'yes';
    }

    return (bool) $debug;
  }

  /**
   * Handle PHP errors
   */
  public static function handleError(int $severity, string $message, string $file, int $line): bool
  {
    if (!(error_reporting() & $severity)) {
      return false;
    }

    // Handle undefined variable errors in layout files specially
    if (strpos($message, 'Undefined variable') !== false) {
      // Check if this is a layout file
      if (strpos($file, 'layout.apna.php') !== false) {
        // Set default value for common layout variables
        if (strpos($message, '$children') !== false) {
          $GLOBALS['children'] = $GLOBALS['children'] ?? '';
          return true; // Suppress this error
        }
        if (strpos($message, '$request') !== false) {
          $GLOBALS['request'] = $GLOBALS['request'] ?? null;
          return true; // Suppress this error
        }
        if (strpos($message, '$app') !== false) {
          $GLOBALS['app'] = $GLOBALS['app'] ?? null;
          return true; // Suppress this error
        }
      }
    }

    // Also handle any undefined variable errors regardless of file
    if (strpos($message, 'Undefined variable') !== false && strpos($message, '$children') !== false) {
      $GLOBALS['children'] = $GLOBALS['children'] ?? '';
      return true; // Suppress this error
    }

    // Create error signature to prevent duplicates
    $errorSignature = md5($message . $file . $line);

    // Check if this exact error was already collected
    foreach (self::$errors as $existingError) {
      if (isset($existingError['signature']) && $existingError['signature'] === $errorSignature) {
        return true; // Skip duplicate error
      }
    }

    $error = [
      'type' => 'Error',
      'severity' => self::getSeverityName($severity),
      'message' => $message,
      'file' => $file,
      'line' => $line,
      'trace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS),
      'timestamp' => date('Y-m-d H:i:s'),
      'url' => $_SERVER['REQUEST_URI'] ?? '/',
      'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
      'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
      'signature' => $errorSignature
    ];

    self::$errors[] = $error;
    // Only set current error index if this is the first error
    if (count(self::$errors) === 1) {
      self::$currentErrorIndex = 0;
    }

    // For fatal errors, we need to let them continue to collect more errors
    // but we'll handle the display in shutdown function
    if (in_array($severity, [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
      // Don't stop execution - let shutdown function handle it
      return true;
    }

    // For non-fatal errors, continue execution
    return true;
  }

  /**
   * Handle exceptions
   */
  public static function handleException(\Throwable $exception): void
  {
    // Create error signature to prevent duplicates
    $errorSignature = md5($exception->getMessage() . $exception->getFile() . $exception->getLine());

    // Check if this exact error was already collected
    foreach (self::$errors as $existingError) {
      if (isset($existingError['signature']) && $existingError['signature'] === $errorSignature) {
        return; // Skip duplicate error
      }
    }

    $error = [
      'type' => 'Exception',
      'severity' => get_class($exception),
      'message' => $exception->getMessage(),
      'file' => $exception->getFile(),
      'line' => $exception->getLine(),
      'trace' => $exception->getTrace(),
      'timestamp' => date('Y-m-d H:i:s'),
      'url' => $_SERVER['REQUEST_URI'] ?? '/',
      'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
      'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
      'signature' => $errorSignature
    ];

    self::$errors[] = $error;
    // Only set current error index if this is the first error
    if (count(self::$errors) === 1) {
      self::$currentErrorIndex = 0;
    }

    // Don't stop execution immediately - let all errors be collected
    // The display will be handled by the shutdown function
  }

  /**
   * Handle shutdown errors
   */
  public static function handleShutdown(): void
  {
    $error = error_get_last();

    // Handle fatal errors
    if ($error && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
      // Create error signature to prevent duplicates
      $errorSignature = md5($error['message'] . $error['file'] . $error['line']);

      // Check if this exact error was already collected
      $isDuplicate = false;
      foreach (self::$errors as $existingError) {
        if (isset($existingError['signature']) && $existingError['signature'] === $errorSignature) {
          $isDuplicate = true;
          break;
        }
      }

      if (!$isDuplicate) {
        $errorData = [
          'type' => 'Fatal Error',
          'severity' => self::getSeverityName($error['type']),
          'message' => $error['message'],
          'file' => $error['file'],
          'line' => $error['line'],
          'trace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS),
          'timestamp' => date('Y-m-d H:i:s'),
          'url' => $_SERVER['REQUEST_URI'] ?? '/',
          'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
          'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
          'signature' => $errorSignature
        ];

        self::$errors[] = $errorData;
        // Only set current error index if this is the first error
        if (count(self::$errors) === 1) {
          self::$currentErrorIndex = 0;
        }
      }
    }

    // Display all collected errors if any exist
    if (!empty(self::$errors)) {
      if (self::isDebugMode()) {
        self::displayErrorPage();
      } else {
        self::displayProductionError();
      }
    }
  }

  /**
   * Display collected errors if any exist
   */
  public static function displayCollectedErrors(): void
  {
    // Only display if we have errors and haven't already displayed them
    if (!empty(self::$errors) && self::isDebugMode() && !self::$displayed) {
      // Clear any output that might have been generated
      while (ob_get_level()) {
        ob_end_clean();
      }
      self::displayErrorPage();
      exit;
    }
  }

  /**
   * Get current errors count for debugging
   */
  public static function getErrorsCount(): int
  {
    return count(self::$errors);
  }

  /**
   * Get all errors for debugging
   */
  public static function getAllErrors(): array
  {
    return self::$errors;
  }

  /**
   * Display debug error page (Next.js style)
   */
  private static function displayErrorPage(): void
  {
    // Prevent duplicate display
    if (self::$displayed) {
      return;
    }

    self::$displayed = true;

    // Clear any existing output buffers
    while (ob_get_level()) {
      ob_end_clean();
    }

    // Check if this is an API request
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $isApiRequest = str_starts_with($requestUri, '/api/') || $requestUri === '/api';

    // For API requests, return JSON error response
    if ($isApiRequest) {
      if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-cache, no-store, must-revalidate');
      }

      $error = self::$errors[0] ?? [];
      $errorResponse = [
        'error' => 'Internal Server Error',
        'message' => 'An unexpected error occurred while processing your request',
        'path' => $requestUri,
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET'
      ];

      if (self::isDebugMode() && !empty($error)) {
        $errorResponse['details'] = $error['message'] ?? 'Unknown error';
        $errorResponse['file'] = $error['file'] ?? 'Unknown';
        $errorResponse['line'] = $error['line'] ?? 0;
        $errorResponse['type'] = $error['type'] ?? 'Unknown';
      }

      echo json_encode($errorResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
      exit;
    }

    // Set headers only if not already sent (for HTML error page)
    if (!headers_sent()) {
      http_response_code(500);
      header('Content-Type: text/html; charset=UTF-8');
      header('Cache-Control: no-cache, no-store, must-revalidate');
      header('Pragma: no-cache');
      header('Expires: 0');
    }

    // No pre-analysis needed - just show the actual errors that occurred

    // Handle URL parameter for error navigation (for initial load)
    $errorParam = $_GET['error'] ?? null;
    if ($errorParam !== null && is_numeric($errorParam)) {
      $requestedIndex = (int)$errorParam - 1; // Convert from 1-based to 0-based
      if ($requestedIndex >= 0 && $requestedIndex < count(self::$errors)) {
        self::$currentErrorIndex = $requestedIndex;
      }
    }

    // Get current error
    $error = self::$errors[self::$currentErrorIndex] ?? [];
    $totalErrors = count(self::$errors);
    $currentIndex = self::$currentErrorIndex + 1;

    // Generate call stack
    $trace = $error['trace'] ?? [];
    $traceHtml = self::generateCallStackHTML($trace);

    // Display Next.js style error page with new design
    $errorType = htmlspecialchars($error['type'] ?? 'Unknown Error');
    $errorMessage = htmlspecialchars($error['message'] ?? 'No error message');
    $frameCount = count($trace);

    echo "<!DOCTYPE html>";
    echo "<html lang='en'>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>Error - ApnaPHP Framework</title>";
    echo "<style>";
    echo self::getErrorPageCSS();
    echo "</style>";
    echo "</head>";
    echo "<body>";

    echo "<div data-apnaphp-error-container='true' class='apnaphp-error-container'>";
    echo "<div class='apnaphp-error-card'>";

    // Top navigation bar
    echo "<div data-apnaphp-error-overlay-nav='true' class='apnaphp-top-bar'>";
    echo "<div class='error-overlay-notch' data-side='left'>";
    echo "<div class='pagination'>";
    $prevDisabled = (self::$currentErrorIndex === 0) ? ' disabled' : '';
    $nextDisabled = (self::$currentErrorIndex >= $totalErrors - 1) ? ' disabled' : '';

    echo "<button onclick='previousError()'" . $prevDisabled . ">";
    echo "<svg width='16' height='16' viewBox='0 0 16 16' fill='none' xmlns='http://www.w3.org/2000/svg' aria-label='previous'>";
    echo "<path fill-rule='evenodd' clip-rule='evenodd' d='M9.24989 3.93945L8.71956 4.46978L5.89634 7.29301C5.50582 7.68353 5.50582 8.3167 5.89634 8.70722L8.71956 11.5304L9.24989 12.0608L10.3106 11.0001L9.78022 10.4698L7.31055 8.00011L9.78022 5.53044L10.3106 5.00011L9.24989 3.93945Z' fill='currentColor'></path>";
    echo "</svg>";
    echo "</button>";
    echo "<span>" . $currentIndex . "/" . $totalErrors . "</span>";
    echo "<button onclick='nextError()'" . $nextDisabled . ">";
    echo "<svg width='16' height='16' viewBox='0 0 16 16' fill='none' xmlns='http://www.w3.org/2000/svg' aria-label='next'>";
    echo "<path fill-rule='evenodd' clip-rule='evenodd' d='M6.75011 3.93945L7.28044 4.46978L10.1037 7.29301C10.4942 7.68353 10.4942 8.3167 10.1037 8.70722L7.28044 11.5304L6.75011 12.0608L5.68945 11.0001L6.21978 10.4698L8.68945 8.00011L6.21978 5.53044L5.68945 5.00011L6.75011 3.93945Z' fill='currentColor'></path>";
    echo "</svg>";
    echo "</button>";
    echo "</div>";
    echo "<svg width='60' height='42' viewBox='0 0 60 42' fill='none' xmlns='http://www.w3.org/2000/svg' class='error-overlay-notch-tail' preserveAspectRatio='none'>";
    echo "<mask id='error_overlay_nav_mask0_2667_14687' maskUnits='userSpaceOnUse' x='0' y='-1' width='60' height='43' style='mask-type: alpha;'>";
    echo "<rect fill='white' y='-1' width='60' height='43'></rect>";
    echo "<path d='M1 0L8.0783 0C15.772 0 22.7836 4.41324 26.111 11.3501L34.8889 29.6498C38.2164 36.5868 45.228 41 52.9217 41H60H1L1 0Z' fill='white'></path>";
    echo "</mask>";
    echo "<g mask='url(#error_overlay_nav_mask0_2667_14687)'>";
    echo "<path d='M0 1.02441H7.0783C14.772 1.02441 21.7836 5.43765 25.111 12.3746L33.8889 30.6743C37.2164 37.6112 44.228 42.0244 51.9217 42.0244H59H0L0 1.02441Z' fill='var(--background-color)'></path>";
    echo "</g>";
    echo "</svg>";
    echo "</div>";

    echo "<div class='error-overlay-notch' data-side='right'>";
    echo "<div class='dev-info'>";
    echo "<div class='status-dot'></div>";
    echo "<span class='turbopack'>ApnaPHP</span>";
    echo "<span class='apnaphp-info'>V1.0.0</span>";
    echo "</div>";
    echo "<svg width='60' height='42' viewBox='0 0 60 42' fill='none' xmlns='http://www.w3.org/2000/svg' class='error-overlay-notch-tail' preserveAspectRatio='none'>";
    echo "<mask id='error_overlay_nav_mask0_2667_14688' maskUnits='userSpaceOnUse' x='0' y='-1' width='60' height='43' style='mask-type: alpha;'>";
    echo "<rect fill='white' y='-1' width='60' height='43'></rect>";
    echo "<path d='M1 0L8.0783 0C15.772 0 22.7836 4.41324 26.111 11.3501L34.8889 29.6498C38.2164 36.5868 45.228 41 52.9217 41H60H1L1 0Z' fill='white'></path>";
    echo "</mask>";
    echo "<g mask='url(#error_overlay_nav_mask0_2667_14688)'>";
    echo "<path d='M0 1.02441H7.0783C14.772 1.02441 21.7836 5.43765 25.111 12.3746L33.8889 30.6743C37.2164 37.6112 44.228 42.0244 51.9217 42.0244H59H0L0 1.02441Z' fill='var(--background-color)'></path>";
    echo "</g>";
    echo "</svg>";
    echo "</div>";
    echo "</div>";

    // Error content
    echo "<div class='error-content'>";
    echo "<div class='error-content-inner'>";
    echo "<div class='apnaphp-error-main-info'>";
    echo "<div class='apnaphp-top-info'>";
    echo "<div class='error-badge'>" . $errorType . "</div>";

    // Error toolbar
    echo "<div class='error-toolbar'>";
    echo "<button onclick='window.location.reload()' style='width:auto;border-radius:20px;padding:4px 12px 4px 12px;gap:8px;'>";
    echo "<svg width='14' height='14' viewBox='0 0 512 512' fill='none' aria-label='reload' xmlns='http://www.w3.org/2000/svg'>";
    echo "<path d='M512,104.931l-92.326-12.599l-12.633,92.334l34.629-26.307c15.775,29.965,24.092,63.481,24.092,97.64c0,115.662-94.098,209.76-209.76,209.76v43.399c139.592,0,253.159-113.567,253.159-253.159c0-43.636-11.247-86.421-32.539-124.193L512,104.931z' fill='currentColor' stroke='currentColor' stroke-width='8' />";
    echo "<path d='M2.841,256.001c0,43.634,11.247,86.421,32.539,124.191L0,407.069l92.326,12.599l12.633-92.332L70.332,353.64c-15.775-29.967-24.093-63.479-24.093-97.638C46.24,140.339,140.338,46.241,256,46.241V2.842C116.408,2.842,2.841,116.409,2.841,256.001z' fill='currentColor' stroke='currentColor' stroke-width='8' />";
    echo "</svg>";
    echo "<span>Reload</span>";
    echo "</button>";
    echo "<button class='copy-error-button' onclick='copyError()' title='Copy Error Info' aria-label='Copy Error Info'>";
    echo "<svg width='14' height='14' viewBox='0 0 14 14' fill='none' xmlns='http://www.w3.org/2000/svg'>";
    echo "<path fill-rule='evenodd' clip-rule='evenodd' d='M2.406.438c-.845 0-1.531.685-1.531 1.53v6.563c0 .846.686 1.531 1.531 1.531H3.937V8.75H2.406a.219.219 0 0 1-.219-.219V1.97c0-.121.098-.219.22-.219h4.812c.12 0 .218.098.218.219v.656H8.75v-.656c0-.846-.686-1.532-1.531-1.532H2.406zm4.375 3.5c-.845 0-1.531.685-1.531 1.53v6.563c0 .846.686 1.531 1.531 1.531h4.813c.845 0 1.531-.685 1.531-1.53V5.468c0-.846-.686-1.532-1.531-1.532H6.78zm-.218 1.53c0-.12.097-.218.218-.218h4.813c.12 0 .219.098.219.219v6.562c0 .121-.098.219-.22.219H6.782a.219.219 0 0 1-.218-.219V5.47z' fill='currentColor'></path>";
    echo "</svg>";
    echo "</button>";
    echo "<a class='docs-link-button' href='https://github.com/alsocoder/apnaphp' target='_blank' rel='noopener noreferrer' title='Go to documentation' aria-label='Go to documentation'>";
    echo "<svg width='14' height='14' viewBox='0 0 14 14' fill='none' xmlns='http://www.w3.org/2000/svg'>";
    echo "<path fill-rule='evenodd' clip-rule='evenodd' d='M0 .875h4.375C5.448.875 6.401 1.39 7 2.187A3.276 3.276 0 0 1 9.625.875H14v11.156H9.4c-.522 0-1.023.208-1.392.577l-.544.543h-.928l-.544-.543c-.369-.37-.87-.577-1.392-.577H0V.875zm6.344 3.281a1.969 1.969 0 0 0-1.969-1.968H1.312v8.53H4.6c.622 0 1.225.177 1.744.502V4.156zm1.312 7.064V4.156c0-1.087.882-1.968 1.969-1.968h3.063v8.53H9.4c-.622 0-1.225.177-1.744.502z' fill='currentColor'></path>";
    echo "</svg>";
    echo "</a>";
    echo "</div>";
    echo "</div>";
    echo "<div class='error-message'>" . $errorMessage . "</div>";
    echo "</div>";

    // Error source code display - generate for all errors
    echo "<div class='error-source-section'>";
    echo "<div class='error-source-header'>";
    echo "<h3 class='error-source-title'>Error Source</h3>";
    echo "<span class='error-source-path'>" . htmlspecialchars($error['file'] ?? '') . ":" . ($error['line'] ?? 0) . "</span>";
    echo "</div>";

    // Generate source code for all errors
    foreach (self::$errors as $errorIndex => $errorData) {
      $file = $errorData['file'] ?? '';
      $line = $errorData['line'] ?? 0;

      if ($file && $line && file_exists($file)) {
        $sourceCode = self::getErrorSourceCode($file, $line);
        echo "<div class='error-source-code' data-error-index='{$errorIndex}'" . ($errorIndex === self::$currentErrorIndex ? '' : ' style="display: none;"') . ">";
        echo $sourceCode;
        echo "</div>";
      }
    }
    echo "</div>";

    // Call stack
    echo "<div class='call-stack-header'>";
    echo "<h3 class='call-stack-title'>Call Stack</h3>";
    echo "<span class='frame-count'>" . $frameCount . "</span>";
    echo "</div>";

    echo "<div class='call-stack-content'>";
    echo $traceHtml;
    echo "</div>";

    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "</div>";

    // JavaScript for interactivity
    echo "<script>";
    echo self::getErrorPageJS();
    echo "</script>";

    echo "</body></html>";

    // Force output flush
    if (function_exists('fastcgi_finish_request')) {
      fastcgi_finish_request();
    }

    exit;
  }

  /**
   * Display production error page
   */
  private static function displayProductionError(): void
  {
    // Prevent duplicate display
    if (self::$displayed) {
      return;
    }

    self::$displayed = true;

    // Clear any existing output buffers
    while (ob_get_level()) {
      ob_end_clean();
    }

    // Check if this is an API request
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $isApiRequest = str_starts_with($requestUri, '/api/') || $requestUri === '/api';

    // For API requests, return JSON error response (production mode)
    if ($isApiRequest) {
      if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-cache, no-store, must-revalidate');
      }

      $errorResponse = [
        'error' => 'Internal Server Error',
        'message' => 'An unexpected error occurred while processing your request',
        'path' => $requestUri,
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET'
      ];

      echo json_encode($errorResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
      exit;
    }

    // Set headers only if not already sent (for HTML error page)
    if (!headers_sent()) {
      http_response_code(500);
      header('Content-Type: text/html; charset=UTF-8');
    }

    // Use the 500.html template
    $templatePath = __DIR__ . '/../../templates/500.html';

    if (file_exists($templatePath)) {
      $template = file_get_contents($templatePath);

      // Replace placeholders
      $template = str_replace('{{TITLE}}', 'Internal Server Error', $template);
      $template = str_replace('{{MESSAGE}}', 'Internal Server Error.', $template);

      echo $template;
    } else {
      // Fallback if template doesn't exist - use same design as 500.html
      echo "<!DOCTYPE html>";
      echo "<html lang='en'>";
      echo "<head>";
      echo "<meta charset='UTF-8'>";
      echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
      echo "<title>500 - Internal Server Error</title>";
      echo "<style>";
      echo "* { margin: 0; padding: 0; box-sizing: border-box; }";
      echo "body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: white; display: flex; align-items: center; justify-content: center; min-height: 100vh; }";
      echo ".error-container { display: flex; align-items: center; gap: 20px; }";
      echo ".error-code { font-size: 24px; font-weight: 600; color: #333; }";
      echo ".separator { width: 1px; height: 24px; background: #333; }";
      echo ".error-message { font-size: 16px; color: #333; }";
      echo "</style>";
      echo "</head>";
      echo "<body>";
      echo "<div class='error-container'>";
      echo "<span class='error-code'>500</span>";
      echo "<div class='separator'></div>";
      echo "<span class='error-message'>Something went wrong. Please try again later.</span>";
      echo "</div>";
      echo "</body>";
      echo "</html>";
    }

    exit;
  }

  /**
   * Get error source code with line numbers
   */
  private static function getErrorSourceCode(string $file, int $errorLine): string
  {
    if (!file_exists($file)) {
      return '<div class="source-error">File not found</div>';
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
      return '<div class="source-error">Unable to read file</div>';
    }

    $startLine = max(1, $errorLine - 5);
    $endLine = min(count($lines), $errorLine + 5);

    $html = '<div class="source-code-container">';

    for ($i = $startLine; $i <= $endLine; $i++) {
      $lineNumber = $i;
      $lineContent = htmlspecialchars($lines[$i - 1] ?? '');
      $isErrorLine = ($i === $errorLine);

      $html .= '<div class="source-line' . ($isErrorLine ? ' error-line' : '') . '">';
      $html .= '<span class="line-number">' . $lineNumber . '</span>';
      $html .= '<span class="line-content">' . $lineContent . '</span>';
      if ($isErrorLine) {
        $html .= '<span class="error-indicator">← Error here</span>';
      }
      $html .= '</div>';
    }

    $html .= '</div>';
    return $html;
  }

  /**
   * Generate call stack HTML
   */
  private static function generateCallStackHTML(array $trace): string
  {
    $html = '';
    foreach ($trace as $index => $frame) {
      $file = $frame['file'] ?? 'Unknown';
      $line = $frame['line'] ?? 0;
      $function = $frame['function'] ?? 'Unknown';
      $class = $frame['class'] ?? '';

      $html .= '<div class="stack-frame">';
      $html .= '<div class="function-name">';
      if ($class) {
        $html .= htmlspecialchars($class . '::' . $function);
      } else {
        $html .= htmlspecialchars($function);
      }
      $html .= '<svg xmlns="http://www.w3.org/2000/svg" height="16" stroke-linejoin="round" viewBox="-4 -4 24 24" width="16" class="warning-icon">';
      $html .= '<path fill-rule="evenodd" clip-rule="evenodd" d="M8.55846 2H7.44148L1.88975 13.5H14.1102L8.55846 2ZM9.90929 1.34788C9.65902 0.829456 9.13413 0.5 8.55846 0.5H7.44148C6.86581 0.5 6.34092 0.829454 6.09065 1.34787L0.192608 13.5653C-0.127943 14.2293 0.355835 15 1.09316 15H14.9068C15.6441 15 16.1279 14.2293 15.8073 13.5653L9.90929 1.34788ZM8.74997 4.75V5.5V8V8.75H7.24997V8V5.5V4.75H8.74997ZM7.99997 12C8.55226 12 8.99997 11.5523 8.99997 11C8.99997 10.4477 8.55226 10 7.99997 10C7.44769 10 6.99997 10.4477 6.99997 11C6.99997 11.5523 7.44769 12 7.99997 12Z" fill="currentColor"></path>';
      $html .= '</svg>';
      $html .= '</div>';
      $html .= '<div class="file-path">';
      $html .= htmlspecialchars($file) . ' (' . $line . ')';
      $html .= '</div>';
      $html .= '</div>';
    }
    return $html;
  }

  /**
   * Get error page CSS
   */
  private static function getErrorPageCSS(): string
  {
    return "
            * {
              margin: 0;
              padding: 0;
              box-sizing: border-box;
            }

            .apnaphp-error-container {
              font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Fira Sans', 'Droid Sans', 'Helvetica Neue', sans-serif;
              background-color: #f5f5f5;
              height: 100vh;
              width: 100vw;
              position: fixed;
              top: 0;
              left: 0;
              z-index: 9999;
              overflow: hidden;
              display: flex;
              align-items: center;
              justify-content: center;
              position: relative;
            }

            .apnaphp-error-container .apnaphp-error-card {
              width: 90%;
              max-width: 960px;
              height: 80vh;
              display: flex;
              flex-direction: column;
              overflow: hidden;
              border-bottom-left-radius: 12px;
              border-bottom-right-radius: 12px;
            }

            .apnaphp-error-container .pagination {
              display: flex;
              align-items: center;
              gap: 8px;
              color: #333;
              font-size: 14px;
              font-weight: 500;
            }

            .apnaphp-error-container .pagination button {
              background: #e6e6e6;
              border: none;
              border-radius: 50%;
              width: 24px;
              height: 24px;
              cursor: pointer;
              color: #666;
              font-size: 12px;
              display: flex;
              align-items: center;
              justify-content: center;
              transition: all 0.2s ease;
            }

            .apnaphp-error-container .pagination button:hover {
              background: #e0e0e0;
            }

            .apnaphp-error-container .pagination button:disabled {
              opacity: 0.5;
              cursor: not-allowed;
            }

            .apnaphp-error-container .pagination button.disabled {
              opacity: 0.5;
              cursor: not-allowed;
              pointer-events: none;
            }

            .apnaphp-error-container .pagination span {
              letter-spacing: 1px;
              color: #666666;
            }

            .apnaphp-error-container .dev-info {
              display: flex;
              align-items: center;
              gap: 8px;
              font-size: 14px;
              background: white;
              padding: 4px 8px;
              border-radius: 20px;
              border: 1px solid #e0e0e0;
            }

            .apnaphp-error-container .status-dot {
              width: 8px;
              height: 8px;
              border-radius: 50%;
              background-color: #ff9500;
              box-shadow: 0 0 8px rgba(255, 149, 0, 0.4);
            }

            .apnaphp-error-container .apnaphp-info {
              color: #333;
              font-weight: 500;
            }

            .apnaphp-error-container .turbopack {
              background: linear-gradient(90deg, #ff6b9d, #4ecdc4);
              -webkit-background-clip: text;
              -webkit-text-fill-color: transparent;
              background-clip: text;
              font-weight: 600;
            }


            .apnaphp-error-container .error-content {
              border-radius: 12px;
              border-top-left-radius: 0;
              border-top-right-radius: 0;
              height: 90%;
              padding: 12px 16px;
              position: relative;
              background-color: #ffffff;
              border: 1px solid #eaeaea;
              display: flex;
            }
            .apnaphp-error-container .error-content-inner {
              flex: 1;
              overflow-y: hidden;
              padding-right: 0;
              transition: all 0.3s ease;
            }

            .apnaphp-error-container .error-content-inner:hover {
              overflow-y: auto;
              padding-right: 8px;
            }
            
            .apnaphp-error-container .apnaphp-error-main-info {
              position: sticky;
              top: 0;
              z-index: 1;
              background-color: #ffffff;
              padding-bottom: 8px;
            }
            .apnaphp-error-container .apnaphp-error-main-info .apnaphp-top-info {
              display: flex;
              align-items: center;
              justify-content: space-between;
            }

            .apnaphp-error-container .error-toolbar {
              display: flex;
              gap: 8px;
            }

            .apnaphp-error-container .error-toolbar button,
            .apnaphp-error-container .error-toolbar a {
              width: 32px;
              height: 32px;
              border: 1px solid #e0e0e0;
              border-radius: 50%;
              background: white;
              display: flex;
              align-items: center;
              justify-content: center;
              cursor: pointer;
              text-decoration: none;
              transition: all 0.2s ease;
            }

            .apnaphp-error-container .error-toolbar button:hover,
            .apnaphp-error-container .error-toolbar a:hover {
              background: #f5f5f5;
              border-color: #ccc;
            }

            .apnaphp-error-container .error-toolbar svg {
              color: #666;
            }

            .apnaphp-error-container .error-badge {
              background-color: #fee;
              color: #d73a49;
              padding: 4px 8px;
              border-radius: 6px;
              font-size: 12px;
              font-weight: 500;
              display: inline-block;
              margin-bottom: 16px;
            }

            .apnaphp-error-container .error-message {
              font-size: 16px;
              font-weight: 600;
              color: #d73a49;
              line-height: 1.2;
            }

            .apnaphp-error-container .error-source-section {
              margin-bottom: 16px;
              border: 1px solid #e0e0e0;
              border-radius: 8px;
              overflow: hidden;
            }

            .apnaphp-error-container .error-source-header {
              background: #f8f9fa;
              padding: 12px 16px;
              border-bottom: 1px solid #e0e0e0;
              display: flex;
              align-items: center;
              justify-content: space-between;
            }

            .apnaphp-error-container .error-source-title {
              font-size: 14px;
              font-weight: 600;
              color: #000;
              margin: 0;
            }

            .apnaphp-error-container .error-source-path {
              font-size: 12px;
              color: #666;
              font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
              background: #e9ecef;
              padding: 2px 6px;
              border-radius: 4px;
            }

            .apnaphp-error-container .error-source-code {
              background: #f8f9fa;
              max-height: 200px;
              overflow-y: auto;
            }

            .apnaphp-error-container .source-code-container {
              font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
              font-size: 13px;
              line-height: 1.4;
            }

            .apnaphp-error-container .source-line {
              display: flex;
              align-items: center;
              padding: 2px 16px;
              border-left: 3px solid transparent;
            }

            .apnaphp-error-container .source-line:hover {
              background: #e9ecef;
            }

            .apnaphp-error-container .source-line.error-line {
              background: #fff5f5;
              border-left-color: #dc3545;
            }

            .apnaphp-error-container .line-number {
              color: #999;
              width: 40px;
              text-align: right;
              margin-right: 12px;
              user-select: none;
              font-size: 12px;
            }

            .apnaphp-error-container .line-content {
              flex: 1;
              color: #333;
              word-break: break-all;
            }

            .apnaphp-error-container .error-indicator {
              color: #dc3545;
              font-weight: 600;
              margin-left: 8px;
              font-size: 12px;
            }

            .apnaphp-error-container .source-error {
              padding: 16px;
              color: #dc3545;
              text-align: center;
              font-style: italic;
            }

            .apnaphp-error-container .call-stack-header {
              display: flex;
              align-items: center;
              gap: 8px;
              margin-bottom: 8px;
            }

            .apnaphp-error-container .call-stack-title {
              font-size: 14px;
              font-weight: 600;
              color: #000;
            }

            .apnaphp-error-container .frame-count {
              background-color: #f0f0f0;
              color: #666;
              padding: 2px 6px;
              border-radius: 4px;
              font-size: 12px;
            }

            .apnaphp-error-container .stack-frame {
              margin-bottom: 12px;
              padding: 8px 0;
              border-bottom: 1px solid #f0f0f0;
            }

            .apnaphp-error-container .stack-frame:last-child {
              border-bottom: none;
            }

            .apnaphp-error-container .function-name {
              font-weight: 600;
              color: #000;
              font-size: 14px;
              margin-bottom: 4px;
              display: flex;
              align-items: center;
              gap: 8px;
            }

            .apnaphp-error-container .warning-icon {
              font-size: 14px;
              color: #ffc107;
              margin-left: 0;
              font-weight: normal;
            }

            .apnaphp-error-container .file-path {
              color: #666;
              font-size: 12px;
              font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
              margin-left: 20px;
            }

            /* Call stack content styles */
            .apnaphp-error-container .call-stack-content {
              margin-top: 8px;
            }

            /* Scrollbar styling */
            .apnaphp-error-container ::-webkit-scrollbar {
              width: 4px;
              height: 4px;
            }

            .apnaphp-error-container ::-webkit-scrollbar-track {
              background: #f1f1f1;
            }

            .apnaphp-error-container ::-webkit-scrollbar-thumb {
              background: #c1c1c1;
              border-radius: 2px;
            }

            .apnaphp-error-container ::-webkit-scrollbar-thumb:hover {
              background: #999;
            }

            .apnaphp-error-container [data-apnaphp-error-overlay-nav] {
              --stroke-color: #eaeaea;
              --background-color: #ffffff;
              --apnaphp-dialog-radius: 12px;
              --apnaphp-dialog-notch-height: 42px;
              --apnaphp-dialog-border-width: 1px;
              display: flex;
              justify-content: space-between;
              align-items: center;
              width: 100%;
              position: relative;
              z-index: 2;
              outline: none;
              translate: var(--apnaphp-dialog-border-width) var(--apnaphp-dialog-border-width);
              max-width: 100%;
            }

            .apnaphp-error-container [data-apnaphp-error-overlay-nav] {
              .error-overlay-notch {
                translate: calc(var(--apnaphp-dialog-border-width) * -1);
                width: auto;
                height: var(--apnaphp-dialog-notch-height);
                padding: 12px;
                background: #ffffff;
                border: var(--apnaphp-dialog-border-width) solid #eaeaea;
                border-bottom: none;
                position: relative;
              }
            }

            .apnaphp-error-container [data-apnaphp-error-overlay-nav] {
              & .error-overlay-notch {
                &[data-side='left'] {
                  padding-right: 0;
                  border-radius: var(--apnaphp-dialog-radius) 0 0 0;
                }
              }
            }

            .apnaphp-error-container [data-apnaphp-error-overlay-nav] {
              & .error-overlay-notch {
                &[data-side='right'] {
                  padding-left: 0;
                  border-radius: 0 var(--apnaphp-dialog-radius) 0 0;
                }
              }
            }

            svg {
              overflow: hidden;
              vertical-align: middle;
            }

            .apnaphp-error-container [data-apnaphp-error-overlay-nav] {
              & .error-overlay-notch {
                .error-overlay-notch-tail {
                  position: absolute;
                  top: calc(var(--apnaphp-dialog-border-width) * -1);
                  pointer-events: none;
                  z-index: -1;
                  height: calc(100% + var(--apnaphp-dialog-border-width));
                }
              }
            }

            .apnaphp-error-container [data-apnaphp-error-overlay-nav] {
              & .error-overlay-notch {
                &[data-side='left'] {
                  .error-overlay-notch-tail {
                    right: -45px;
                  }
                }
              }
            }

            .apnaphp-error-container [data-apnaphp-error-overlay-nav] {
              & .error-overlay-notch {
                &[data-side='right'] {
                  .error-overlay-notch-tail {
                    left: -45px;
                    transform: rotateY(180deg);
                  }
                }
              }
            }

            .apnaphp-error-container .error-toolbar a,
            .apnaphp-error-container .error-toolbar button {
              display: flex !important;
              gap: 4px !important;
              align-items: center !important;
            }

            .apnaphp-error-container .error-toolbar a span,
            .apnaphp-error-container .error-toolbar button span {
              font-size: 12px;
            }

            @media (max-width: 445px) {

              .apnaphp-error-container .error-toolbar a,
              .apnaphp-error-container .error-toolbar button {
                border-radius: 50% !important;
                width: 32px !important;
                padding: 0 !important;
              }

              .apnaphp-error-container .error-toolbar a span,
              .apnaphp-error-container .error-toolbar button span {
                display: none;
              }
            }
        ";
  }

  /**
   * Get error page JavaScript
   */
  private static function getErrorPageJS(): string
  {
    $totalErrors = count(self::$errors);
    $currentIndex = self::$currentErrorIndex;

    return "
          const totalErrors = " . $totalErrors . ";
          let currentIndex = " . $currentIndex . ";
          const errors = " . json_encode(self::$errors) . ";
          
          function updateErrorDisplay(index) {
            if (index < 0 || index >= totalErrors) return;
            
            currentIndex = index;
            const error = errors[index];
            
            // Update error badge
            const errorBadge = document.querySelector('.error-badge');
            if (errorBadge) {
              errorBadge.textContent = error.type || 'Error';
            }
            
            // Update error message
            const errorMessage = document.querySelector('.error-message');
            if (errorMessage) {
              errorMessage.textContent = error.message || 'No error message';
            }
            
            // Update error source
            const errorSourcePath = document.querySelector('.error-source-path');
            if (errorSourcePath && error.file) {
              errorSourcePath.textContent = error.file + ':' + error.line;
            }
            
            // Update call stack header
            const callStackContainer = document.querySelector('.call-stack-header');
            if (callStackContainer) {
              const frameCount = callStackContainer.querySelector('.frame-count');
              if (frameCount) {
                frameCount.textContent = error.trace ? error.trace.length : 0;
              }
            }
            
            // Update call stack content
            const callStackContent = document.querySelector('.call-stack-content');
            if (callStackContent && error.trace) {
              callStackContent.innerHTML = '';
              error.trace.forEach((frame, frameIndex) => {
                const frameDiv = document.createElement('div');
                frameDiv.className = 'stack-frame';
                
                const functionName = document.createElement('div');
                functionName.className = 'function-name';
                
                const functionText = document.createElement('span');
                functionText.textContent = (frame.class ? frame.class + '::' : '') + (frame.function || 'Unknown');
                
                const warningIcon = document.createElement('span');
                warningIcon.className = 'warning-icon';
                warningIcon.innerHTML = '⚠';
                
                functionName.appendChild(functionText);
                functionName.appendChild(warningIcon);
                
                const filePath = document.createElement('div');
                filePath.className = 'file-path';
                filePath.textContent = (frame.file || 'Unknown') + ' (' + (frame.line || 'Unknown') + ')';
                
                frameDiv.appendChild(functionName);
                frameDiv.appendChild(filePath);
                callStackContent.appendChild(frameDiv);
              });
            }
            
            // Update code snippet with error highlighting
            const codeContainer = document.querySelector('.code-container');
            if (codeContainer && error.file && error.line) {
              const codeLines = codeContainer.querySelectorAll('.code-line');
              codeLines.forEach((line, lineIndex) => {
                line.classList.remove('error-line');
                if (lineIndex + 1 === error.line) {
                  line.classList.add('error-line');
                }
              });
            }
            
            // Update error source section with new file and line
            const errorSourceSection = document.querySelector('.error-source-section');
            if (errorSourceSection && error.file && error.line) {
              // Update the error source path
              const errorSourcePath = errorSourceSection.querySelector('.error-source-path');
              if (errorSourcePath) {
                errorSourcePath.textContent = error.file + ':' + error.line;
              }
              
              // Hide all code previews and find current one
              const allCodePreviews = errorSourceSection.querySelectorAll('.error-source-code');
              let currentCodePreview = null;
              
              allCodePreviews.forEach(preview => {
                preview.style.display = 'none';
                if (preview.getAttribute('data-error-index') == index) {
                  currentCodePreview = preview;
                }
              });
              
              // Show the code preview for current error
              if (currentCodePreview) {
                currentCodePreview.style.display = 'block';
              }
            }
            
            // Update pagination
            const paginationSpan = document.querySelector('.pagination span');
            if (paginationSpan) {
              paginationSpan.textContent = (index + 1) + '/' + totalErrors;
            }
            
            // Update button states
            const prevBtn = document.querySelector('.pagination button:first-child');
            const nextBtn = document.querySelector('.pagination button:last-child');
            
            if (prevBtn) {
              prevBtn.disabled = index === 0;
              prevBtn.classList.toggle('disabled', index === 0);
            }
            
            if (nextBtn) {
              nextBtn.disabled = index >= totalErrors - 1;
              nextBtn.classList.toggle('disabled', index >= totalErrors - 1);
            }
            
            // Update URL without reload (start from 1, not 0)
            const url = new URL(window.location);
            url.searchParams.set('error', index + 1);
            window.history.replaceState({}, '', url);
          }
          
          function previousError() {
            if (currentIndex > 0) {
              updateErrorDisplay(currentIndex - 1);
            }
          }
          
          function nextError() {
            if (currentIndex < totalErrors - 1) {
              updateErrorDisplay(currentIndex + 1);
            }
          }
          
          function copyError() {
            const errorText = document.querySelector('.error-message').textContent;
            navigator.clipboard.writeText(errorText).then(() => {
              const toast = document.createElement('div');
              toast.style.cssText = 'position:fixed;top:20px;right:20px;background:#10b981;color:white;padding:12px 20px;border-radius:8px;font-size:14px;z-index:1000;';
              toast.textContent = 'Error copied to clipboard!';
              document.body.appendChild(toast);
              setTimeout(() => toast.remove(), 3000);
            });
          }
          
          function openDocs() {
            window.open('https://github.com/alsocoder/apnaphp', '_blank');
          }
          
          // Handle URL parameter for error navigation on page load
          const urlParams = new URLSearchParams(window.location.search);
          const errorParam = urlParams.get('error');
          if (errorParam !== null) {
            const errorIndex = parseInt(errorParam) - 1; // Convert from 1-based to 0-based
            if (errorIndex >= 0 && errorIndex < totalErrors) {
              updateErrorDisplay(errorIndex);
            }
          }
          
          // Add keyboard navigation
          document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') {
              previousError();
            } else if (e.key === 'ArrowRight') {
              nextError();
            }
          });
        ";
  }


  /**
   * Simulate execution with error suppression to catch all potential errors
   */
  private static function simulateExecutionWithErrorSuppression(string $file): void
  {
    $lines = file($file, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
      return;
    }

    // Create a temporary file with error suppression
    $tempFile = tempnam(sys_get_temp_dir(), 'apnaphp_error_analysis_');
    $tempContent = "<?php\n";

    // Add error suppression and custom error handler
    $tempContent .= "
    set_error_handler(function(\$severity, \$message, \$file, \$line) {
      // This will be called for each error during simulation
      return true; // Suppress the error
    });
    
    // Capture all errors during execution
    \$capturedErrors = [];
    set_error_handler(function(\$severity, \$message, \$file, \$line) use (&\$capturedErrors) {
      \$capturedErrors[] = [
        'severity' => \$severity,
        'message' => \$message,
        'file' => \$file,
        'line' => \$line
      ];
      return true;
    });
    
    // Include the original file
    try {
      include '$file';
    } catch (Throwable \$e) {
      \$capturedErrors[] = [
        'severity' => 'Exception',
        'message' => \$e->getMessage(),
        'file' => \$e->getFile(),
        'line' => \$e->getLine()
      ];
    }
    
    // Output captured errors as JSON
    echo json_encode(\$capturedErrors);
    ";

    file_put_contents($tempFile, $tempContent);

    // Execute the temporary file and capture output
    $output = [];
    $returnCode = 0;
    exec("php \"$tempFile\" 2>&1", $output, $returnCode);

    // Clean up
    unlink($tempFile);

    // Parse the captured errors
    if (!empty($output)) {
      $jsonOutput = implode('', $output);
      $capturedErrors = json_decode($jsonOutput, true);

      if (is_array($capturedErrors)) {
        foreach ($capturedErrors as $capturedError) {
          // Check if this error already exists
          $exists = false;
          foreach (self::$errors as $existingError) {
            if (($existingError['file'] ?? '') === ($capturedError['file'] ?? '') &&
              ($existingError['line'] ?? 0) === ($capturedError['line'] ?? 0) &&
              strpos($existingError['message'] ?? '', $capturedError['message'] ?? '') !== false
            ) {
              $exists = true;
              break;
            }
          }

          if (!$exists) {
            $error = [
              'type' => 'Simulated Error',
              'severity' => self::getSeverityName($capturedError['severity'] ?? E_WARNING) . ' (Simulated)',
              'message' => $capturedError['message'] ?? 'Unknown error',
              'file' => $capturedError['file'] ?? $file,
              'line' => $capturedError['line'] ?? 0,
              'trace' => [],
              'timestamp' => date('Y-m-d H:i:s'),
              'url' => $_SERVER['REQUEST_URI'] ?? '/',
              'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
              'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
              'signature' => md5('simulated_' . $file . ($capturedError['line'] ?? 0))
            ];

            self::$errors[] = $error;
          }
        }
      }
    }
  }


  /**
   * Get severity name
   */
  private static function getSeverityName(int $severity): string
  {
    $severities = [
      E_ERROR => 'Fatal Error',
      E_WARNING => 'Warning',
      E_PARSE => 'Parse Error',
      E_NOTICE => 'Notice',
      E_CORE_ERROR => 'Core Error',
      E_CORE_WARNING => 'Core Warning',
      E_COMPILE_ERROR => 'Compile Error',
      E_COMPILE_WARNING => 'Compile Warning',
      E_USER_ERROR => 'User Error',
      E_USER_WARNING => 'User Warning',
      E_USER_NOTICE => 'User Notice',
      E_STRICT => 'Strict Notice',
      E_RECOVERABLE_ERROR => 'Recoverable Error',
      E_DEPRECATED => 'Deprecated',
      E_USER_DEPRECATED => 'User Deprecated'
    ];

    return $severities[$severity] ?? 'Unknown Error';
  }
}
