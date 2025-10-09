<?php

namespace ApnaPHP\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Version Command
 * 
 * Display framework version information
 */
class VersionCommand extends Command
{

  protected function configure(): void
  {
    $this->setName('version')
      ->setDescription('Display framework version information');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $this->displayLogo($output);
    $this->text("");

    $this->info("🚀 ApnaPHP Framework v1.0.0");
    $this->info("📖 Documentation: https://docs.apnaphp.com");
    $this->info("🐛 Issues: https://github.com/alsocoders/ApnaPHP-Framework/issues");
    $this->info("🌐 Website: https://apnaphp.com");
    $this->text("");

    $this->info("🚀 Features:");
    $this->text("  • File-based routing (Next.js App Router style)");
    $this->text("  • Custom template engine with Blade-like syntax");
    $this->text("  • Hierarchical middleware system");
    $this->text("  • API routes with method-based handlers");
    $this->text("  • Database abstraction (MySQL, PostgreSQL, MongoDB)");
    $this->text("  • Eloquent-like models with schema definition");
    $this->text("  • Built-in CLI commands and development tools");
    $this->text("  • Environment configuration with .env support");
    $this->text("");

    $this->info("💡 Quick Start:");
    $this->text("  php apna serve      # Start development server");
    $this->text("  php apna routes     # Show all routes");
    $this->text("  php apna help       # Show all commands");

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

  /**
   * Output methods (matching old_style approach)
   */
  private function success(string $message): void
  {
    echo "\033[32m{$message}\033[0m\n";
  }

  private function error(string $message): void
  {
    echo "\033[31m❌ {$message}\033[0m\n";
  }

  private function warning(string $message): void
  {
    echo "\033[33m{$message}\033[0m\n";
  }

  private function info(string $message): void
  {
    echo "\033[36m{$message}\033[0m\n";
  }

  private function text(string $message): void
  {
    echo "{$message}\n";
  }
}
