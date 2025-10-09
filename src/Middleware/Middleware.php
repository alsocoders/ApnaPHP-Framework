<?php

namespace ApnaPHP\Middleware;

use ApnaPHP\Routing\Request;
use ApnaPHP\Routing\Response;

/**
 * ApnaPHP Base Middleware
 * 
 * Base class for creating middleware (Next.js 15 style)
 * Supports multiple handler methods like handleCORS, handleSecurity, etc.
 */
abstract class Middleware
{
  /**
   * Main middleware handler
   * This method is called by default
   */
  public function handle(Request $request): ?Response
  {
    return null; // Continue to next middleware or page
  }

  /**
   * CORS middleware handler
   */
  public function handleCORS(Request $request): ?Response
  {
    return null;
  }

  /**
   * Security middleware handler
   */
  public function handleSecurity(Request $request): ?Response
  {
    return null;
  }

  /**
   * Authentication middleware handler
   */
  public function handleAuth(Request $request): ?Response
  {
    return null;
  }

  /**
   * Custom middleware handler
   */
  public function handleCustom(Request $request): ?Response
  {
    return null;
  }

  /**
   * Redirect to a URL
   */
  protected function redirect(string $url, int $status = 302): Response
  {
    return Response::redirect($url, $status);
  }

  /**
   * Return a JSON response
   */
  protected function json(array $data, int $status = 200): Response
  {
    return Response::json($data, $status);
  }

  /**
   * Return an HTML response
   */
  protected function html(string $content, int $status = 200): Response
  {
    return Response::html($content, $status);
  }

  /**
   * Continue to next middleware or page
   */
  protected function next(): ?Response
  {
    return null;
  }
}
