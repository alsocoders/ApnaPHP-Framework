<?php

namespace ApnaPHP\Support;

use ApnaPHP\Routing\Response;

/**
 * Authentication System
 * 
 * Handles user authentication, registration, password management, and sessions
 */
class Auth
{
  private static ?Auth $instance = null;
  private ?array $user = null;
  private bool $loggedIn = false;
  private string $sessionKey = 'apnaphp_auth_user';
  private string $rememberKey = 'apnaphp_remember_token';
  private int $rememberExpiry = 30; // days

  private function __construct()
  {
    $this->startSession();
    $this->loadUserFromSession();
  }

  /**
   * Get singleton instance
   */
  public static function getInstance(): Auth
  {
    if (self::$instance === null) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  /**
   * Start session if not already started
   */
  private function startSession(): void
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
  }

  /**
   * Load user from session
   */
  private function loadUserFromSession(): void
  {
    if (isset($_SESSION[$this->sessionKey])) {
      $this->user = $_SESSION[$this->sessionKey];
      $this->loggedIn = true;
    } elseif (isset($_COOKIE[$this->rememberKey])) {
      $this->loadUserFromRememberToken($_COOKIE[$this->rememberKey]);
    }
  }

  /**
   * Load user from remember token
   */
  private function loadUserFromRememberToken(string $token): void
  {
    // In a real application, you would validate the token against the database
    // For now, we'll just check if it exists and is valid format
    if ($this->validateRememberToken($token)) {
      // This would typically fetch user from database using the token
      // For demo purposes, we'll create a basic user
      $this->user = [
        'id' => 1,
        'email' => 'user@example.com',
        'name' => 'Demo User',
        'remember_token' => $token
      ];
      $this->loggedIn = true;
      $this->setSession();
    }
  }

  /**
   * Validate remember token format
   */
  private function validateRememberToken(string $token): bool
  {
    // Basic token validation - in real app, check against database
    return strlen($token) === 64 && ctype_alnum($token);
  }

  /**
   * Set user session
   */
  private function setSession(): void
  {
    $_SESSION[$this->sessionKey] = $this->user;
  }

  /**
   * Clear user session
   */
  private function clearSession(): void
  {
    unset($_SESSION[$this->sessionKey]);
    $this->user = null;
    $this->loggedIn = false;
  }

  /**
   * Hash password
   */
  public function hashPassword(string $password): string
  {
    return password_hash($password, PASSWORD_DEFAULT);
  }

  /**
   * Verify password
   */
  public function verifyPassword(string $password, string $hash): bool
  {
    return password_verify($password, $hash);
  }

  /**
   * Generate remember token
   */
  private function generateRememberToken(): string
  {
    return bin2hex(random_bytes(32));
  }

  /**
   * Set remember cookie
   */
  private function setRememberCookie(string $token): void
  {
    $expiry = time() + ($this->rememberExpiry * 24 * 60 * 60);
    setcookie($this->rememberKey, $token, $expiry, '/', '', false, true);
  }

  /**
   * Clear remember cookie
   */
  private function clearRememberCookie(): void
  {
    setcookie($this->rememberKey, '', time() - 3600, '/', '', false, true);
  }

  /**
   * Attempt login
   */
  public function attempt(array $credentials, bool $remember = false): bool
  {
    $email = $credentials['email'] ?? '';
    $password = $credentials['password'] ?? '';

    // In a real application, you would fetch user from database
    $user = $this->findUserByEmail($email);

    if ($user && $this->verifyPassword($password, $user['password'])) {
      $this->user = $user;
      $this->loggedIn = true;
      $this->setSession();

      if ($remember) {
        $token = $this->generateRememberToken();
        $this->setRememberCookie($token);
        // In real app, save token to database
        $this->user['remember_token'] = $token;
      }

      return true;
    }

    return false;
  }

  /**
   * Find user by email (demo implementation)
   */
  private function findUserByEmail(string $email): ?array
  {
    // Demo users - in real app, fetch from database
    $users = [
      'admin@example.com' => [
        'id' => 1,
        'email' => 'admin@example.com',
        'name' => 'Admin User',
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
        'role' => 'admin'
      ],
      'user@example.com' => [
        'id' => 2,
        'email' => 'user@example.com',
        'name' => 'Regular User',
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
        'role' => 'user'
      ]
    ];

    return $users[$email] ?? null;
  }

  /**
   * Register new user
   */
  public function register(array $data): array
  {
    $user = [
      'id' => $this->generateUserId(),
      'email' => $data['email'],
      'name' => $data['name'],
      'password' => $this->hashPassword($data['password']),
      'role' => $data['role'] ?? 'user',
      'created_at' => date('Y-m-d H:i:s'),
      'email_verified_at' => null
    ];

    // In real app, save to database
    $this->saveUser($user);

    return $user;
  }

  /**
   * Generate user ID (demo implementation)
   */
  private function generateUserId(): int
  {
    return rand(1000, 9999);
  }

  /**
   * Save user (demo implementation)
   */
  private function saveUser(array $user): void
  {
    // In real app, save to database
    // For demo, we'll just store in session temporarily
    $_SESSION['demo_users'][$user['email']] = $user;
  }

  /**
   * Logout user
   */
  public function logout(): void
  {
    $this->clearSession();
    $this->clearRememberCookie();
  }

  /**
   * Check if user is logged in
   */
  public function check(): bool
  {
    return $this->loggedIn;
  }

