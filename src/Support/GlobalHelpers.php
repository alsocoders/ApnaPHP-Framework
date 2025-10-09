<?php

use ApnaPHP\Support\NotFound;
use ApnaPHP\Routing\Response;
use ApnaPHP\Support\Console;

/**
 * Global Helper Functions
 * 
 * Functions available globally in ApnaPHP applications
 */

if (!function_exists('notFound')) {
  /**
   * Trigger a 404 response programmatically
   * Similar to Next.js 15's notFound() function
   */
  function notFound(string $message = 'Page not found', int $status = 404): Response
  {
    return NotFound::notFound($message, $status);
  }
}

if (!function_exists('redirect')) {
  /**
   * Create a redirect response
   */
  function redirect(string $url, int $status = 302): Response
  {
    return Response::redirect($url, $status);
  }
}

if (!function_exists('json')) {
  /**
   * Create a JSON response
   */
  function json(mixed $data, int $status = 200): Response
  {
    return Response::json($data, $status);
  }
}

if (!function_exists('html')) {
  /**
   * Create an HTML response
   */
  function html(string $content, int $status = 200): Response
  {
    return Response::html($content, $status);
  }
}

if (!function_exists('abort')) {
  /**
   * Abort the request with a specific status code
   */
  function abort(int $status, string $message = ''): Response
  {
    $messages = [
      400 => 'Bad Request',
      401 => 'Unauthorized',
      403 => 'Forbidden',
      404 => 'Not Found',
      405 => 'Method Not Allowed',
      422 => 'Unprocessable Entity',
      429 => 'Too Many Requests',
      500 => 'Internal Server Error',
      502 => 'Bad Gateway',
      503 => 'Service Unavailable',
    ];

    $defaultMessage = $messages[$status] ?? 'Error';
    $message = $message ?: $defaultMessage;

    return Response::html(
      "<div style='text-align: center; padding: 2rem; font-family: Arial, sans-serif;'>
                <h1>{$status} - {$message}</h1>
                <p>An error occurred while processing your request.</p>
                <a href='/' style='color: #007bff; text-decoration: none;'>← Go Home</a>
            </div>"
    )->status($status);
  }
}

if (!function_exists('customNotFound')) {
  /**
   * Create a custom 404 response with data
   */
  function customNotFound(array $data = []): Response
  {
    return NotFound::customNotFound($data);
  }
}

if (!function_exists('serverError')) {
  /**
   * Trigger a 500 response programmatically
   */
  function serverError(string $message = 'Internal Server Error', int $status = 500): Response
  {
    return NotFound::serverError($message, $status);
  }
}

if (!function_exists('customServerError')) {
  /**
   * Create a custom 500 response with data
   */
  function customServerError(array $data = []): Response
  {
    return NotFound::customServerError($data);
  }
}

if (!function_exists('maintenanceMode')) {
  /**
   * Trigger a 503 maintenance mode response
   */
  function maintenanceMode(string $message = 'Site is under maintenance', int $status = 503): Response
  {
    return NotFound::maintenanceMode($message, $status);
  }
}

if (!function_exists('customMaintenanceMode')) {
  /**
   * Create a custom 503 maintenance response with data
   */
  function customMaintenanceMode(array $data = []): Response
  {
    return NotFound::customMaintenanceMode($data);
  }
}

if (!function_exists('env')) {
  /**
   * Get environment variable value
   */
  function env(string $key, mixed $default = null): mixed
  {
    return \ApnaPHP\Support\Env::get($key, $default);
  }
}

if (!function_exists('metadata')) {
  /**
   * Create and set metadata automatically
   */
  function metadata(array $data = []): \ApnaPHP\Support\Metadata
  {
    // Check if we're in content generation mode (don't override metadata)
    if (isset($GLOBALS['_APNAPHP_CONTENT_GENERATION']) && $GLOBALS['_APNAPHP_CONTENT_GENERATION']) {
      // Return current metadata without modifying it
      $currentMetadata = \ApnaPHP\Support\Helpers::getMetadata();
      return $currentMetadata ?: new \ApnaPHP\Support\Metadata();
    }

    $metadata = \ApnaPHP\Support\Metadata::fromObject($data);

    // Get current metadata and merge if it exists
    $currentMetadata = \ApnaPHP\Support\Helpers::getMetadata();
    if ($currentMetadata) {
      // Child metadata should override parent metadata
      $mergedMetadata = $currentMetadata->merge($metadata);
      \ApnaPHP\Support\Helpers::setMetadata($mergedMetadata);
      return $mergedMetadata;
    } else {
      \ApnaPHP\Support\Helpers::setMetadata($metadata);
      return $metadata;
    }
  }
}

