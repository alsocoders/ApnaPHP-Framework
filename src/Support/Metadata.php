<?php

namespace ApnaPHP\Support;

/**
 * Metadata Management Class
 * 
 * Handles page metadata including title, description, Open Graph tags,
 * Twitter cards, and other SEO-related meta tags.
 */
class Metadata
{
  protected array $metadata = [];
  protected array $openGraph = [];
  protected array $twitter = [];
  protected array $custom = [];
  protected array $structuredData = [];

  public function __construct(array $metadata = [])
  {
    $this->metadata = array_merge([
      'title' => '',
      'description' => '',
      'keywords' => '',
      'author' => '',
      'robots' => 'index, follow',
      'viewport' => 'width=device-width, initial-scale=1',
      'charset' => 'UTF-8',
      'canonical' => '',
      'theme-color' => '#000000',
    ], $metadata);

    $this->openGraph = [
      'title' => '',
      'description' => '',
      'type' => 'website',
      'url' => '',
      'image' => '',
      'image:width' => '1200',
      'image:height' => '630',
      'site_name' => '',
      'locale' => 'en_US',
    ];

    $this->twitter = [
      'card' => 'summary_large_image',
      'title' => '',
      'description' => '',
      'image' => '',
      'site' => '',
      'creator' => '',
    ];
  }

  /**
   * Set page title
   */
  public function title(string $title): self
  {
    $this->metadata['title'] = $title;
    return $this;
  }

  /**
   * Set page description
   */
  public function description(string $description): self
  {
    $this->metadata['description'] = $description;
    return $this;
  }

  /**
   * Set page keywords
   */
  public function keywords(string $keywords): self
  {
    $this->metadata['keywords'] = $keywords;
    return $this;
  }

  /**
   * Set page author
   */
  public function author(string $author): self
  {
    $this->metadata['author'] = $author;
    return $this;
  }

  /**
   * Set robots meta tag
   */
  public function robots(string $robots): self
  {
    $this->metadata['robots'] = $robots;
    return $this;
  }

  /**
   * Set canonical URL
   */
  public function canonical(string $url): self
  {
    $this->metadata['canonical'] = $url;
    return $this;
  }

  /**
   * Set theme color
   */
  public function themeColor(string $color): self
  {
    $this->metadata['theme-color'] = $color;
    return $this;
  }

  /**
   * Set Open Graph data
   */
  public function openGraph(array $data): self
  {
    $this->openGraph = array_merge($this->openGraph, $data);
    return $this;
  }

  /**
   * Set Twitter card data
   */
  public function twitter(array $data): self
  {
    $this->twitter = array_merge($this->twitter, $data);
    return $this;
  }

  /**
   * Add custom meta tag
   */
  public function custom(string $name, string $content, string $property = null): self
  {
    if ($property) {
      $this->custom[] = [
        'property' => $property,
        'content' => $content
      ];
    } else {
      $this->custom[] = [
        'name' => $name,
        'content' => $content
      ];
    }
    return $this;
  }

  /**
   * Add structured data (JSON-LD)
   */
  public function structuredData(array $data): self
  {
    $this->structuredData[] = $data;
    return $this;
  }

  /**
   * Get basic metadata
   */
  public function getMetadata(): array
  {
    return $this->metadata;
  }

  /**
   * Get Open Graph metadata
   */
  public function getOpenGraph(): array
  {
    return $this->openGraph;
  }

  /**
   * Get Twitter metadata
   */
  public function getTwitter(): array
  {
    return $this->twitter;
  }

  /**
   * Get custom metadata
   */
  public function getCustom(): array
  {
    return $this->custom;
  }

  /**
   * Get structured data
   */
  public function getStructuredData(): array
  {
    return $this->structuredData;
  }

  /**
   * Merge with another metadata object (hierarchical - children override parents)
   */
  public function merge(Metadata $other): self
  {
    // Merge basic metadata (child overrides parent)
    $this->metadata = array_merge($this->metadata, $other->metadata);

    // Merge Open Graph (child overrides parent)
    $this->openGraph = $this->mergeSelective($this->openGraph, $other->openGraph);

    // Merge Twitter (child overrides parent)
    $this->twitter = $this->mergeSelective($this->twitter, $other->twitter);

    // Merge custom meta tags (child overrides parent)
    $this->custom = array_merge($this->custom, $other->custom);

    // Merge structured data (child overrides parent)
    $this->structuredData = array_merge($this->structuredData, $other->structuredData);

    return $this;
  }

