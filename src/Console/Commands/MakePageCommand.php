<?php

namespace ApnaPHP\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use ApnaPHP\Support\Helpers;

/**
 * Make Page Command
 * 
 * Create a new page route file
 */
class MakePageCommand extends Command
{
  protected function configure(): void
  {
    $this->setName('make:page')
      ->setDescription('Create a new page route file')
      ->addArgument('name', InputArgument::REQUIRED, 'The name/path of the page')
      ->addOption('title', null, InputOption::VALUE_OPTIONAL, 'The title for the page');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $io = new SymfonyStyle($input, $output);

    $name = $input->getArgument('name');
    $title = $input->getOption('title') ?: Helpers::studlyCase(str_replace(['/', '-', '_'], ' ', $name));

    // Create routes directory if it doesn't exist
    $routesDir = 'app';
    if (!is_dir($routesDir)) {
      mkdir($routesDir, 0755, true);
    }

    // Determine file path
    $filePath = trim($name, '/') . '/page.apna.php';
    $fullPath = $routesDir . '/' . $filePath;

    // Create directory if needed
    $dir = dirname($fullPath);
    if (!is_dir($dir)) {
      mkdir($dir, 0755, true);
    }

    // Generate page content
    $pageContent = $this->generatePageContent($name, $title);

    // Write page file
    if (file_put_contents($fullPath, $pageContent)) {
      $io->success("Page created successfully: {$fullPath}");
      $io->info("Page URL: /" . trim($name, '/'));
    } else {
      $io->error("Failed to create page file: {$fullPath}");
      return Command::FAILURE;
    }

    return Command::SUCCESS;
  }

  /**
   * Generate page route content
   */
  private function generatePageContent(string $name, string $title): string
  {
    return "<?php
// Page: {$title}
// Route: /{$name}

// Set page metadata (optional)
\$metadata = metadata([
  'title' => '{$title}',
  'description' => 'Welcome to the {$title} page',
]);
?>
<!DOCTYPE html>
<html lang=\"en\">

<head>
  <meta charset=\"UTF-8\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
  <style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: #fafafa;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .container {
    max-width: 600px;
  }

  .logo {
    width: 180px;
    height: auto;
    margin-bottom: 12px;
  }

  .title {
    font-size: 64px;
    font-weight: 700;
    color: #000;
    margin-bottom: 24px;
    letter-spacing: -2px;
  }

  .steps {
    color: #666;
    font-size: 16px;
    line-height: 1.8;
    margin-bottom: 24px;
  }

  .buttons {
    display: flex;
    gap: 16px;
    margin-bottom: 28px;
  }

  .btn {
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .btn-primary {
    background: #000;
    color: #fff;
  }

  .btn-primary:hover {
    background: #333;
  }

  .btn-secondary {
    background: transparent;
    color: #000;
    border: 1px solid #e0e0e0;
  }

  .btn-secondary:hover {
    border-color: #000;
  }

  .footer-links {
    display: flex;
    gap: 24px;
    color: #666;
    font-size: 14px;
  }

  .footer-link {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #666;
    text-decoration: none;
    transition: color 0.2s;
  }

  .footer-link:hover {
    color: #000;
  }

  .icon {
    width: 16px;
    height: 16px;
  }

  .arrow {
    margin-left: -4px;
    font-size: 16px;
  }
  </style>
</head>

<body>
  <div class=\"container\">
    <img src=\"/apnaphp.png\" alt=\"ApnaPHP Logo\" class=\"logo\"><br />

    <div class=\"steps\">
      1. Get started by editing <strong>app/{$name}/page.apna.php</strong>.<br>
      2. Save and see your changes instantly.
    </div>

    <div class=\"buttons\">
      <a href=\"https://apnaphp.com/deploy\" class=\"btn btn-primary\" target=\"_blank\">
        <svg class=\"icon\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\">
          <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13 10V3L4
            14h7v7l9-11h-7z\" />
        </svg>
        Deploy now
      </a>
      <a href=\"https://docs.apnaphp.com\" class=\"btn btn-secondary\" target=\"_blank\">Read our docs</a>
    </div>

    <div class=\"footer-links\">
      <a href=\"https://learn.apnaphp.com\" class=\"footer-link\" target=\"_blank\">
        <img src=\"/file.svg\" alt=\"Learn\" class=\"icon\">
        Learn
      </a>
      <a href=\"https://apnaphp.com/examples\" class=\"footer-link\" target=\"_blank\">
        <img src=\"/window.svg\" alt=\"Examples\" class=\"icon\">
        Examples
      </a>
      <a href=\"https://apnaphp.com\" class=\"footer-link\" target=\"_blank\">
        <img src=\"/globe.svg\" alt=\"Go to\" class=\"icon\">
        Go to apnaphp.com<span class=\"arrow\">➡</span>
      </a>
    </div>
  </div>
</body>

</html>";
}
}