<?php
require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
echo 'API Key: ' . getenv('OPENROUTER_API_KEY') . PHP_EOL;
echo 'Base URL: ' . getenv('OPENROUTER_BASE_URL') . PHP_EOL;
echo 'Model: ' . getenv('OPENROUTER_MODEL') . PHP_EOL;
?>
