<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

/**
 * ProductController
 * Handles all product related API operations
 */
class ProductController
{
    /**
     * Path to JSON file where products are stored
     */
    private string $filePath = __DIR__ . '/../storage/products.json';

    /**
     * Read all products from JSON file
     */
    private function readProducts(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }
        $data = file_get_contents($this->filePath);
        return json_decode($data, true) ?? [];
    }

    /**
     * Write products to JSON file
     */
    private function writeProducts(array $products): void
    {
        file_put_contents($this->filePath, json_encode($products, JSON_PRETTY_PRINT));
    }

    /**
     * API 1: Create Product
     * POST /products
     */
    public function createProduct(Request $request, Response $response): Response
    {
        // Get JSON body
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        // Validate required fields
        $errors = [];

        // Check name
        if (empty($data['name'])) {
            $errors[] = 'name is required';
        } elseif (!is_string($data['name'])) {
            $errors[] = 'name must be a string';
        } elseif (strlen($data['name']) > 255) {
            $errors[] = 'name must not exceed 255 characters';
        }

        // Check price
        if (!isset($data['price'])) {
            $errors[] = 'price is required';
        } elseif (!is_numeric($data['price'])) {
            $errors[] = 'price must be a number';
        } elseif ($data['price'] <= 0) {
            $errors[] = 'price must be positive';
        }

        // Check quantity
        if (!isset($data['quantity'])) {
            $errors[] = 'quantity is required';
        } elseif (!is_int($data['quantity'])) {
            $errors[] = 'quantity must be an integer';
        } elseif ($data['quantity'] < 0) {
            $errors[] = 'quantity must be non-negative';
        }

        // Return errors if any
        if (!empty($errors)) {
            $response->getBody()->write(json_encode([
                'status'  => 'error',
                'errors'  => $errors
            ]));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(422);
        }

        // Read existing products
        $products = $this->readProducts();

        // Create new product
        $product = [
            'id'          => count($products) + 1,
            'name'        => $data['name'],
            'description' => $data['description'] ?? '',
            'price'       => (float) $data['price'],
            'quantity'    => (int) $data['quantity'],
            'created_at'  => date('Y-m-d H:i:s')
        ];

        // Save product
        $products[] = $product;
        $this->writeProducts($products);

        // Return success response
        $response->getBody()->write(json_encode([
            'status'  => 'success',
            'message' => 'Product created successfully',
            'data'    => $product
        ]));

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(201);
    }

    /**
     * API 2: Get Product by ID
     * GET /products/{id}
     */
    public function getProduct(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];

        // Read products
        $products = $this->readProducts();

        // Find product by ID
        $product = null;
        foreach ($products as $p) {
            if ($p['id'] === $id) {
                $product = $p;
                break;
            }
        }

        // Return 404 if not found
        if (!$product) {
            $response->getBody()->write(json_encode([
                'status'  => 'error',
                'message' => 'Product not found'
            ]));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(404);
        }

        // Return product
        $response->getBody()->write(json_encode([
            'status' => 'success',
            'data'   => $product
        ]));

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(200);
    }

    /**
     * API 3: Update Product
     * PUT /products/{id}
     */
    public function updateProduct(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];

        // Read products
        $products = $this->readProducts();

        // Find product index
        $index = null;
        foreach ($products as $i => $p) {
            if ($p['id'] === $id) {
                $index = $i;
                break;
            }
        }

        // Return 404 if not found
        if ($index === null) {
            $response->getBody()->write(json_encode([
                'status'  => 'error',
                'message' => 'Product not found'
            ]));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(404);
        }

        // Get JSON body
        $body = $request->getBody()->getContents();
        $data = json_decode($body, true);

        // Validate fields if provided
        $errors = [];

        if (isset($data['name'])) {
            if (!is_string($data['name'])) {
                $errors[] = 'name must be a string';
            } elseif (strlen($data['name']) > 255) {
                $errors[] = 'name must not exceed 255 characters';
            }
        }

        if (isset($data['price'])) {
            if (!is_numeric($data['price'])) {
                $errors[] = 'price must be a number';
            } elseif ($data['price'] <= 0) {
                $errors[] = 'price must be positive';
            }
        }

        if (isset($data['quantity'])) {
            if (!is_int($data['quantity'])) {
                $errors[] = 'quantity must be an integer';
            } elseif ($data['quantity'] < 0) {
                $errors[] = 'quantity must be non-negative';
            }
        }

        // Return errors if any
        if (!empty($errors)) {
            $response->getBody()->write(json_encode([
                'status' => 'error',
                'errors' => $errors
            ]));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(422);
        }

        // Update product fields
        $products[$index]['name']        = $data['name'] ?? $products[$index]['name'];
        $products[$index]['description'] = $data['description'] ?? $products[$index]['description'];
        $products[$index]['price']       = isset($data['price']) ? (float) $data['price'] : $products[$index]['price'];
        $products[$index]['quantity']    = isset($data['quantity']) ? (int) $data['quantity'] : $products[$index]['quantity'];
        $products[$index]['updated_at']  = date('Y-m-d H:i:s');

        // Save updated products
        $this->writeProducts($products);

        // Return success response
        $response->getBody()->write(json_encode([
            'status'  => 'success',
            'message' => 'Product updated successfully',
            'data'    => $products[$index]
        ]));

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(200);
    }
}