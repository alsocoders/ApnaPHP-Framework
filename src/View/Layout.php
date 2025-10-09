<?php

namespace ApnaPHP\View;

/**
 * ApnaPHP Layout System
 * 
 * Hierarchical layout system with Blade and legacy support
 * Supports both @extends and {{$children}} placeholders
 */
class Layout
{
  private string $viewsPath;
  private array $layoutStack = [];
  private TemplateEngine $templateEngine;

  public function __construct(string $viewsPath)
  {
    $this->viewsPath = $viewsPath;
    $this->templateEngine = new TemplateEngine($viewsPath);
  }

  /**
   * Find and apply the appropriate layout for a page
   * Supports both Blade templates and legacy {{content}} system
   */
  public function renderWithLayout(string $pageFile, string $requestPath, array $templateData = []): string
  {
    // Extract path parts for template variables
    $pathParts = explode('/', trim($requestPath, '/'));
    $pageTitle = $this->generatePageTitle($requestPath);

    // Merge provided template data with layout data
    $mergedData = array_merge($templateData, [
      'currentPath' => $requestPath,
      'pageTitle' => $pageTitle,
      'pathParts' => $pathParts
    ]);

    // Check if the page uses Blade @extends directive first
    $pageContent = file_get_contents($pageFile);
    if ($this->pageUsesBladeExtends($pageContent)) {
      // Page uses Blade @extends, let TemplateEngine handle everything
      return $this->templateEngine->render($this->getRelativeTemplatePath($pageFile), $mergedData);
    }

    // Page doesn't use @extends, apply legacy layout system
    // First get the page content using template engine for variable processing
    $processedPageContent = $this->templateEngine->render($this->getRelativeTemplatePath($pageFile), $mergedData);

    // Find the appropriate layout using hierarchical discovery
    $layoutFile = $this->findLayout($pageFile, $requestPath);

    if (!$layoutFile) {
      // No layout found, return processed page content as-is
      return $processedPageContent;
    }

    // Apply legacy layout system
    return $this->applyLegacyLayout($layoutFile, $processedPageContent, $requestPath, $mergedData);
  }

  /**
   * Handle layout file execution
   * Layout files should be executed to get their content
   */
  public function handleLayoutFile(string $layoutFile, array $templateData = []): string
  {
    if (!file_exists($layoutFile)) {
      return '';
    }

    // Extract variables from template data
    extract($templateData);

    // Start output buffering
    ob_start();

    try {
      // Include the layout file
      include $layoutFile;
    } catch (\Throwable $e) {
      // If there's an error, return empty string
      ob_end_clean();
      return '';
    }

    // Get the output
    $content = ob_get_clean();

    return $content ?: '';
  }

  /**
   * Check if page content uses Blade @extends directive
   */
  private function pageUsesBladeExtends(string $content): bool
  {
    return str_contains($content, '@extends');
  }

  /**
   * Find the appropriate layout file for a page
   * Implements hierarchical layout discovery with fallback
   */
  private function findLayout(string $pageFile, string $requestPath): ?string
  {
    // Get the directory of the page file relative to views path
    $pageDir = dirname($pageFile);

    // Convert absolute path to relative path from views directory
    $relativePath = str_replace($this->viewsPath, '', $pageDir);
    $relativePath = trim($relativePath, '/\\');

    // Normalize path separators to forward slashes for consistent handling
    $normalizedPath = str_replace('\\', '/', $relativePath);
    $pathParts = $normalizedPath ? explode('/', $normalizedPath) : [];

    // Try each level from most specific to least specific
    while (true) {
      // Build the current directory path
      $currentDir = $this->viewsPath;
      if (!empty($pathParts)) {
        $currentDir .= '/' . implode('/', $pathParts);
      }

      // Check for layout.apna.php in this directory
      $layoutFile = $currentDir . '/layout.apna.php';
      if (file_exists($layoutFile)) {
        return $layoutFile;
      }

      // If we're at the root level, break
      if (empty($pathParts)) {
        break;
      }

      // Go up one level by removing the last path part
      array_pop($pathParts);
    }

    return null;
  }

