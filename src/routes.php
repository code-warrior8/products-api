<?php

use Slim\Factory\AppFactory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

// Import ProductController
require __DIR__ . '/ProductController.php';

$controller = new ProductController();

/**
 * API 1: Create Product
 * POST /products
 */
$app->post('/products', function (Request $request, Response $response) use ($controller) {
    return $controller->createProduct($request, $response);
});

/**
 * API 2: Get Product by ID
 * GET /products/{id}
 */
$app->get('/products/{id}', function (Request $request, Response $response, array $args) use ($controller) {
    return $controller->getProduct($request, $response, $args);
});

/**
 * API 3: Update Product
 * PUT /products/{id}
 */
$app->put('/products/{id}', function (Request $request, Response $response, array $args) use ($controller) {
    return $controller->updateProduct($request, $response, $args);
});