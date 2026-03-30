<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../includes/functions.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid request data']);
    exit;
}

$required = ['name', 'email', 'address', 'city', 'total', 'items'];
foreach ($required as $field) {
    if (empty($input[$field])) {
        echo json_encode(['success' => false, 'message' => "Missing required field: {$field}"]);
        exit;
    }
}

if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

if (!is_array($input['items']) || count($input['items']) === 0) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

$orderData = [
    'name'    => sanitize($input['name']),
    'email'   => sanitize($input['email']),
    'phone'   => sanitize($input['phone'] ?? ''),
    'address' => sanitize($input['address']),
    'city'    => sanitize($input['city']),
    'zip'     => sanitize($input['zip'] ?? ''),
    'total'   => floatval($input['total'])
];

$orderItems = [];
foreach ($input['items'] as $item) {
    $orderItems[] = [
        'id'       => (int)$item['id'],
        'name'     => sanitize($item['name']),
        'price'    => floatval($item['price']),
        'quantity' => max(1, (int)$item['quantity'])
    ];
}

$orderId = placeOrder($orderData, $orderItems);

if (is_numeric($orderId) && $orderId > 0) {
    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully',
        'orderId' => $orderId
    ]);
} else {
    $errorMsg = 'Failed to place order. Please try again.';
    if (is_array($orderId) && isset($orderId['error'])) {
        $errorMsg = $orderId['error'];
    }
    echo json_encode([
        'success' => false,
        'message' => $errorMsg
    ]);
}
