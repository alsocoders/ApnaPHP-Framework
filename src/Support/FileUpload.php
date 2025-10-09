<?php

namespace ApnaPHP\Support;

/**
 * File Upload Helper Class
 * 
 * Provides convenient methods for handling file uploads
 */
class FileUpload
{
  private array $file;
  private string $uploadPath;

  public function __construct(array $file, string $uploadPath = 'uploads')
  {
    $this->file = $file;
    $this->uploadPath = rtrim($uploadPath, '/');
  }

  /**
   * Check if file upload was successful
   */
  public function isValid(): bool
  {
    return isset($this->file['error']) && $this->file['error'] === UPLOAD_ERR_OK;
  }

  /**
   * Check if file is an image
   */
  public function isImage(): bool
  {
    if (!$this->isValid()) {
      return false;
    }

    $imageTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
    return in_array($this->file['type'], $imageTypes);
  }

  /**
   * Get file size in bytes
   */
  public function getSize(): int
  {
    return $this->file['size'] ?? 0;
  }

  /**
   * Get file size in human readable format
   */
  public function getHumanSize(): string
  {
    $bytes = $this->getSize();
    $units = ['B', 'KB', 'MB', 'GB'];

    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
      $bytes /= 1024;
    }

    return round($bytes, 2) . ' ' . $units[$i];
  }

  /**
   * Get file extension
   */
  public function getExtension(): string
  {
    return strtolower(pathinfo($this->file['name'], PATHINFO_EXTENSION));
  }

  /**
   * Get file name without extension
   */
  public function getBasename(): string
  {
    return pathinfo($this->file['name'], PATHINFO_FILENAME);
  }

  /**
   * Get original file name
   */
  public function getOriginalName(): string
  {
    return $this->file['name'] ?? '';
  }

  /**
   * Get MIME type
   */
  public function getMimeType(): string
  {
    return $this->file['type'] ?? '';
  }

  /**
   * Get temporary file path
   */
  public function getTemporaryPath(): string
  {
    return $this->file['tmp_name'] ?? '';
  }

  /**
   * Validate file against rules
   */
  public function validate(array $rules = []): array
  {
    $errors = [];

    // Check if file is valid
    if (!$this->isValid()) {
      $errors[] = 'File upload failed';
      return $errors;
    }

    // Check file type
    if (isset($rules['types'])) {
      $allowedTypes = is_array($rules['types']) ? $rules['types'] : explode(',', $rules['types']);
      $fileType = $this->getMimeType();
      $fileExtension = $this->getExtension();

      $isValidType = false;
      foreach ($allowedTypes as $type) {
        if (strpos($fileType, trim($type)) === 0 || $fileExtension === trim($type)) {
          $isValidType = true;
          break;
        }
      }

      if (!$isValidType) {
        $errors[] = 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes);
      }
    }

    // Check file size
    if (isset($rules['max_size'])) {
      $maxSize = $this->parseSize($rules['max_size']);
      console_debug("File size validation", [
        'file_size' => $this->getSize(),
        'max_size_raw' => $rules['max_size'],
        'max_size_parsed' => $maxSize,
        'max_size_formatted' => $this->formatSize($maxSize)
      ]);
      if ($this->getSize() > $maxSize) {
        $errors[] = 'File too large. Maximum size: ' . $this->formatSize($maxSize);
      }
    }

    // Check minimum file size
    if (isset($rules['min_size'])) {
      $minSize = $this->parseSize($rules['min_size']);
      if ($this->getSize() < $minSize) {
        $errors[] = 'File too small. Minimum size: ' . $this->formatSize($minSize);
      }
    }

    // Check image dimensions (for images only)
    if ($this->isImage() && isset($rules['max_width'])) {
      $imageInfo = getimagesize($this->getTemporaryPath());
      if ($imageInfo && $imageInfo[0] > $rules['max_width']) {
        $errors[] = 'Image too wide. Maximum width: ' . $rules['max_width'] . 'px';
      }
    }

    if ($this->isImage() && isset($rules['max_height'])) {
      $imageInfo = getimagesize($this->getTemporaryPath());
      if ($imageInfo && $imageInfo[1] > $rules['max_height']) {
        $errors[] = 'Image too tall. Maximum height: ' . $rules['max_height'] . 'px';
      }
    }

    return $errors;
  }

  /**
   * Store file permanently
   */
  public function store(string $path = null, string $filename = null): string|false
  {
    if (!$this->isValid()) {
      return false;
    }

    // Create upload directory if it doesn't exist
    $uploadDir = $this->uploadPath . '/' . ($path ? trim($path, '/') : '');
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0755, true);
    }

    // Generate filename
    if (!$filename) {
      $extension = $this->getExtension();
      $filename = uniqid() . ($extension ? '.' . $extension : '');
    }

    $fullPath = $uploadDir . '/' . $filename;

    // Move uploaded file
    if (move_uploaded_file($this->getTemporaryPath(), $fullPath)) {
      return $fullPath;
    }

    return false;
  }

  /**
   * Save file with specific path, filename and storage type (public/private)
   * 
   * @param string $path The directory path where file should be saved
   * @param string|null $filename Custom filename (optional, will generate unique if not provided)
   * @param string $type Storage type: 'public' or 'private' (default: 'public')
   * @return string|false Returns the full path of saved file or false on failure
   */
  public function saveAs(string $path, string $filename = null, string $type = 'public'): string|false
  {
    console_debug("FileUpload::saveAs called", ['path' => $path, 'filename' => $filename, 'type' => $type]);

    if (!$this->isValid()) {
      console_error("FileUpload::saveAs - File is not valid");
      return false;
    }

    // Determine base storage directory based on type
    $baseDir = $type === 'private' ? 'storage' : 'public';

    // Use ROOT_PATH if defined, otherwise fallback to current working directory
    $projectRoot = defined('ROOT_PATH') ? ROOT_PATH : getcwd();

    // Create full upload directory path
    $uploadDir = $projectRoot . '/' . $baseDir . '/uploads/' . trim($path, '/');
    console_debug("Target directory: {$uploadDir}");

    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) {
      console_info("Creating directory: {$uploadDir}");
      if (!mkdir($uploadDir, 0755, true)) {
        console_error("Failed to create directory: {$uploadDir}");
        return false;
      }
      console_success("Directory created successfully: {$uploadDir}");
    }

    // Generate filename if not provided
    if (!$filename) {
      $extension = $this->getExtension();
      $filename = uniqid() . '_' . time() . ($extension ? '.' . $extension : '');
      console_debug("Generated filename: {$filename}");
    }

    $fullPath = $uploadDir . '/' . $filename;
    console_debug("Full file path: {$fullPath}");

    // Move uploaded file
    console_debug("Attempting move_uploaded_file", ['from' => $this->getTemporaryPath(), 'to' => $fullPath]);
    if (move_uploaded_file($this->getTemporaryPath(), $fullPath)) {
      console_success("File moved successfully: {$fullPath}");
      return $fullPath;
    }

    // If move_uploaded_file fails, try copy for testing purposes
    console_warning("move_uploaded_file failed, trying copy");
    if (copy($this->getTemporaryPath(), $fullPath)) {
      console_success("File copied successfully: {$fullPath}");
      return $fullPath;
    }

    console_error("Both move_uploaded_file and copy failed");
    return false;
  }

  /**
   * Get file contents
   */
  public function getContents(): string|false
  {
    if (!$this->isValid()) {
      return false;
    }

    return file_get_contents($this->getTemporaryPath());
  }

  /**
   * Parse size string (e.g., "2MB", "1024KB")
   */
  private function parseSize(string $size): int
  {
    $size = trim($size);
    $size = strtolower($size);

    // Extract number and unit
    if (preg_match('/^(\d+(?:\.\d+)?)\s*(kb|mb|gb|b)?$/', $size, $matches)) {
      $number = (float) $matches[1];
      $unit = $matches[2] ?? 'b';

      switch ($unit) {
        case 'gb':
          $number *= 1024;
        case 'mb':
          $number *= 1024;
        case 'kb':
          $number *= 1024;
        case 'b':
          break;
      }

      return (int) $number;
    }

    // Fallback: try to parse as integer
    return (int) $size;
  }

  /**
   * Format size in bytes to human readable
   */
  private function formatSize(int $bytes): string
  {
    $units = ['B', 'KB', 'MB', 'GB'];

    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
      $bytes /= 1024;
    }

    return round($bytes, 2) . ' ' . $units[$i];
  }

  /**
   * Get file information as array
   */
  public function toArray(): array
  {
    return [
      'name' => $this->getOriginalName(),
      'basename' => $this->getBasename(),
      'extension' => $this->getExtension(),
      'mime_type' => $this->getMimeType(),
      'size' => $this->getSize(),
      'human_size' => $this->getHumanSize(),
      'is_image' => $this->isImage(),
      'is_valid' => $this->isValid(),
      'temporary_path' => $this->getTemporaryPath(),
    ];
  }
}
