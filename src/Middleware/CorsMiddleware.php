<?php

namespace ApnaPHP\Middleware;

use ApnaPHP\Routing\Request;
use ApnaPHP\Routing\Response;

/**
 * CORS Middleware
 * 
 * Handles Cross-Origin Resource Sharing headers
 */
class CorsMiddleware
{
  public function __invoke(Request $request, callable $next): ?Response
  {
    // Handle preflight requests
    if ($request->method() === 'OPTIONS') {
      return Response::html('')
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With')
        ->header('Access-Control-Max-Age', '86400')
        ->status(200);
    }

    // Continue to next middleware
    $response = $next($request);

    if ($response instanceof Response) {
      $response->header('Access-Control-Allow-Origin', '*');
      $response->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
      $response->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    return $response;
  }
}