if (!function_exists('setMetadata')) {
  /**
   * Set page metadata
   */
  function setMetadata(\ApnaPHP\Support\Metadata $metadata): void
  {
    \ApnaPHP\Support\Helpers::setMetadata($metadata);
  }
}

if (!function_exists('getMetadata')) {
  /**
   * Get current page metadata
   */
  function getMetadata(): ?\ApnaPHP\Support\Metadata
  {
    return \ApnaPHP\Support\Helpers::getMetadata();
  }
}

if (!function_exists('mergeMetadata')) {
  /**
   * Merge metadata with existing
   */
  function mergeMetadata(array $data): void
  {
    \ApnaPHP\Support\Helpers::mergeMetadata($data);
  }
}

if (!function_exists('title')) {
  /**
   * Set page title
   */
  function title(string $title): void
  {
    $metadata = getMetadata() ?? metadata();
    $metadata->title($title);
    setMetadata($metadata);
  }
}

if (!function_exists('description')) {
  /**
   * Set page description
   */
  function description(string $description): void
  {
    $metadata = getMetadata() ?? metadata();
    $metadata->description($description);
    setMetadata($metadata);
  }
}

if (!function_exists('keywords')) {
  /**
   * Set page keywords
   */
  function keywords(string $keywords): void
  {
    $metadata = getMetadata() ?? metadata();
    $metadata->keywords($keywords);
    setMetadata($metadata);
  }
}

if (!function_exists('canonical')) {
  /**
   * Set canonical URL
   */
  function canonical(string $url): void
  {
    $metadata = getMetadata() ?? metadata();
    $metadata->canonical($url);
    setMetadata($metadata);
  }
}

if (!function_exists('openGraph')) {
  /**
   * Set Open Graph data
   */
  function openGraph(array $data): void
  {
    $metadata = getMetadata() ?? metadata();
    $metadata->openGraph($data);
    setMetadata($metadata);
  }
}

if (!function_exists('twitter')) {
  /**
   * Set Twitter card data
   */
  function twitter(array $data): void
  {
    $metadata = getMetadata() ?? metadata();
    $metadata->twitter($data);
    setMetadata($metadata);
  }
}

if (!function_exists('meta')) {
  /**
   * Add custom meta tag
   */
  function meta(string $name, string $content, string $property = null): void
  {
    $metadata = getMetadata() ?? metadata();
    $metadata->custom($name, $content, $property);
    setMetadata($metadata);
  }
}

if (!function_exists('structuredData')) {
  /**
   * Add structured data (JSON-LD)
   */
  function structuredData(array $data): void
  {
    $metadata = getMetadata() ?? metadata();
    $metadata->structuredData($data);
    setMetadata($metadata);
  }
}

if (!function_exists('fileUpload')) {
  /**
   * Create file upload helper instance
   */
  function fileUpload(array $file, string $uploadPath = 'uploads'): \ApnaPHP\Support\FileUpload
  {
    return new \ApnaPHP\Support\FileUpload($file, $uploadPath);
  }
}

if (!function_exists('downloadFile')) {
  /**
   * Create file download response
   */
  function downloadFile(string $filePath, string $filename = null, array $headers = []): \ApnaPHP\Routing\Response
  {
    return \ApnaPHP\Routing\Response::download($filePath, $filename, $headers);
  }
}

if (!function_exists('serveFile')) {
  /**
   * Create file serving response (inline display)
   */
  function serveFile(string $filePath, string $filename = null, array $headers = []): \ApnaPHP\Routing\Response
  {
    return \ApnaPHP\Routing\Response::file($filePath, $filename, $headers);
  }
}

if (!function_exists('validate')) {
  /**
   * Create validation instance
   */
  function validate(array $data = []): \ApnaPHP\Support\Validation
  {
    return new \ApnaPHP\Support\Validation($data);
  }
}

