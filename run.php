<?php
/**
 * Automation Suite Entry Point
 * 
 * Include and run your automation tasks from here
 */

// Load configuration
$config = json_decode(file_get_contents(__DIR__ . '/config/config.json'), true);

// Include your tasks
require_once __DIR__ . '/tasks/example.php';

// Run tasks here
echo "=== PHP Automation Suite ===\n\n";

exampleTask();

echo "\n=== Automation Complete ===\n";