  /**
   * Create a new instance by merging with another metadata object
   */
  public static function mergeWith(Metadata $parent, Metadata $child): Metadata
  {
    $result = clone $parent;
    return $result->merge($child);
  }

  /**
   * Merge arrays selectively (only replace non-empty values)
   */
  private function mergeSelective(array $parent, array $child): array
  {
    $result = $parent;

    foreach ($child as $key => $value) {
      // Check if value is not empty (including empty strings, 0, false)
      if ($value !== '' && $value !== null && $value !== false) {
        if (is_array($value) && isset($result[$key]) && is_array($result[$key])) {
          // For arrays, merge recursively
          $result[$key] = $this->mergeSelective($result[$key], $value);
        } else {
          // Replace with child value
          $result[$key] = $value;
        }
      }
    }

    return $result;
  }

  /**
   * Generate complete HTML head section
   */
  public function render(): string
  {
    $html = [];

    // Basic meta tags
    $html[] = '<meta charset="' . htmlspecialchars($this->metadata['charset']) . '">';
    $html[] = '<meta name="viewport" content="' . htmlspecialchars($this->metadata['viewport']) . '">';

    if (!empty($this->metadata['title'])) {
      $html[] = '<title>' . htmlspecialchars($this->metadata['title']) . '</title>';
    }

    if (!empty($this->metadata['description'])) {
      $html[] = '<meta name="description" content="' . htmlspecialchars($this->metadata['description']) . '">';
    }

    if (!empty($this->metadata['keywords'])) {
      $html[] = '<meta name="keywords" content="' . htmlspecialchars($this->metadata['keywords']) . '">';
    }

    if (!empty($this->metadata['author'])) {
      $html[] = '<meta name="author" content="' . htmlspecialchars($this->metadata['author']) . '">';
    }

    if (!empty($this->metadata['robots'])) {
      $html[] = '<meta name="robots" content="' . htmlspecialchars($this->metadata['robots']) . '">';
    }

    if (!empty($this->metadata['theme-color'])) {
      $html[] = '<meta name="theme-color" content="' . htmlspecialchars($this->metadata['theme-color']) . '">';
    }

    if (!empty($this->metadata['canonical'])) {
      $html[] = '<link rel="canonical" href="' . htmlspecialchars($this->metadata['canonical']) . '">';
    }

    // Open Graph tags
    foreach ($this->openGraph as $key => $value) {
      if (!empty($value)) {
        if ($key === 'images' && is_array($value)) {
          // Handle Open Graph images array
          foreach ($value as $index => $image) {
            if (is_array($image)) {
              $html[] = '<meta property="og:image" content="' . htmlspecialchars($image['url']) . '">';
              if (isset($image['width'])) {
                $html[] = '<meta property="og:image:width" content="' . htmlspecialchars($image['width']) . '">';
              }
              if (isset($image['height'])) {
                $html[] = '<meta property="og:image:height" content="' . htmlspecialchars($image['height']) . '">';
              }
              if (isset($image['alt'])) {
                $html[] = '<meta property="og:image:alt" content="' . htmlspecialchars($image['alt']) . '">';
              }
            } else {
              $html[] = '<meta property="og:image" content="' . htmlspecialchars($image) . '">';
            }
          }
        } else {
          $html[] = '<meta property="og:' . $key . '" content="' . htmlspecialchars($value) . '">';
        }
      }
    }

    // Twitter Card tags
    foreach ($this->twitter as $key => $value) {
      if (!empty($value)) {
        if ($key === 'images' && is_array($value)) {
          // Handle Twitter images array
          foreach ($value as $image) {
            $html[] = '<meta name="twitter:image" content="' . htmlspecialchars($image) . '">';
          }
        } else {
          $html[] = '<meta name="twitter:' . $key . '" content="' . htmlspecialchars($value) . '">';
        }
      }
    }

    // Custom meta tags
    foreach ($this->custom as $tag) {
      if (isset($tag['property'])) {
        $html[] = '<meta property="' . htmlspecialchars($tag['property']) . '" content="' . htmlspecialchars($tag['content']) . '">';
      } else {
        $html[] = '<meta name="' . htmlspecialchars($tag['name']) . '" content="' . htmlspecialchars($tag['content']) . '">';
      }
    }

    // Structured data (JSON-LD)
    foreach ($this->structuredData as $data) {
      $html[] = '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    }

    return implode("\n    ", $html);
  }

  /**
   * Get metadata array
   */
  public function toArray(): array
  {
    return [
      'metadata' => $this->metadata,
      'openGraph' => $this->openGraph,
      'twitter' => $this->twitter,
      'custom' => $this->custom,
      'structuredData' => $this->structuredData,
    ];
  }

  /**
   * Create from array
   */
  public static function fromArray(array $data): self
  {
    $instance = new self();

    if (isset($data['metadata'])) {
      $instance->metadata = array_merge($instance->metadata, $data['metadata']);
    }

    if (isset($data['openGraph'])) {
      $instance->openGraph = array_merge($instance->openGraph, $data['openGraph']);
    }

    if (isset($data['twitter'])) {
      $instance->twitter = array_merge($instance->twitter, $data['twitter']);
    }

    if (isset($data['custom'])) {
      $instance->custom = $data['custom'];
    }

    if (isset($data['structuredData'])) {
      $instance->structuredData = $data['structuredData'];
    }

    return $instance;
  }

  /**
   * Create metadata from modern object structure
   */
  public static function fromObject(array $metadata): self
  {
    $instance = new self();

    // Basic metadata
    if (isset($metadata['title'])) {
      $instance->metadata['title'] = $metadata['title'];
    }
    if (isset($metadata['description'])) {
      $instance->metadata['description'] = $metadata['description'];
    }
    if (isset($metadata['keywords'])) {
      $instance->metadata['keywords'] = $metadata['keywords'];
    }
    if (isset($metadata['author'])) {
      $instance->metadata['author'] = $metadata['author'];
    }
    if (isset($metadata['robots'])) {
      $instance->metadata['robots'] = $metadata['robots'];
    }
    if (isset($metadata['themeColor'])) {
      $instance->metadata['theme-color'] = $metadata['themeColor'];
    }
    if (isset($metadata['canonical'])) {
      $instance->metadata['canonical'] = $metadata['canonical'];
    }

    // Open Graph
    if (isset($metadata['openGraph'])) {
      $og = $metadata['openGraph'];
      $instance->openGraph = array_merge($instance->openGraph, $og);
    }

    // Twitter
    if (isset($metadata['twitter'])) {
      $twitter = $metadata['twitter'];
      $instance->twitter = array_merge($instance->twitter, $twitter);
    }

    // Custom meta tags
    if (isset($metadata['other'])) {
      foreach ($metadata['other'] as $name => $content) {
        $instance->custom($name, $content);
      }
    }

    // Structured data
    if (isset($metadata['structuredData'])) {
      if (is_array($metadata['structuredData'])) {
        foreach ($metadata['structuredData'] as $data) {
          $instance->structuredData($data);
        }
      } else {
        $instance->structuredData($metadata['structuredData']);
      }
    }

    return $instance;
  }

  /**
   * Create default metadata for the application
   */
  public static function createDefault(): self
  {
    $appName = env('APP_NAME', 'ApnaPHP Application');
    $appUrl = env('APP_URL', 'http://localhost:3000');

    $metadata = new self([
      'title' => $appName,
      'description' => 'A modern PHP framework built with love',
      'author' => 'ApnaPHP Team',
      'canonical' => $appUrl,
    ]);

    $metadata->openGraph([
      'title' => $appName,
      'description' => 'A modern PHP framework built with love',
      'url' => $appUrl,
      'site_name' => $appName,
    ]);

    $metadata->twitter([
      'title' => $appName,
      'description' => 'A modern PHP framework built with love',
    ]);

    return $metadata;
  }
}
