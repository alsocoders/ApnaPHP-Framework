<?php

namespace ApnaPHP\Routing;

/**
 * ApnaPHP Response
 * 
 * HTTP response handling with various content types
 * Supports JSON, HTML, redirects, and custom headers
 */
class Response
{
  private mixed $content;
  private int $status;
  private array $headers = [];
  private string $version = '1.1';

  public function __construct(mixed $content = '', int $status = 200, array $headers = [])
  {
    $this->content = $content;
    $this->status = $status;
    $this->headers = $headers;
  }

  /**
   * Create JSON response
   */
  public static function json(mixed $data, int $status = 200, array $headers = []): self
  {
    $headers['Content-Type'] = 'application/json; charset=UTF-8';
    return new self(json_encode($data, JSON_UNESCAPED_UNICODE), $status, $headers);
  }

  /**
   * Create HTML response
   */
  public static function html(string $html, int $status = 200, array $headers = []): self
  {
    $headers['Content-Type'] = 'text/html; charset=UTF-8';
    return new self($html, $status, $headers);
  }

  /**
   * Create plain text response
   */
  public static function text(string $text, int $status = 200, array $headers = []): self
  {
    $headers['Content-Type'] = 'text/plain; charset=UTF-8';
    return new self($text, $status, $headers);
  }

  /**
   * Create redirect response
   */
  public static function redirect(string $url, int $status = 302, array $headers = []): self
  {
    $headers['Location'] = $url;
    return new self('', $status, $headers);
  }

  /**
   * Redirect back to previous page
   */
  public function back(int $status = 302): self
  {
    $referer = $_SERVER['HTTP_REFERER'] ?? '/';
    $this->headers['Location'] = $referer;
    $this->status = $status;
    $this->content = '';
    return $this;
  }

  /**
   * Redirect to home page
   */
  public function home(int $status = 302): self
  {
    $this->headers['Location'] = '/';
    $this->status = $status;
    $this->content = '';
    return $this;
  }

  /**
   * Redirect to login page
   */
  public function login(int $status = 302): self
  {
    $this->headers['Location'] = '/login';
    $this->status = $status;
    $this->content = '';
    return $this;
  }

  /**
   * Redirect to dashboard
   */
  public function dashboard(int $status = 302): self
  {
    $this->headers['Location'] = '/dashboard';
    $this->status = $status;
    $this->content = '';
    return $this;
  }

  /**
   * Redirect to admin panel
   */
  public function admin(int $status = 302): self
  {
    $this->headers['Location'] = '/admin';
    $this->status = $status;
    $this->content = '';
    return $this;
  }

  /**
   * Redirect with flash message
   */
  public function with(string $key, mixed $value): self
  {
    flash($key, $value);
    return $this;
  }

  /**
   * Redirect with error message
   */
  public function withError(string $message): self
  {
    flash('error', $message);
    return $this;
  }

  /**
   * Redirect with success message
   */
  public function withSuccess(string $message): self
  {
    flash('success', $message);
    return $this;
  }

  /**
   * Create file download response
   */
  public static function download(string $filePath, string $filename = null, array $headers = []): self
  {
    if (!file_exists($filePath)) {
      throw new \InvalidArgumentException("File not found: {$filePath}");
    }

    $filename = $filename ?: basename($filePath);
    $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';

    $headers['Content-Type'] = $mimeType;
    $headers['Content-Disposition'] = "attachment; filename=\"{$filename}\"";
    $headers['Content-Length'] = filesize($filePath);

    return new self(file_get_contents($filePath), 200, $headers);
  }

  /**
   * Create file serving response (inline display)
   */
  public static function file(string $filePath, string $filename = null, array $headers = []): self
  {
    if (!file_exists($filePath)) {
      throw new \InvalidArgumentException("File not found: {$filePath}");
    }

    $filename = $filename ?: basename($filePath);
    $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';

    $headers['Content-Type'] = $mimeType;
    $headers['Content-Disposition'] = "inline; filename=\"{$filename}\"";
    $headers['Content-Length'] = filesize($filePath);

    return new self(file_get_contents($filePath), 200, $headers);
  }

  /**
   * Create stream response
   */
  public static function stream(callable $callback, int $status = 200, array $headers = []): self
  {
    $headers['Content-Type'] = 'application/octet-stream';
    return new self($callback, $status, $headers);
  }

  /**
   * Create no content response
   */
  public static function noContent(int $status = 204, array $headers = []): self
  {
    return new self('', $status, $headers);
  }

  /**
   * Create error response
   */
  public static function error(string $message, int $status = 500, array $headers = []): self
  {
    $headers['Content-Type'] = 'application/json; charset=UTF-8';
    return new self(json_encode(['error' => $message]), $status, $headers);
  }