if (!function_exists('validateRequest')) {
  /**
   * Validate request data with rules
   */
  function validateRequest(array $rules, array $messages = []): \ApnaPHP\Support\Validation
  {
    $data = array_merge($_GET, $_POST);
    $validation = new \ApnaPHP\Support\Validation($data);
    $validation->rules($rules);

    if (!empty($messages)) {
      $validation->messages($messages);
    }

    $validation->validate();
    return $validation;
  }
}

if (!function_exists('validateField')) {
  /**
   * Validate a single field
   */
  function validateField(string $field, mixed $value, string $rules, array $messages = []): \ApnaPHP\Support\Validation
  {
    $validation = new \ApnaPHP\Support\Validation([$field => $value]);
    $validation->rules([$field => $rules]);

    if (!empty($messages)) {
      $validation->messages($messages);
    }

    $validation->validate();
    return $validation;
  }
}

if (!function_exists('isValidEmail')) {
  /**
   * Check if email is valid
   */
  function isValidEmail(string $email): bool
  {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
  }
}

if (!function_exists('isValidUrl')) {
  /**
   * Check if URL is valid
   */
  function isValidUrl(string $url): bool
  {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
  }
}

if (!function_exists('isValidIp')) {
  /**
   * Check if IP is valid
   */
  function isValidIp(string $ip): bool
  {
    return filter_var($ip, FILTER_VALIDATE_IP) !== false;
  }
}

if (!function_exists('isValidPhone')) {
  /**
   * Check if phone number is valid
   */
  function isValidPhone(string $phone): bool
  {
    $phone = preg_replace('/[^\d]/', '', $phone);
    return strlen($phone) >= 7 && strlen($phone) <= 15;
  }
}

if (!function_exists('isValidCreditCard')) {
  /**
   * Check if credit card is valid using Luhn algorithm
   */
  function isValidCreditCard(string $cardNumber): bool
  {
    $cardNumber = preg_replace('/[\s-]/', '', $cardNumber);

    if (!ctype_digit($cardNumber) || strlen($cardNumber) < 13 || strlen($cardNumber) > 19) {
      return false;
    }

    $sum = 0;
    $length = strlen($cardNumber);

    for ($i = 0; $i < $length; $i++) {
      $digit = (int) $cardNumber[$length - $i - 1];

      if ($i % 2 === 1) {
        $digit *= 2;
        if ($digit > 9) {
          $digit -= 9;
        }
      }

      $sum += $digit;
    }

    return $sum % 10 === 0;
  }
}

if (!function_exists('isValidUuid')) {
  /**
   * Check if UUID is valid
   */
  function isValidUuid(string $uuid): bool
  {
    return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uuid) === 1;
  }
}

