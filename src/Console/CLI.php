<?php

namespace ApnaPHP\Console;

use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use ApnaPHP\Console\Commands\ServeCommand;
use ApnaPHP\Console\Commands\MakeModelCommand;
use ApnaPHP\Console\Commands\MakeRouteCommand;
use ApnaPHP\Console\Commands\MakePageCommand;
use ApnaPHP\Console\Commands\MakeMiddlewareCommand;
use ApnaPHP\Console\Commands\MakeMigrationCommand;
use ApnaPHP\Console\Commands\RoutesCommand;
use ApnaPHP\Console\Commands\VersionCommand;
use ApnaPHP\Console\Commands\HelpCommand;

/**
 * ApnaPHP CLI
 * 
 * Command line interface for ApnaPHP framework
 */
class CLI
{
  private Application $application;
  private string $version = '1.0.0';

  public function __construct()
  {
    $this->application = new Application('ApnaPHP Framework', $this->version);
    $this->registerCommands();
    $this->setupErrorHandling();
  }

  /**
   * Register all commands
   */
  private function registerCommands(): void
  {
    $this->application->add(new ServeCommand());
    $this->application->add(new MakeModelCommand());
    $this->application->add(new MakeRouteCommand());
    $this->application->add(new MakePageCommand());
    $this->application->add(new MakeMiddlewareCommand());
    $this->application->add(new MakeMigrationCommand());
    $this->application->add(new RoutesCommand());
    $this->application->add(new VersionCommand());
    $this->application->add(new HelpCommand());
  }

  /**
   * Setup error handling for unknown commands
   */
  private function setupErrorHandling(): void
  {
    $this->application->setCatchExceptions(false);
  }

  /**
   * Run the CLI application with custom error handling
   */
  public function run(): int
  {
    try {
      return $this->application->run();
    } catch (\Exception $e) {
      // If it's an unknown command error, show help
      if (str_contains($e->getMessage(), 'Command') && (str_contains($e->getMessage(), 'not defined') || str_contains($e->getMessage(), 'not found'))) {
        $this->showHelp();
        return 1;
      }

      // For other errors, re-throw
      throw $e;
    }
  }

  /**
   * Show help when wrong command is entered
   */
  private function showHelp(): void
  {
    $this->displayLogo();
    echo "\n";

    echo "\033[36mApnaPHP Framework - Help Center\033[0m\n";
    echo "-------------------------------\n";
    echo "\n";
    echo "Welcome to ApnaPHP! A modern PHP framework inspired by Next.js App Router and Laravel.\n";
    echo "\n";

    echo "\033[36m🚀 Available Commands\033[0m\n";
    echo "---------------------\n";
    echo "\n";

    $commands = [
      'serve' => 'Start the development server',
      'routes' => 'List all available routes',
      'make:route <name>' => 'Create a new API route',
      'make:page <name>' => 'Create a new page route',
      'make:model <name>' => 'Create a new model file',
      'make:middleware <name>' => 'Create a new middleware file',
      'make:migration <name>' => 'Create a new migration file',
      'version' => 'Display framework version and information',
      'help' => 'Show this help message'
    ];

    foreach ($commands as $command => $description) {
      echo "  \033[33m{$command}\033[0m - {$description}\n";
    }

    echo "\n";
    echo "\033[36m📚 Quick Start Guide\033[0m\n";
    echo "--------------------\n";
    echo "\n";
    echo "1. \033[33mCreate your first page:\033[0m\n";
    echo "   \033[32mphp apna make:page about\033[0m\n";
    echo "\n";
    echo "2. \033[33mCreate an API route:\033[0m\n";
    echo "   \033[32mphp apna make:route users\033[0m\n";
    echo "\n";
    echo "3. \033[33mStart the development server:\033[0m\n";
    echo "   \033[32mphp apna serve\033[0m\n";
    echo "\n";
    echo "4. \033[33mView all routes:\033[0m\n";
    echo "   \033[32mphp apna routes\033[0m\n";
    echo "\n";
    echo "5. \033[33mCreate a model:\033[0m\n";
    echo "   \033[32mphp apna make:model User\033[0m\n";

    echo "\n";
    echo "\033[36m📁 Project Structure\033[0m\n";
    echo "--------------------\n";
    echo "\n";
    echo "Your ApnaPHP application follows this structure:\n";
    echo "\n";

    $structure = [
      'app/' => 'Your application files',
      '├── page.apna.php' => 'Home page route',
      '├── about/page.apna.php' => 'About page route',
      '├── api/users/route.apna.php' => 'API route for users',
      '├── middleware.apna.php' => 'Global middleware',
      '└── users/middleware.apna.php' => 'Users-specific middleware',
      '',
      'models/' => 'Your model files',
      '├── User.apna.php' => 'User model',
      '└── Post.apna.php' => 'Post model',
      '',
      'config/' => 'Configuration files',
      '├── database.php' => 'Database configuration',
      '└── app.php' => 'Application configuration',
      '',
      '.env' => 'Environment variables',
      'composer.json' => 'Dependencies and autoloading'
    ];

    foreach ($structure as $path => $description) {
      if (empty($path)) {
        echo "\n";
        continue;
      }
      echo "  \033[33m{$path}\033[0m - {$description}\n";
    }

    echo "\n";
    echo "\033[36m🔧 Route Types\033[0m\n";
    echo "--------------\n";
    echo "\n";
    echo "\033[33mRegular Routes (page.apna.php):\033[0m\n";
    echo "  • Handle GET/POST requests\n";
    echo "  • Return HTML responses\n";
    echo "  • Support layouts and templates\n";
    echo "\n";
    echo "\033[33mAPI Routes (route.apna.php):\033[0m\n";
    echo "  • Handle GET/POST/PUT/DELETE requests\n";
    echo "  • Return JSON responses\n";
    echo "  • Support method-based handlers (GET, POST, PUT, DELETE)\n";
    echo "\n";
    echo "\033[33mMiddleware (middleware.apna.php):\033[0m\n";
    echo "  • Apply to directory and subdirectories\n";
    echo "  • Support multiple handler methods\n";
    echo "  • Hierarchical middleware system\n";

    echo "\n";
    echo "\033[36m📖 Documentation & Support\033[0m\n";
    echo "--------------------------\n";
    echo "\n";
    echo "\033[33m📖 Documentation:\033[0m https://docs.apnaphp.com\n";
    echo "\033[33m🐛 Issues:\033[0m https://github.com/alsocoders/ApnaPHP-Framework/issues\n";
    echo "\033[33m💬 Discussions:\033[0m https://github.com/alsocoders/ApnaPHP-Framework/discussions\n";
    echo "\033[33m🌐 Website:\033[0m https://apnaphp.com\n";
  }

