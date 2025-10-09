<?php

namespace ApnaPHP\Middleware;

use ApnaPHP\Routing\Request;
use ApnaPHP\Routing\Response;

/**
 * Security Middleware
 * 
 * Adds security headers and basic security measures
 */
class SecurityMiddleware
{
  public function __invoke(Request $request, callable $next): ?Response
  {
    // Continue to next middleware
    $response = $next($request);

    if ($response instanceof Response) {
      // Add security headers
      $response->header('X-Frame-Options', 'DENY');
      $response->header('X-Content-Type-Options', 'nosniff');
      $response->header('X-XSS-Protection', '1; mode=block');
      $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');
      $response->header('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

      // Add HSTS header for HTTPS
      if ($request->server('HTTPS') === 'on') {
        $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
      }
    }

    return $response;
  }
}