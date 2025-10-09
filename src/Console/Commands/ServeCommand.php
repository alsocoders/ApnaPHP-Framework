<?php

namespace ApnaPHP\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Serve Command
 * 
 * Start the development server
 */
class ServeCommand extends Command
{

  protected function configure(): void
  {
    $this->setName('serve')
      ->setDescription('Start the ApnaPHP development server')
      ->addOption('host', null, InputOption::VALUE_OPTIONAL, 'The host address to serve the application on', 'localhost')
      ->addOption('port', null, InputOption::VALUE_OPTIONAL, 'The port to serve the application on (default: 3000, auto-increments if in use)', '3000')
      ->addOption('public', null, InputOption::VALUE_OPTIONAL, 'The public directory to serve', 'public');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $io = new SymfonyStyle($input, $output);

    $host = $input->getOption('host');
    $requestedPort = $input->getOption('port');
    $public = $input->getOption('public');

    // Validate requested port
    if (!is_numeric($requestedPort) || $requestedPort < 1 || $requestedPort > 65535) {
      $io->error("Invalid port number: {$requestedPort}");
      return Command::FAILURE;
    }

    // Check if public directory exists
    if (!is_dir($public)) {
      $io->error("Public directory '{$public}' not found.");
      return Command::FAILURE;
    }

    // Find available port starting from requested port
    $port = $this->findAvailablePort($host, (int)$requestedPort);

    if ($port === null) {
      $io->error("No available ports found starting from {$requestedPort}!");
      return Command::FAILURE;
    }

    // Show port selection info if different from requested
    if ($port != $requestedPort) {
      $io->warning("Port {$requestedPort} is in use, using port {$port} instead.");
    }

    $io->success("🚀 Starting ApnaPHP development server...");
    $io->info("📍 Server running at: http://{$host}:{$port}");
    $io->info("📁 Document root: " . realpath($public));
    $io->info("🛑 Press Ctrl+C to stop the server");
    $io->newLine();

    // Start the PHP development server
    $command = "php -S {$host}:{$port} -t \"{$public}\"";
    $io->text("🔧 Running: {$command}");
    $io->newLine();

    // Execute the server command
    passthru($command);

    return Command::SUCCESS;
  }

  /**
   * Find an available port starting from the requested port
   */
  private function findAvailablePort(string $host, int $startPort): ?int
  {
    $maxAttempts = 100; // Try up to 100 ports
    $port = $startPort;

    for ($i = 0; $i < $maxAttempts; $i++) {
      if (!$this->isPortInUse($host, $port)) {
        return $port;
      }
      $port++;
    }

    return null; // No available port found
  }

  /**
   * Check if port is in use
   */
  private function isPortInUse(string $host, int $port): bool
  {
    $connection = @fsockopen($host, $port, $errno, $errstr, 1);
    if (is_resource($connection)) {
      fclose($connection);
      return true;
    }
    return false;
  }
}