if (!function_exists('sanitizeInput')) {
  /**
   * Sanitize input data
   */
  function sanitizeInput(mixed $input): mixed
  {
    if (is_array($input)) {
      return array_map('sanitizeInput', $input);
    }

    if (is_string($input)) {
      return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    return $input;
  }
}

if (!function_exists('escapeHtml')) {
  /**
   * Escape HTML content
   */
  function escapeHtml(string $content): string
  {
    return htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
  }
}

if (!function_exists('cleanString')) {
  /**
   * Clean string (remove special characters, trim, etc.)
   */
  function cleanString(string $string): string
  {
    return trim(preg_replace('/[^\w\s-]/', '', $string));
  }
}

if (!function_exists('auth')) {
  /**
   * Get authentication instance
   */
  function auth(): \ApnaPHP\Support\Auth
  {
    return \ApnaPHP\Support\Auth::getInstance();
  }
}

if (!function_exists('user')) {
  /**
   * Get current authenticated user
   */
  function user(): ?array
  {
    return auth()->user();
  }
}

if (!function_exists('userId')) {
  /**
   * Get current user ID
   */
  function userId(): ?int
  {
    return auth()->id();
  }
}

if (!function_exists('userEmail')) {
  /**
   * Get current user email
   */
  function userEmail(): ?string
  {
    return auth()->email();
  }
}

if (!function_exists('userName')) {
  /**
   * Get current user name
   */
  function userName(): ?string
  {
    return auth()->name();
  }
}

if (!function_exists('userRole')) {
  /**
   * Get current user role
   */
  function userRole(): ?string
  {
    return auth()->role();
  }
}

if (!function_exists('isLoggedIn')) {
  /**
   * Check if user is logged in
   */
  function isLoggedIn(): bool
  {
    return auth()->check();
  }
}

if (!function_exists('isGuest')) {
  /**
   * Check if user is guest (not logged in)
   */
  function isGuest(): bool
  {
    return auth()->guest();
  }
}

if (!function_exists('isAdmin')) {
  /**
   * Check if current user is admin
   */
  function isAdmin(): bool
  {
    return auth()->isAdmin();
  }
}

if (!function_exists('hasRole')) {
  /**
   * Check if current user has specific role
   */
  function hasRole(string $role): bool
  {
    return auth()->hasRole($role);
  }
}

if (!function_exists('requireAuth')) {
  /**
   * Require user to be authenticated
   */
  function requireAuth(): void
  {
    auth()->requireAuth();
  }
}

if (!function_exists('requireRole')) {
  /**
   * Require user to have specific role
   */
  function requireRole(string $role): void
  {
    auth()->requireRole($role);
  }
}

if (!function_exists('requireAdmin')) {
  /**
   * Require user to be admin
   */
  function requireAdmin(): void
  {
    auth()->requireAdmin();
  }
}

if (!function_exists('login')) {
  /**
   * Attempt to login user
   */
  function login(array $credentials, bool $remember = false): bool
  {
    return auth()->attempt($credentials, $remember);
  }
}

if (!function_exists('logout')) {
  /**
   * Logout current user
   */
  function logout(): void
  {
    auth()->logout();
  }
}

if (!function_exists('register')) {
  /**
   * Register new user
   */
  function register(array $data): array
  {
    return auth()->register($data);
  }
}

if (!function_exists('hashPassword')) {
  /**
   * Hash password
   */
  function hashPassword(string $password): string
  {
    return auth()->hashPassword($password);
  }
}

if (!function_exists('verifyPassword')) {
  /**
   * Verify password against hash
   */
  function verifyPassword(string $password, string $hash): bool
  {
    return auth()->verifyPassword($password, $hash);
  }
}

if (!function_exists('changePassword')) {
  /**
   * Change user password
   */
  function changePassword(string $currentPassword, string $newPassword): bool
  {
    return auth()->changePassword($currentPassword, $newPassword);
  }
}

if (!function_exists('generatePasswordResetToken')) {
  /**
   * Generate password reset token
   */
  function generatePasswordResetToken(string $email): ?string
  {
    return auth()->generatePasswordResetToken($email);
  }
}

if (!function_exists('resetPassword')) {
  /**
   * Reset password with token
   */
  function resetPassword(string $token, string $newPassword): bool
  {
    return auth()->resetPassword($token, $newPassword);
  }
}

if (!function_exists('csrfToken')) {
  /**
   * Generate CSRF token
   */
  function csrfToken(): string
  {
    if (!isset($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
  }
}

if (!function_exists('verifyCsrfToken')) {
  /**
   * Verify CSRF token
   */
  function verifyCsrfToken(string $token): bool
  {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
  }
}

if (!function_exists('csrfField')) {
  /**
   * Generate CSRF hidden input field
   */
  function csrfField(): string
  {
    return '<input type="hidden" name="_token" value="' . csrfToken() . '">';
  }
}

if (!function_exists('old')) {
  /**
   * Get old input value (for form repopulation)
   */
  function old(string $key, mixed $default = ''): mixed
  {
    return $_SESSION['old_input'][$key] ?? $default;
  }
}

if (!function_exists('flash')) {
  /**
   * Set flash message
   */
  function flash(string $key, mixed $value): void
  {
    $_SESSION['flash'][$key] = $value;
  }
}

if (!function_exists('getFlash')) {
  /**
   * Get and remove flash message
   */
  function getFlash(string $key, mixed $default = null): mixed
  {
    $value = $_SESSION['flash'][$key] ?? $default;
    unset($_SESSION['flash'][$key]);
    return $value;
  }
}

if (!function_exists('hasFlash')) {
  /**
   * Check if flash message exists
   */
  function hasFlash(string $key): bool
  {
    return isset($_SESSION['flash'][$key]);
  }
}

if (!function_exists('redirect')) {
  /**
   * Create redirect response with chaining support
   */
  function redirect(string $url = null, int $status = 302): \ApnaPHP\Routing\Response
  {
    if ($url === null) {
      return new \ApnaPHP\Routing\Response('', $status, ['Location' => '']);
    }
    return \ApnaPHP\Routing\Response::redirect($url, $status);
  }
}

if (!function_exists('redirectBack')) {
  /**
   * Redirect back to previous page
   */
  function redirectBack(int $status = 302): \ApnaPHP\Routing\Response
  {
    $referer = $_SERVER['HTTP_REFERER'] ?? '/';
    return redirect($referer, $status);
  }
}

// Console Logging Functions
if (!function_exists('console_log')) {
  /**
   * Log message to console (alias for Console::log)
   */
  function console_log(string $level, string $message, array $context = []): void
  {
    Console::log($level, $message, $context);
  }
}

if (!function_exists('console_error')) {
  /**
   * Log error message to console
   */
  function console_error(string $message, array $context = []): void
  {
    Console::error($message, $context);
  }
}

if (!function_exists('console_warning')) {
  /**
   * Log warning message to console
   */
  function console_warning(string $message, array $context = []): void
  {
    Console::warning($message, $context);
  }
}

if (!function_exists('console_success')) {
  /**
   * Log success message to console
   */
  function console_success(string $message, array $context = []): void
  {
    Console::success($message, $context);
  }
}

if (!function_exists('console_info')) {
  /**
   * Log info message to console
   */
  function console_info(string $message, array $context = []): void
  {
    Console::info($message, $context);
  }
}

if (!function_exists('console_debug')) {
  /**
   * Log debug message to console
   */
  function console_debug(string $message, array $context = []): void
  {
    Console::debug($message, $context);
  }
}

if (!function_exists('console_dump')) {
  /**
   * Dump variable to console
   */
  function console_dump(mixed $var, string $label = ''): void
  {
    Console::dump($var, $label);
  }
}

if (!function_exists('console_time')) {
  /**
   * Log execution time to console
   */
  function console_time(string $label = 'Execution'): void
  {
    Console::time($label);
  }
}

if (!function_exists('console_memory')) {
  /**
   * Log memory usage to console
   */
  function console_memory(string $label = 'Memory'): void
  {
    Console::memory($label);
  }
}

if (!function_exists('console_query')) {
  /**
   * Log SQL query to console
   */
  function console_query(string $sql, array $bindings = []): void
  {
    Console::query($sql, $bindings);
  }
}

if (!function_exists('console_request')) {
  /**
   * Log HTTP request to console
   */
  function console_request(string $method, string $url, array $data = []): void
  {
    Console::request($method, $url, $data);
  }
}

if (!function_exists('console_response')) {
  /**
   * Log HTTP response to console
   */
  function console_response(int $status, mixed $data = null): void
  {
    Console::response($status, $data);
  }
}

if (!function_exists('console_file')) {
  /**
   * Log file operation to console
   */
  function console_file(string $operation, string $path, bool $success = true): void
  {
    Console::file($operation, $path, $success);
  }
}

if (!function_exists('console_database')) {
  /**
   * Log database operation to console
   */
  function console_database(string $operation, string $table, int $affected = 0): void
  {
    Console::database($operation, $table, $affected);
  }
}

if (!function_exists('console_cache')) {
  /**
   * Log cache operation to console
   */
  function console_cache(string $operation, string $key, bool $success = true): void
  {
    Console::cache($operation, $key, $success);
  }
}

if (!function_exists('console_security')) {
  /**
   * Log security event to console
   */
  function console_security(string $event, string $details = ''): void
  {
    Console::security($event, $details);
  }
}

if (!function_exists('console_performance')) {
  /**
   * Log performance metrics to console
   */
  function console_performance(string $metric, float $value, string $unit = 'ms'): void
  {
    Console::performance($metric, $value, $unit);
  }
}

if (!function_exists('class_basename')) {
  /**
   * Get the class basename from a fully qualified class name
   */
  function class_basename(string|object $class): string
  {
    return \ApnaPHP\Support\Helpers::classBasename($class);
  }
}