  /**
   * Apply legacy layout system ({{$children}} placeholders)
   */
  private function applyLegacyLayout(string $layoutFile, string $content, string $requestPath, array $data): string
  {
    // Make variables available to layout
    $pageContent = $content;
    $currentPath = $requestPath;

    // Extract path parts for layout use
    $pathParts = explode('/', trim($requestPath, '/'));
    $pageTitle = $this->generatePageTitle($requestPath);

    // Start output buffering for layout
    ob_start();

    // Extract variables for layout
    extract($data);

    include $layoutFile;
    $layoutContent = ob_get_clean();

    // Replace placeholders with actual content
    $layoutContent = str_replace('{{$children}}', $pageContent, $layoutContent);
    $layoutContent = str_replace('{{$title}}', $pageTitle, $layoutContent);
    $layoutContent = str_replace('{{$currentPath}}', $currentPath, $layoutContent);

    return $layoutContent;
  }

  /**
   * Generate page title based on path
   */
  private function generatePageTitle(string $path): string
  {
    if ($path === '/') {
      return 'Home';
    }

    // Remove leading slash and convert to title case
    $title = ltrim($path, '/');

    // Replace slashes and dashes with spaces
    $title = str_replace(['/', '-', '_'], ' ', $title);

    // Convert to title case
    $title = ucwords($title);

    // Handle dynamic segments
    $title = preg_replace('/\b\d+\b/', '#$0', $title); // Numbers become #123

    return $title;
  }

  /**
   * Get layout metadata and hierarchy information
   */
  public function getLayoutInfo(string $pageFile, string $requestPath): array
  {
    $layoutFile = $this->findLayout($pageFile, $requestPath);
    $pageContent = file_get_contents($pageFile);
    $usesBlade = $this->pageUsesBladeExtends($pageContent);

    return [
      'layout_file' => $layoutFile,
      'has_layout' => $layoutFile !== null,
      'layout_relative' => $layoutFile ? str_replace($this->viewsPath . DIRECTORY_SEPARATOR, '', $layoutFile) : null,
      'uses_blade_extends' => $usesBlade,
      'layout_system' => $usesBlade ? 'blade' : 'legacy',
      'hierarchy_levels' => $this->getLayoutHierarchy($pageFile, $requestPath)
    ];
  }

  /**
   * Get the complete layout hierarchy for debugging
   */
  private function getLayoutHierarchy(string $pageFile, string $requestPath): array
  {
    $pageDir = dirname($pageFile);
    $relativePath = str_replace($this->viewsPath, '', $pageDir);
    $relativePath = trim($relativePath, '/\\');
    $normalizedPath = str_replace('\\', '/', $relativePath);
    $pathParts = $normalizedPath ? explode('/', $normalizedPath) : [];

    $hierarchy = [];
    $currentParts = [];

    // Check each level
    foreach ($pathParts as $part) {
      $currentParts[] = $part;
      $currentDir = $this->viewsPath . '/' . implode('/', $currentParts);
      $layoutFile = $currentDir . '/layout.apna.php';

      $hierarchy[] = [
        'level' => implode('/', $currentParts),
        'directory' => $currentDir,
        'has_layout' => file_exists($layoutFile),
        'layout_file' => file_exists($layoutFile) ? $layoutFile : null
      ];
    }

    // Add root level
    $hierarchy[] = [
      'level' => 'root',
      'directory' => $this->viewsPath,
      'has_layout' => file_exists($this->viewsPath . '/layout.apna.php'),
      'layout_file' => file_exists($this->viewsPath . '/layout.apna.php') ? $this->viewsPath . '/layout.apna.php' : null
    ];

    return $hierarchy;
  }

  /**
   * Convert absolute file path to relative template path
   */
  private function getRelativeTemplatePath(string $absolutePath): string
  {
    // Normalize paths to use forward slashes
    $normalizedAbsolute = str_replace('\\', '/', $absolutePath);
    $normalizedViews = str_replace('\\', '/', $this->viewsPath);

    // Remove views path prefix
    $relativePath = str_replace($normalizedViews . '/', '', $normalizedAbsolute);

    // Remove .apna.php extension for template engine
    $relativePath = str_replace('.apna.php', '', $relativePath);

    // Convert Windows backslashes to forward slashes for consistency
    $relativePath = str_replace('\\', '/', $relativePath);

    return $relativePath;
  }

  /**
   * Get template engine instance
   */
  public function getTemplateEngine(): TemplateEngine
  {
    return $this->templateEngine;
  }

  /**
   * Set template engine
   */
  public function setTemplateEngine(TemplateEngine $templateEngine): void
  {
    $this->templateEngine = $templateEngine;
  }
}