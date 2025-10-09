<?php

namespace ApnaPHP\View;

/**
 * ApnaPHP Custom Template Engine
 * 
 * Custom template engine with Blade-like syntax and advanced features
 * Supports @extends, @section, @yield, @if, @foreach, and more
 * No external dependencies - pure PHP implementation
 */
class TemplateEngine
{
  private string $viewsPath;
  private array $sections = [];
  private array $variables = [];
  private string $extending = '';
  private array $onceBlocks = [];
  private array $stack = [];

  public function __construct(string $viewsPath)
  {
    $this->viewsPath = rtrim($viewsPath, '/\\');
  }

  /**
   * Render a template with data
   */
  public function render(string $template, array $data = []): string
  {
    $this->variables = $data;
    $this->sections = [];
    $this->extending = '';
    $this->onceBlocks = [];
    $this->stack = [];

    $templatePath = $this->getTemplatePath($template);

    if (!file_exists($templatePath)) {
      throw new \Exception("Template not found: {$template}");
    }

    $content = file_get_contents($templatePath);
    $processedContent = $this->processTemplate($content);

    // If template extends another template, render the parent
    if ($this->extending) {
      return $this->renderExtendedTemplate($this->extending, $processedContent);
    }

    return $processedContent;
  }

  /**
   * Process template content with all directives
   */
  private function processTemplate(string $content): string
  {
    // Process @extends directive first
    $content = $this->processExtends($content);

    // Process @section directives
    $content = $this->processSections($content);

    // Process @yield directives
    $content = $this->processYields($content);

    // Process variables {{$variable}}
    $content = $this->processVariables($content);

    // Process unescaped variables {!!$variable!!}
    $content = $this->processUnescapedVariables($content);

    // Process @include directives
    $content = $this->processIncludes($content);

    // Process @if directives
    $content = $this->processConditionals($content);

    // Process @foreach directives
    $content = $this->processLoops($content);

    // Process @switch directives
    $content = $this->processSwitchStatements($content);

    // Process @php directives
    $content = $this->processPhpBlocks($content);

    // Process @json directive
    $content = $this->processJsonDirective($content);

    // Process form directives
    $content = $this->processFormDirectives($content);

    // Process @once directive
    $content = $this->processOnceDirective($content);

    // Process @verbatim directive
    $content = $this->processVerbatimDirective($content);

    // Process comments
    $content = $this->processComments($content);

    return $content;
  }

  /**
   * Process @extends directive
   */
  private function processExtends(string $content): string
  {
    if (preg_match('/@extends\s*\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', $content, $matches)) {
      $this->extending = $matches[1];
      $content = preg_replace('/@extends\s*\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', '', $content);
    }

    return $content;
  }

  /**
   * Process @section directives
   */
  private function processSections(string $content): string
  {
    // Process @section('name') ... @endsection
    $content = preg_replace_callback(
      '/@section\s*\(\s*[\'"]([^\'"]+)[\'"]\s*\)(.*?)@endsection/s',
      function ($matches) {
        $sectionName = $matches[1];
        $sectionContent = $matches[2];
        $this->sections[$sectionName] = $this->processTemplate($sectionContent);
        return '';
      },
      $content
    );

    // Process @section('name', 'content')
    $content = preg_replace_callback(
      '/@section\s*\(\s*[\'"]([^\'"]+)[\'"]\s*,\s*[\'"]([^\'"]*)[\'"]\s*\)/',
      function ($matches) {
        $sectionName = $matches[1];
        $sectionContent = $matches[2];
        $this->sections[$sectionName] = $sectionContent;
        return '';
      },
      $content
    );

    return $content;
  }

  /**
   * Process @yield directives
   */
  private function processYields(string $content): string
  {
    $content = preg_replace_callback(
      '/@yield\s*\(\s*[\'"]([^\'"]+)[\'"]\s*(?:,\s*[\'"]([^\'"]*)[\'"]\s*)?\)/',
      function ($matches) {
        $sectionName = $matches[1];
        $default = $matches[2] ?? '';
        return $this->sections[$sectionName] ?? $default;
      },
      $content
    );

    return $content;
  }

  /**
   * Process variables {{$variable}}
   */
  private function processVariables(string $content): string
  {
    return preg_replace_callback(
      '/\{\{\s*\$([a-zA-Z_][a-zA-Z0-9_]*)\s*\}\}/',
      function ($matches) {
        $varName = $matches[1];
        $value = $this->getVariable($varName);
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
      },
      $content
    );
  }

  /**
   * Process unescaped variables {!!$variable!!}
   */
  private function processUnescapedVariables(string $content): string
  {
    return preg_replace_callback(
      '/\{\!\s*\$([a-zA-Z_][a-zA-Z0-9_]*)\s*\!\}/',
      function ($matches) {
        $varName = $matches[1];
        return $this->getVariable($varName);
      },
      $content
    );
  }

