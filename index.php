<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

// Autoload dependencies
require __DIR__ . '/vendor/autoload.php';

// Create Slim app
$app = AppFactory::create();

// Add error middleware
$app->addErrorMiddleware(true, true, true);

// Import routes
require __DIR__ . '/src/routes.php';

// Run app
$app->run();