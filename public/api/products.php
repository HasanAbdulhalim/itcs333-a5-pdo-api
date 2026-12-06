<?php
declare(strict_types=1);

/**
 * ITCS333 A5 starter — implement the products CRUD API per README contract.
 * Use db() from src/db.php and PREPARED STATEMENTS for all queries.
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/db.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];

// TODO: implement GET (list + ?id=), POST, PUT ?id=, DELETE ?id=
// Return the correct HTTP status codes and JSON per the contract.
if ($method === 'GET') {
    $id = $_GET['id'] ?? null;

    if ($id === null) {
        $stmt = $pdo->prepare("SELECT * FROM products");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($products);
        exit;
    } else {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            http_response_code(200);
            echo json_encode($product);
            exit;
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'not found']);
            exit;
        }
    }
}
else if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    
    $name = trim($data['name']?? '');
    $price = $data['price'] ?? null;
    $stock = $data['stock'] ?? 0;
    $fields = [];
    if ($name === '' || strlen($name) < 1 || strlen($name) > 100) {
        $fields['name'] = 'Error. Name must be between 1 and 100 characters.';
    }
    if ($price === null || !is_numeric($price) || $price < 0) {
        $fields['price'] = 'Error. Price must be a non-negative number.';
    }
    if ($stock < 0 || !is_int($stock)) {
        $fields['stock'] = 'Error. Stock must be a non-negative integer.';
    }
    if (!empty($fields)) {
        http_response_code(422);
        echo json_encode(['error' => 'validation', 'fields' => $fields]);
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO products (name, price, stock) VALUES (?, ?, ?)");
    $stmt->execute([$name, $price, $stock]);
    $id = $pdo->lastInsertId();

    http_response_code(201);
    echo json_encode(['id' => (int)$id, 'name' => $name, 'price' => (float)$price, 'stock' => $stock]);
    exit;
}
else if ($method === 'PUT') {
    $id = $_GET['id'] ?? null;
    if ($id === null) {
        http_response_code(400);
        echo json_encode(['error' => 'missing id']);
        exit;
    }
        $check = $pdo->prepare('SELECT id FROM products WHERE id = ?');
        $check->execute([$id]);
        if (!$check->fetch()) {
        http_response_code(404);
        echo json_encode(['error' => 'not found']);
        exit;
        }
    $data = json_decode(file_get_contents('php://input'), true);
    $name = trim($data['name'] ?? '');
    $price = $data['price'] ?? null;
    $stock = $data['stock'] ?? 0;

    $fields = [];
    if ($name === '' || strlen($name) < 1 || strlen($name) > 100) {
        $fields['name'] = 'Error. Name must be between 1 and 100 characters.';
    }
    if ($price === null || !is_numeric($price) || $price < 0) {
        $fields['price'] = 'Error. Price must be a non-negative number.';
    }
    if ($stock < 0 || !is_int($stock)) {
        $fields['stock'] = 'Error. Stock must be a non-negative integer.';
    }
    if (!empty($fields)) {
        http_response_code(422);
        echo json_encode(['error' => 'validation', 'fields' => $fields]);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, stock = ? WHERE id = ?");
    $stmt->execute([$name, $price, $stock, $id]);
    http_response_code(200);
    echo json_encode(['id' => (int)$id, 'name' => $name, 'price' => (float)$price, 'stock' => $stock]);
    exit;
}
else if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if ($id === null) {
        http_response_code(400);
        echo json_encode(['error' => 'missing id']);
        exit;
    }
    $check = $pdo->prepare('SELECT id FROM products WHERE id = ?');
    $check->execute([$id]);
    if (!$check->fetch()) {
    http_response_code(404);
    echo json_encode(['error' => 'not found']);
    exit;
    }


    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    http_response_code(200);
    echo json_encode(['deleted' => true]);
    exit;
}
else {
    http_response_code(501);
    echo json_encode(['error' => 'not implemented']);
}