  /**
   * Display the beautiful gradient logo
   */
  private function displayLogo(): void
  {
    // Gradient colors and animated effect
    echo "\033[2J\033[H"; // Clear screen and move cursor to top

    echo "\033[95m"; // Bright magenta
    echo "
    ╔══════════════════════════════════════════════════════════════════╗
    ║                                                                  ║";
    echo "\033[96m"; // Bright cyan
    echo "
    ║    ░█████╗░██████╗░███╗░░██╗░█████╗░██████╗░██╗░░██╗██████╗░    ║";
    echo "\033[94m"; // Bright blue  
    echo "
    ║    ██╔══██╗██╔══██╗████╗░██║██╔══██╗██╔══██╗██║░░██║██╔══██╗    ║";
    echo "\033[92m"; // Bright green
    echo "
    ║    ███████║██████╔╝██╔██╗██║███████║██████╔╝███████║██████╔╝    ║";
    echo "\033[93m"; // Bright yellow
    echo "
    ║    ██╔══██║██╔═══╝░██║╚████║██╔══██║██╔═══╝░██╔══██║██╔═══╝░    ║";
    echo "\033[91m"; // Bright red
    echo "
    ║    ██║░░██║██║░░░░░██║░╚███║██║░░██║██║░░░░░██║░░██║██║░░░░░    ║";
    echo "\033[95m"; // Bright magenta
    echo "
    ║    ╚═╝░░╚═╝╚═╝░░░░░╚═╝░░╚══╝╚═╝░░╚═╝╚═╝░░░░░╚═╝░░╚═╝╚═╝░░░░░    ║
    ║                                                                  ║";
    echo "\033[97m"; // Bright white
    echo "
    ║                  🚀 \033[93mFast\033[97m • \033[92mLightweight\033[97m • \033[96mPowerful\033[97m 🚀                  ║";
    echo "\033[90m"; // Dark gray
    echo "
    ║                        ⚡ PHP Framework v1.0 ⚡                    ║";
    echo "\033[95m"; // Bright magenta
    echo "
    ║                                                                  ║
    ╚══════════════════════════════════════════════════════════════════╝";
    echo "\033[0m"; // Reset color

    // Add some sparkle effect - properly centered
    echo "\n";
    echo "    \033[93m✨ \033[96mBuilt with ❤️  for developers who love simplicity\033[93m ✨\033[0m\n";
    echo "    \033[90m━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\033[0m\n\n";
  }


  /**
   * Get application instance
   */
  public function getApplication(): Application
  {
    return $this->application;
  }
}