  /**
   * Create success response
   */
  public static function success(mixed $data = null, string $message = 'Success', int $status = 200, array $headers = []): self
  {
    $headers['Content-Type'] = 'application/json; charset=UTF-8';
    $response = [
      'success' => true,
      'message' => $message
    ];

    if ($data !== null) {
      $response['data'] = $data;
    }

    return new self(json_encode($response), $status, $headers);
  }

  /**
   * Set response content
   */
  public function content(mixed $content): self
  {
    $this->content = $content;
    return $this;
  }

  /**
   * Set response status code
   */
  public function status(int $status): self
  {
    $this->status = $status;
    return $this;
  }

  /**
   * Set response header
   */
  public function header(string $name, string $value): self
  {
    $this->headers[$name] = $value;
    return $this;
  }

  /**
   * Set multiple headers
   */
  public function headers(array $headers): self
  {
    $this->headers = array_merge($this->headers, $headers);
    return $this;
  }

  /**
   * Set cookie
   */
  public function cookie(string $name, string $value, int $expire = 0, string $path = '/', string $domain = '', bool $secure = false, bool $httpOnly = true): self
  {
    $cookieString = $name . '=' . $value . "; expires=" . gmdate('D, d M Y H:i:s T', $expire) . "; path={$path}; domain={$domain}" . ($secure ? '; secure' : '') . ($httpOnly ? '; httponly' : '');

    // Append to existing Set-Cookie header or create new one
    if (isset($this->headers['Set-Cookie'])) {
      $this->headers['Set-Cookie'] = (array) $this->headers['Set-Cookie'];
      $this->headers['Set-Cookie'][] = $cookieString;
    } else {
      $this->headers['Set-Cookie'] = [$cookieString];
    }

    return $this;
  }

  /**
   * Set cache headers
   */
  public function cache(int $seconds): self
  {
    $this->headers['Cache-Control'] = "public, max-age={$seconds}";
    $this->headers['Expires'] = gmdate('D, d M Y H:i:s T', time() + $seconds);
    return $this;
  }

  /**
   * Set no cache headers
   */
  public function noCache(): self
  {
    $this->headers['Cache-Control'] = 'no-cache, no-store, must-revalidate';
    $this->headers['Pragma'] = 'no-cache';
    $this->headers['Expires'] = '0';
    return $this;
  }

  /**
   * Set CORS headers
   */
  public function cors(string $origin = '*', array $methods = ['GET', 'POST', 'PUT', 'DELETE'], array $headers = ['Content-Type', 'Authorization']): self
  {
    $this->headers['Access-Control-Allow-Origin'] = $origin;
    $this->headers['Access-Control-Allow-Methods'] = implode(', ', $methods);
    $this->headers['Access-Control-Allow-Headers'] = implode(', ', $headers);
    $this->headers['Access-Control-Allow-Credentials'] = 'true';
    return $this;
  }

  /**
   * Set JSONP callback
   */
  public function jsonp(string $callback): self
  {
    $this->headers['Content-Type'] = 'application/javascript; charset=UTF-8';
    $this->content = $callback . '(' . $this->content . ');';
    return $this;
  }

  /**
   * Get response content
   */
  public function getContent(): mixed
  {
    return $this->content;
  }

  /**
   * Get response status
   */
  public function getStatus(): int
  {
    return $this->status;
  }

  /**
   * Get response headers
   */
  public function getHeaders(): array
  {
    return $this->headers;
  }

  /**
   * Check if response is successful
   */
  public function isSuccessful(): bool
  {
    return $this->status >= 200 && $this->status < 300;
  }

  /**
   * Check if response is redirection
   */
  public function isRedirection(): bool
  {
    return $this->status >= 300 && $this->status < 400;
  }

  /**
   * Check if response is client error
   */
  public function isClientError(): bool
  {
    return $this->status >= 400 && $this->status < 500;
  }

  /**
   * Check if response is server error
   */
  public function isServerError(): bool
  {
    return $this->status >= 500 && $this->status < 600;
  }

  /**
   * Send the response
   */
  public function send(): void
  {
    // Set status code
    http_response_code($this->status);

    // Set headers
    foreach ($this->headers as $name => $value) {
      if (is_array($value)) {
        foreach ($value as $v) {
          header("{$name}: {$v}", false);
        }
      } else {
        header("{$name}: {$value}");
      }
    }

    // Send content
    if (is_callable($this->content)) {
      // Stream response
      call_user_func($this->content);
    } else {
      echo $this->content;
    }
  }

  /**
   * Convert response to array
   */
  public function toArray(): array
  {
    return [
      'content' => $this->content,
      'status' => $this->status,
      'headers' => $this->headers,
      'version' => $this->version
    ];
  }

  /**
   * Convert response to JSON
   */
  public function toJson(): string
  {
    return json_encode($this->toArray());
  }

  /**
   * Magic method for method chaining
   */
  public function __call(string $method, array $args): self
  {
    // Allow setting headers via method calls
    if (count($args) === 1) {
      $this->header($method, $args[0]);
    }
    return $this;
  }
}
