<?php

namespace ApnaPHP\Routing;

use ApnaPHP\Support\Helpers;

/**
 * ApnaPHP Request
 * 
 * Comprehensive HTTP request handling with validation
 * Supports route parameters, query strings, POST data, files, and more
 */
class Request
{
  private array $params = [];
  private array $jsonData = [];
  private array $query = [];
  private array $post = [];
  private array $files = [];
  private array $headers = [];
  private array $cookies = [];
  private string $method;
  private string $uri;
  private string $path;
  private string $ip;
  private string $userAgent;
  private array $server;

  public function __construct()
  {
    $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $this->uri = $_SERVER['REQUEST_URI'] ?? '/';
    $this->path = parse_url($this->uri, PHP_URL_PATH) ?? '/';
    $this->query = $_GET ?? [];
    $this->post = $_POST ?? [];
    $this->files = $_FILES ?? [];
    $this->cookies = $_COOKIE ?? [];
    $this->headers = $this->getAllHeaders();
    $this->ip = $this->getClientIp();
    $this->userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $this->server = $_SERVER;

    // Handle JSON data
    $this->handleJsonData();
  }

  /**
   * Handle JSON data from request body
   */
  private function handleJsonData(): void
  {
    // Check if content type is JSON
    $contentType = $this->headers['Content-Type'] ?? $this->headers['content-type'] ?? $_SERVER['CONTENT_TYPE'] ?? '';

    if (str_contains($contentType, 'application/json')) {
      $rawInput = file_get_contents('php://input');

      if (!empty($rawInput)) {
        $jsonData = json_decode($rawInput, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($jsonData)) {
          // Store JSON data separately and merge with POST data
          $this->jsonData = $jsonData;
          $this->post = array_merge($this->post, $jsonData);
        }
      }
    }
  }

  /**
   * Create request from global variables
   */
  public static function createFromGlobals(): self
  {
    return new self();
  }

  /**
   * Set route parameters
   */
  public function setParams(array $params): void
  {
    $this->params = $params;
  }

  /**
   * Set request path
   */
  public function setPath(string $path): void
  {
    $this->path = $path;
  }

  /**
   * Set request method
   */
  public function setMethod(string $method): void
  {
    $this->method = strtoupper($method);
  }

  /**
   * Get route parameter
   */
  public function param(string $key, mixed $default = null): mixed
  {
    return $this->params[$key] ?? $default;
  }

  /**
   * Get all route parameters
   */
  public function params(): array
  {
    return $this->params;
  }

  /**
   * Check if route parameter exists
   */
  public function hasParam(string $key): bool
  {
    return isset($this->params[$key]);
  }

  /**
   * Get query parameter
   */
  public function query(string $key = null, mixed $default = null): mixed
  {
    if ($key === null) {
      return $this->query;
    }
    return $this->query[$key] ?? $default;
  }

  /**
   * Get all query parameters
   */
  public function queries(): array
  {
    return $this->query;
  }

  /**
   * Check if query parameter exists
   */
  public function hasQuery(string $key): bool
  {
    return isset($this->query[$key]);
  }

  /**
   * Get POST data
   */
  public function post(string $key = null, mixed $default = null): mixed
  {
    if ($key === null) {
      return $this->post;
    }
    return $this->post[$key] ?? $default;
  }

  /**
   * Check if POST data exists
   */
  public function hasPost(string $key): bool
  {
    return isset($this->post[$key]);
  }

  /**
   * Get input from any source (params > post > query)
   */
  public function input(string $key, mixed $default = null): mixed
  {
    // Check route params first
    if (isset($this->params[$key])) {
      return $this->params[$key];
    }

    // Then POST data
    if (isset($this->post[$key])) {
      return $this->post[$key];
    }

    // Finally query params
    return $this->query[$key] ?? $default;
  }

  /**
   * Check if input exists in any source
   */
  public function has(string $key): bool
  {
    return isset($this->params[$key]) ||
      isset($this->post[$key]) ||
      isset($this->query[$key]);
  }

  /**
   * Get all input data
   */
  /**
   * Get JSON data from request body
   */
  public function json(): array
  {
    return $this->jsonData;
  }

  /**
   * Get all request data (query, post, params, json)
   */
  public function all(): array
  {
    return array_merge($this->query, $this->post, $this->params, $this->jsonData);
  }

  /**
   * Get only specified keys
   */
  public function only(array $keys): array
  {
    $result = [];
    foreach ($keys as $key) {
      if ($this->has($key)) {
        $result[$key] = $this->input($key);
      }
    }
    return $result;
  }

  /**
   * Get all except specified keys
   */
  public function except(array $keys): array
  {
    $all = $this->all();
    return array_diff_key($all, array_flip($keys));
  }

  /**
   * Get request method
   */
  public function method(): string
  {
    return $this->method;
  }

  /**
   * Check if method matches
   */
  public function isMethod(string $method): bool
  {
    return strtoupper($this->method) === strtoupper($method);
  }

  /**
   * Check if request is GET
   */
  public function isGet(): bool
  {
    return $this->isMethod('GET');
  }

  /**
   * Check if request is POST
   */
  public function isPost(): bool
  {
    return $this->isMethod('POST');
  }

  /**
   * Check if request is PUT
   */
  public function isPut(): bool
  {
    return $this->isMethod('PUT');
  }