  /**
   * Process @include directives
   */
  private function processIncludes(string $content): string
  {
    return preg_replace_callback(
      '/@include\s*\(\s*[\'"]([^\'"]+)[\'"]\s*(?:,\s*\[([^\]]+)\]\s*)?\)/',
      function ($matches) {
        $template = $matches[1];
        $data = [];

        if (isset($matches[2])) {
          // Parse array syntax like ['key' => $value, 'key2' => 'value2']
          $arrayString = $matches[2];
          $data = $this->parseArrayString($arrayString);
        }

        try {
          return $this->render($template, array_merge($this->variables, $data));
        } catch (\Exception $e) {
          return "<!-- Include error: {$e->getMessage()} -->";
        }
      },
      $content
    );
  }

  /**
   * Process @if directives
   */
  private function processConditionals(string $content): string
  {
    // Process @if ... @endif
    $content = preg_replace_callback(
      '/@if\s*\(\s*([^)]+)\s*\)(.*?)@endif/s',
      function ($matches) {
        $condition = $matches[1];
        $content = $matches[2];

        if ($this->evaluateCondition($condition)) {
          return $this->processTemplate($content);
        }

        return '';
      },
      $content
    );

    // Process @if ... @else ... @endif
    $content = preg_replace_callback(
      '/@if\s*\(\s*([^)]+)\s*\)(.*?)@else(.*?)@endif/s',
      function ($matches) {
        $condition = $matches[1];
        $ifContent = $matches[2];
        $elseContent = $matches[3];

        if ($this->evaluateCondition($condition)) {
          return $this->processTemplate($ifContent);
        } else {
          return $this->processTemplate($elseContent);
        }
      },
      $content
    );

    return $content;
  }

  /**
   * Process @foreach directives
   */
  private function processLoops(string $content): string
  {
    return preg_replace_callback(
      '/@foreach\s*\(\s*([^)]+)\s*as\s*\$([a-zA-Z_][a-zA-Z0-9_]*)\s*(?:=>\s*\$([a-zA-Z_][a-zA-Z0-9_]*))?\s*\)(.*?)@endforeach/s',
      function ($matches) {
        $arrayExpression = $matches[1];
        $valueVar = $matches[2];
        $keyVar = $matches[3] ?? null;
        $loopContent = $matches[4];

        $array = $this->evaluateExpression($arrayExpression);

        if (!is_array($array)) {
          return '';
        }

        $result = '';
        foreach ($array as $key => $value) {
          $this->variables[$valueVar] = $value;
          if ($keyVar) {
            $this->variables[$keyVar] = $key;
          }
          $result .= $this->processTemplate($loopContent);
        }

        // Clean up variables
        unset($this->variables[$valueVar]);
        if ($keyVar) {
          unset($this->variables[$keyVar]);
        }

        return $result;
      },
      $content
    );
  }

  /**
   * Process @switch directives
   */
  private function processSwitchStatements(string $content): string
  {
    return preg_replace_callback(
      '/@switch\s*\(\s*([^)]+)\s*\)(.*?)@endswitch/s',
      function ($matches) {
        $expression = $matches[1];
        $switchContent = $matches[2];

        $value = $this->evaluateExpression($expression);

        // Process @case directives
        $switchContent = preg_replace_callback(
          '/@case\s*\(\s*([^)]+)\s*\)(.*?)(?=@case|@default|@endswitch)/s',
          function ($caseMatches) use ($value) {
            $caseValue = $this->evaluateExpression($caseMatches[1]);
            $caseContent = $caseMatches[2];

            if ($value === $caseValue) {
              return $this->processTemplate($caseContent);
            }

            return '';
          },
          $switchContent
        );

        // Process @default
        $switchContent = preg_replace_callback(
          '/@default(.*?)(?=@endswitch)/s',
          function ($defaultMatches) use ($value) {
            return $this->processTemplate($defaultMatches[1]);
          },
          $switchContent
        );

        return $switchContent;
      },
      $content
    );
  }

  /**
   * Process @php directives
   */
  private function processPhpBlocks(string $content): string
  {
    return preg_replace_callback(
      '/@php(.*?)@endphp/s',
      function ($matches) {
        $phpCode = $matches[1];

        // Extract variables from the template context
        extract($this->variables);

        ob_start();
        eval($phpCode);
        return ob_get_clean();
      },
      $content
    );
  }

  /**
   * Process @json directive
   */
  private function processJsonDirective(string $content): string
  {
    return preg_replace_callback(
      '/@json\s*\(\s*([^)]+)\s*\)/',
      function ($matches) {
        $expression = $matches[1];
        $value = $this->evaluateExpression($expression);
        return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
      },
      $content
    );
  }

  /**
   * Process form directives
   */
  private function processFormDirectives(string $content): string
  {
    // Process @csrf
    $content = preg_replace('/@csrf/', '<input type="hidden" name="_token" value="' . $this->generateCsrfToken() . '">', $content);

    // Process @method('PUT'), @method('DELETE'), etc.
    $content = preg_replace_callback(
      '/@method\s*\(\s*[\'"]([^\'"]+)[\'"]\s*\)/',
      function ($matches) {
        $method = strtoupper($matches[1]);
        return '<input type="hidden" name="_method" value="' . htmlspecialchars($method) . '">';
      },
      $content
    );

    return $content;
  }

