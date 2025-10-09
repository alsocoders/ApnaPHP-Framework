<?php

namespace ApnaPHP\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Help Command
 * 
 * Display detailed help information and available commands
 */
class HelpCommand extends Command
{

  protected function configure(): void
  {
    $this->setName('help')
      ->setDescription('Display detailed help information and available commands');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $this->displayLogo($output);

    $io = new SymfonyStyle($input, $output);
    $io->newLine();

    $io->section('<info>ApnaPHP Framework - Help Center</info>');

    $io->text('Welcome to ApnaPHP! A modern PHP framework inspired by Next.js App Router and Laravel.');
    $io->newLine();

    $io->section('<info>🚀 Available Commands</info>');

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
      $io->text(sprintf('  <comment>%s</comment> - %s', $command, $description));
    }

    $io->newLine();
    $io->section('<info>📚 Quick Start Guide</info>');

    $io->text('1. <comment>Create your first page:</comment>');
    $io->text('   <info>php apna make:page about</info>');
    $io->newLine();

    $io->text('2. <comment>Create an API route:</comment>');
    $io->text('   <info>php apna make:route users</info>');
    $io->newLine();

    $io->text('3. <comment>Start the development server:</comment>');
    $io->text('   <info>php apna serve</info>');
    $io->newLine();

    $io->text('4. <comment>View all routes:</comment>');
    $io->text('   <info>php apna routes</info>');
    $io->newLine();

    $io->text('5. <comment>Create a model:</comment>');
    $io->text('   <info>php apna make:model User</info>');

    $io->newLine();
    $io->section('<info>📁 Project Structure</info>');

    $io->text('Your ApnaPHP application follows this structure:');
    $io->newLine();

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
        $io->newLine();
        continue;
      }
      $io->text(sprintf('  <comment>%s</comment> - %s', $path, $description));
    }

    $io->newLine();
    $io->section('<info>🔧 Route Types</info>');

    $io->text('<comment>Regular Routes (page.apna.php):</comment>');
    $io->text('  • Handle GET/POST requests');
    $io->text('  • Return HTML responses');
    $io->text('  • Support layouts and templates');
    $io->newLine();

    $io->text('<comment>API Routes (route.apna.php):</comment>');
    $io->text('  • Handle GET/POST/PUT/DELETE requests');
    $io->text('  • Return JSON responses');
    $io->text('  • Support method-based handlers (GET, POST, PUT, DELETE)');
    $io->newLine();

    $io->text('<comment>Middleware (middleware.apna.php):</comment>');
    $io->text('  • Apply to directory and subdirectories');
    $io->text('  • Support multiple handler methods');
    $io->text('  • Hierarchical middleware system');

    $io->newLine();
    $io->section('<info>📖 Documentation & Support</info>');

    $io->text('<comment>📖 Documentation:</comment> https://docs.apnaphp.com');
    $io->text('<comment>🐛 Issues:</comment> https://github.com/alsocoders/ApnaPHP-Framework/issues');
    $io->text('<comment>💬 Discussions:</comment> https://github.com/alsocoders/ApnaPHP-Framework/discussions');
    $io->text('<comment>🌐 Website:</comment> https://apnaphp.com');

    return Command::SUCCESS;
  }

  private function displayLogo(OutputInterface $output): void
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
}