  /**
   * Check if request is DELETE
   */
  public function isDelete(): bool
  {
    return $this->isMethod('DELETE');
  }

  /**
   * Check if request is PATCH
   */
  public function isPatch(): bool
  {
    return $this->isMethod('PATCH');
  }

  /**
   * Get full URI
   */
  public function uri(): string
  {
    return $this->uri;
  }

  /**
   * Get path (without query string)
   */
  public function path(): string
  {
    return $this->path;
  }

  /**
   * Get URL segments
   */
  public function segments(): array
  {
    return array_filter(explode('/', trim($this->path, '/')));
  }

  /**
   * Get specific URL segment
   */
  public function segment(int $index, mixed $default = null): mixed
  {
    $segments = $this->segments();
    return $segments[$index - 1] ?? $default;
  }

  /**
   * Get uploaded files
   */
  public function file(string $key = null): mixed
  {
    if ($key === null) {
      return $this->files;
    }
    return $this->files[$key] ?? null;
  }

  /**
   * Get all uploaded files
   */
  public function files(): array
  {
    return $this->files;
  }

  /**
   * Check if file was uploaded
   */
  public function hasFile(string $key): bool
  {
    return isset($this->files[$key]) &&
      $this->files[$key]['error'] === UPLOAD_ERR_OK;
  }

  /**
   * Get request headers
   */
  public function header(string $key = null, mixed $default = null): mixed
  {
    if ($key === null) {
      return $this->headers;
    }

    $key = strtolower(str_replace('_', '-', $key));
    return $this->headers[$key] ?? $default;
  }

  /**
   * Check if header exists
   */
  public function hasHeader(string $key): bool
  {
    $key = strtolower(str_replace('_', '-', $key));
    return isset($this->headers[$key]);
  }

  /**
   * Get bearer token from Authorization header
   */
  public function bearerToken(): ?string
  {
    $authorization = $this->header('authorization');
    if ($authorization && preg_match('/Bearer\s+(.*)$/i', $authorization, $matches)) {
      return $matches[1];
    }
    return null;
  }

  /**
   * Get cookie value
   */
  public function cookie(string $key, mixed $default = null): mixed
  {
    return $this->cookies[$key] ?? $default;
  }

  /**
   * Check if cookie exists
   */
  public function hasCookie(string $key): bool
  {
    return isset($this->cookies[$key]);
  }

  /**
   * Check if request expects JSON
   */
  public function expectsJson(): bool
  {
    $accept = $this->header('accept', '');
    return str_contains($accept, 'application/json') ||
      str_contains($accept, 'text/json');
  }

  /**
   * Check if request is AJAX
   */
  public function ajax(): bool
  {
    return $this->header('x-requested-with') === 'XMLHttpRequest';
  }



  /**
   * Get client IP address
   */
  public function ip(): string
  {
    return $this->ip;
  }

  /**
   * Get user agent
   */
  public function userAgent(): string
  {
    return $this->userAgent;
  }

  /**
   * Get server variable
   */
  public function server(string $key = null, mixed $default = null): mixed
  {
    if ($key === null) {
      return $this->server;
    }
    return $this->server[$key] ?? $default;
  }

  /**
   * Validate input data using the Validation class
   */
  public function validate(array $rules): array
  {
    $validator = new \ApnaPHP\Support\Validation($this->all());
    $validator->rules($rules);

    if ($validator->fails()) {
      throw new \InvalidArgumentException('Validation failed: ' . json_encode($validator->errors()));
    }

    return $validator->validated();
  }


  /**
   * Get all headers (cross-platform)
   */
  private function getAllHeaders(): array
  {
    $headers = [];

    if (function_exists('getallheaders')) {
      $headers = getallheaders();
    } else {
      // Fallback for nginx
      foreach ($_SERVER as $key => $value) {
        if (str_starts_with($key, 'HTTP_')) {
          $header = str_replace('_', '-', strtolower(substr($key, 5)));
          $headers[$header] = $value;
        }
      }
    }

    return array_change_key_case($headers, CASE_LOWER);
  }

  /**
   * Get client IP address
   */
  private function getClientIp(): string
  {
    $ipKeys = [
      'HTTP_X_FORWARDED_FOR',
      'HTTP_X_REAL_IP',
      'HTTP_CLIENT_IP',
      'REMOTE_ADDR'
    ];

    foreach ($ipKeys as $key) {
      if (!empty($_SERVER[$key])) {
        $ip = $_SERVER[$key];
        // Handle comma-separated IPs (load balancers)
        if (str_contains($ip, ',')) {
          $ip = trim(explode(',', $ip)[0]);
        }
        return $ip;
      }
    }

    return '127.0.0.1';
  }

  /**
   * Magic method to access input data as properties
   */
  public function __get(string $key): mixed
  {
    return $this->input($key);
  }

  /**
   * Magic method to check if input exists
   */
  public function __isset(string $key): bool
  {
    return $this->has($key);
  }

  /**
   * Convert request to array
   */
  public function toArray(): array
  {
    return [
      'method' => $this->method,
      'uri' => $this->uri,
      'path' => $this->path,
      'params' => $this->params,
      'query' => $this->query,
      'post' => $this->post,
      'files' => $this->files,
      'headers' => $this->headers,
      'cookies' => $this->cookies,
      'ip' => $this->ip,
      'user_agent' => $this->userAgent,
      'all' => $this->all()
    ];
  }
}