  /**
   * Process @once directive
   */
  private function processOnceDirective(string $content): string
  {
    return preg_replace_callback(
      '/@once(.*?)@endonce/s',
      function ($matches) {
        $content = $matches[1];
        $hash = md5($content);

        if (!in_array($hash, $this->onceBlocks)) {
          $this->onceBlocks[] = $hash;
          return $this->processTemplate($content);
        }

        return '';
      },
      $content
    );
  }

  /**
   * Process @verbatim directive
   */
  private function processVerbatimDirective(string $content): string
  {
    return preg_replace_callback(
      '/@verbatim(.*?)@endverbatim/s',
      function ($matches) {
        return $matches[1];
      },
      $content
    );
  }

  /**
   * Process comments
   */
  private function processComments(string $content): string
  {
    // Remove {{-- comments --}}
    $content = preg_replace('/\{\{--.*?--\}\}/s', '', $content);

    // Remove @* comments *@
    $content = preg_replace('/@\*.*?\*@/s', '', $content);

    return $content;
  }

  /**
   * Render extended template
   */
  private function renderExtendedTemplate(string $parentTemplate, string $childContent): string
  {
    $parentPath = $this->getTemplatePath($parentTemplate);

    if (!file_exists($parentPath)) {
      throw new \Exception("Parent template not found: {$parentTemplate}");
    }

    $parentContent = file_get_contents($parentPath);

    // Add child content as a section
    $this->sections['content'] = $childContent;

    return $this->processTemplate($parentContent);
  }

  /**
   * Get template path
   */
  private function getTemplatePath(string $template): string
  {
    // Remove .apna.php extension if present
    $template = preg_replace('/\.apna\.php$/', '', $template);

    // Add .apna.php extension
    $template .= '.apna.php';

    return $this->viewsPath . '/' . $template;
  }

  /**
   * Get variable value
   */
  private function getVariable(string $name)
  {
    if (isset($this->variables[$name])) {
      return $this->variables[$name];
    }

    // Support dot notation for nested arrays
    if (strpos($name, '.') !== false) {
      return $this->getNestedVariable($name);
    }

    return '';
  }

  /**
   * Get nested variable value
   */
  private function getNestedVariable(string $name)
  {
    $keys = explode('.', $name);
    $value = $this->variables;

    foreach ($keys as $key) {
      if (is_array($value) && isset($value[$key])) {
        $value = $value[$key];
      } else {
        return '';
      }
    }

    return $value;
  }

  /**
   * Evaluate condition
   */
  private function evaluateCondition(string $condition): bool
  {
    // Extract variables from the template context
    extract($this->variables);

    // Simple condition evaluation
    $condition = preg_replace('/\$([a-zA-Z_][a-zA-Z0-9_]*)/', '$$1', $condition);

    try {
      return (bool) eval("return {$condition};");
    } catch (\Exception $e) {
      return false;
    }
  }

  /**
   * Evaluate expression
   */
  private function evaluateExpression(string $expression)
  {
    // Extract variables from the template context
    extract($this->variables);

    // Simple expression evaluation
    $expression = preg_replace('/\$([a-zA-Z_][a-zA-Z0-9_]*)/', '$$1', $expression);

    try {
      return eval("return {$expression};");
    } catch (\Exception $e) {
      return null;
    }
  }

  /**
   * Parse array string
   */
  private function parseArrayString(string $arrayString): array
  {
    // Simple array parsing - this is a basic implementation
    // In a production environment, you might want to use a more robust parser
    $array = [];

    // Remove outer brackets
    $arrayString = trim($arrayString, '[]');

    // Split by comma, but be careful with nested arrays
    $pairs = [];
    $current = '';
    $depth = 0;

    for ($i = 0; $i < strlen($arrayString); $i++) {
      $char = $arrayString[$i];

      if ($char === '[') $depth++;
      if ($char === ']') $depth--;

      if ($char === ',' && $depth === 0) {
        $pairs[] = trim($current);
        $current = '';
      } else {
        $current .= $char;
      }
    }

    if ($current) {
      $pairs[] = trim($current);
    }

    foreach ($pairs as $pair) {
      if (strpos($pair, '=>') !== false) {
        list($key, $value) = explode('=>', $pair, 2);
        $key = trim($key, " \t\n\r\0\x0B'\"");
        $value = trim($value, " \t\n\r\0\x0B'\"");

        // Remove quotes
        $key = trim($key, "'\"");
        $value = trim($value, "'\"");

        // Handle variable references
        if (strpos($value, '$') === 0) {
          $varName = substr($value, 1);
          $value = $this->getVariable($varName);
        }

        $array[$key] = $value;
      }
    }

    return $array;
  }

  /**
   * Generate CSRF token
   */
  private function generateCsrfToken(): string
  {
    if (!isset($_SESSION['_token'])) {
      $_SESSION['_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_token'];
  }
}