  /**
   * Get current user
   */
  public function user(): ?array
  {
    return $this->user;
  }

  /**
   * Get user ID
   */
  public function id(): ?int
  {
    return $this->user['id'] ?? null;
  }

  /**
   * Get user email
   */
  public function email(): ?string
  {
    return $this->user['email'] ?? null;
  }

  /**
   * Get user name
   */
  public function name(): ?string
  {
    return $this->user['name'] ?? null;
  }

  /**
   * Get user role
   */
  public function role(): ?string
  {
    return $this->user['role'] ?? null;
  }

  /**
   * Check if user has specific role
   */
  public function hasRole(string $role): bool
  {
    return $this->role() === $role;
  }

  /**
   * Check if user is admin
   */
  public function isAdmin(): bool
  {
    return $this->hasRole('admin');
  }

  /**
   * Check if user is guest (not logged in)
   */
  public function guest(): bool
  {
    return !$this->check();
  }

  /**
   * Require authentication
   */
  public function requireAuth(): void
  {
    if (!$this->check()) {
      $this->redirectToLogin();
    }
  }

  /**
   * Require specific role
   */
  public function requireRole(string $role): void
  {
    $this->requireAuth();

    if (!$this->hasRole($role)) {
      $this->redirectToUnauthorized();
    }
  }

  /**
   * Require admin role
   */
  public function requireAdmin(): void
  {
    $this->requireRole('admin');
  }

  /**
   * Redirect to login page
   */
  private function redirectToLogin(): void
  {
    header('Location: /login');
    exit;
  }

  /**
   * Redirect to unauthorized page
   */
  private function redirectToUnauthorized(): void
  {
    header('Location: /unauthorized');
    exit;
  }

  /**
   * Update user data
   */
  public function updateUser(array $data): bool
  {
    if (!$this->check()) {
      return false;
    }

    $this->user = array_merge($this->user, $data);
    $this->setSession();

    // In real app, update database
    return true;
  }

  /**
   * Change password
   */
  public function changePassword(string $currentPassword, string $newPassword): bool
  {
    if (!$this->check()) {
      return false;
    }

    if (!$this->verifyPassword($currentPassword, $this->user['password'])) {
      return false;
    }

    $this->user['password'] = $this->hashPassword($newPassword);
    $this->setSession();

    // In real app, update database
    return true;
  }

  /**
   * Generate password reset token
   */
  public function generatePasswordResetToken(string $email): ?string
  {
    $user = $this->findUserByEmail($email);
    if (!$user) {
      return null;
    }

    $token = bin2hex(random_bytes(32));

    // In real app, save token to database with expiry
    $_SESSION['password_reset_tokens'][$token] = [
      'email' => $email,
      'expires_at' => time() + 3600 // 1 hour
    ];

    return $token;
  }

  /**
   * Reset password with token
   */
  public function resetPassword(string $token, string $newPassword): bool
  {
    if (!isset($_SESSION['password_reset_tokens'][$token])) {
      return false;
    }

    $tokenData = $_SESSION['password_reset_tokens'][$token];

    if ($tokenData['expires_at'] < time()) {
      unset($_SESSION['password_reset_tokens'][$token]);
      return false;
    }

    $user = $this->findUserByEmail($tokenData['email']);
    if (!$user) {
      return false;
    }

    // Update password
    $user['password'] = $this->hashPassword($newPassword);
    $this->saveUser($user);

    // Remove token
    unset($_SESSION['password_reset_tokens'][$token]);

    return true;
  }

  /**
   * Get all users (demo implementation)
   */
  public function getAllUsers(): array
  {
    // In real app, fetch from database
    return $_SESSION['demo_users'] ?? [];
  }

  /**
   * Find user by ID
   */
  public function findUserById(int $id): ?array
  {
    $users = $this->getAllUsers();
    foreach ($users as $user) {
      if ($user['id'] === $id) {
        return $user;
      }
    }
    return null;
  }

  /**
   * Delete user
   */
  public function deleteUser(int $id): bool
  {
    if (!$this->isAdmin()) {
      return false;
    }

    $user = $this->findUserById($id);
    if (!$user) {
      return false;
    }

    // In real app, delete from database
    unset($_SESSION['demo_users'][$user['email']]);

    return true;
  }

  /**
   * Get login attempts (demo implementation)
   */
  public function getLoginAttempts(string $email): int
  {
    return $_SESSION['login_attempts'][$email] ?? 0;
  }

  /**
   * Increment login attempts
   */
  public function incrementLoginAttempts(string $email): void
  {
    $_SESSION['login_attempts'][$email] = ($_SESSION['login_attempts'][$email] ?? 0) + 1;
  }

  /**
   * Clear login attempts
   */
  public function clearLoginAttempts(string $email): void
  {
    unset($_SESSION['login_attempts'][$email]);
  }

  /**
   * Check if account is locked
   */
  public function isAccountLocked(string $email): bool
  {
    $attempts = $this->getLoginAttempts($email);
    return $attempts >= 5; // Lock after 5 attempts
  }

  /**
   * Get session data
   */
  public function getSessionData(): array
  {
    return [
      'logged_in' => $this->loggedIn,
      'user_id' => $this->id(),
      'user_email' => $this->email(),
      'user_name' => $this->name(),
      'user_role' => $this->role(),
      'session_id' => session_id()
    ];
  }
}