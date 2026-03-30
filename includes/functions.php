<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

startSession();

function getProducts($categorySlug = null, $sort = 'default') {
    $db = getDB();
    
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            JOIN categories c ON p.category_id = c.id";
    
    $params = [];
    
    if ($categorySlug) {
        $sql .= " WHERE c.slug = :slug";
        $params[':slug'] = $categorySlug;
    }
    
    switch ($sort) {
        case 'price_asc':
            $sql .= " ORDER BY p.price ASC";
            break;
        case 'price_desc':
            $sql .= " ORDER BY p.price DESC";
            break;
        case 'name':
            $sql .= " ORDER BY p.name ASC";
            break;
        default:
            $sql .= " ORDER BY p.created_at DESC";
    }
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProduct($id) {
    $db = getDB();
    $stmt = $db->prepare(
        "SELECT p.*, c.name as category_name, c.slug as category_slug 
         FROM products p 
         JOIN categories c ON p.category_id = c.id 
         WHERE p.id = :id"
    );
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function getFeaturedProducts($limit = 4) {
    $db = getDB();
    $stmt = $db->prepare(
        "SELECT p.*, c.name as category_name 
         FROM products p 
         JOIN categories c ON p.category_id = c.id 
         WHERE p.featured = 1 
         ORDER BY p.created_at DESC 
         LIMIT :limit"
    );
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getCategories() {
    $db = getDB();
    $stmt = $db->query(
        "SELECT c.*, COUNT(p.id) as product_count 
         FROM categories c 
         LEFT JOIN products p ON c.id = p.category_id 
         GROUP BY c.id 
         ORDER BY c.name"
    );
    return $stmt->fetchAll();
}

function getCategory($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE slug = :slug");
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch();
}

function placeOrder($data, $items) {
    $db = getDB();
    
    try {
        $db->beginTransaction();
        
        $stmt = $db->prepare(
            "INSERT INTO orders (customer_name, customer_email, customer_phone, address, city, zip_code, total) 
             VALUES (:name, :email, :phone, :address, :city, :zip, :total)"
        );
        $stmt->execute([
            ':name'    => $data['name'],
            ':email'   => $data['email'],
            ':phone'   => $data['phone'],
            ':address' => $data['address'],
            ':city'    => $data['city'],
            ':zip'     => $data['zip'],
            ':total'   => $data['total']
        ]);
        
        $orderId = $db->lastInsertId();
        
        $stmtItem = $db->prepare(
            "INSERT INTO order_items (order_id, product_id, product_name, price, quantity) 
             VALUES (:order_id, :product_id, :product_name, :price, :quantity)"
        );
        
        foreach ($items as $item) {
            $productId = (int)$item['id'];
            $checkStmt = $db->prepare("SELECT id FROM products WHERE id = :id");
            $checkStmt->execute([':id' => $productId]);
            if (!$checkStmt->fetch()) {
                $productId = 0;
            }

            if ($productId > 0) {
                $stmtItem->execute([
                    ':order_id'     => $orderId,
                    ':product_id'   => $productId,
                    ':product_name' => $item['name'],
                    ':price'        => $item['price'],
                    ':quantity'     => $item['quantity']
                ]);
            } else {
                $stmtItemNoFK = $db->prepare(
                    "INSERT INTO order_items (order_id, product_id, product_name, price, quantity) 
                     VALUES (:order_id, 0, :product_name, :price, :quantity)"
                );
                $stmtItemNoFK->execute([
                    ':order_id'     => $orderId,
                    ':product_name' => $item['name'],
                    ':price'        => $item['price'],
                    ':quantity'     => $item['quantity']
                ]);
            }
        }
        
        $db->commit();
        return $orderId;
        
    } catch (Exception $e) {
        $db->rollBack();
        return ['error' => $e->getMessage()];
    }
}

function saveMessage($data) {
    $db = getDB();
    $stmt = $db->prepare(
        "INSERT INTO messages (name, email, subject, message) 
         VALUES (:name, :email, :subject, :message)"
    );
    return $stmt->execute([
        ':name'    => $data['name'],
        ':email'   => $data['email'],
        ':subject' => $data['subject'],
        ':message' => $data['message']
    ]);
}

function baseUrl($path = '') {
    $base = '/final_project_onsite/';
    return $base . ltrim($path, '/');
}

function formatPrice($price) {
    return '$' . number_format((float)$price, 2);
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}


function addProduct($data) {
    $db = getDB();
    $stmt = $db->prepare(
        "INSERT INTO products (category_id, name, slug, description, price, old_price, image, featured, stock) 
         VALUES (:category_id, :name, :slug, :description, :price, :old_price, :image, :featured, :stock)"
    );
    
    try {
        $stmt->execute([
            ':category_id' => (int)$data['category_id'],
            ':name'        => $data['name'],
            ':slug'        => $data['slug'],
            ':description' => $data['description'],
            ':price'       => (float)$data['price'],
            ':old_price'   => !empty($data['old_price']) ? (float)$data['old_price'] : null,
            ':image'       => $data['image'],
            ':featured'    => isset($data['featured']) ? 1 : 0,
            ':stock'       => (int)($data['stock'] ?? 100)
        ]);
        return $db->lastInsertId();
    } catch (Exception $e) {
        return false;
    }
}

function updateProduct($id, $data) {
    $db = getDB();
    $stmt = $db->prepare(
        "UPDATE products SET 
            category_id = :category_id,
            name = :name,
            slug = :slug,
            description = :description,
            price = :price,
            old_price = :old_price,
            image = :image,
            featured = :featured,
            stock = :stock
         WHERE id = :id"
    );
    
    try {
        return $stmt->execute([
            ':id'          => (int)$id,
            ':category_id' => (int)$data['category_id'],
            ':name'        => $data['name'],
            ':slug'        => $data['slug'],
            ':description' => $data['description'],
            ':price'       => (float)$data['price'],
            ':old_price'   => !empty($data['old_price']) ? (float)$data['old_price'] : null,
            ':image'       => $data['image'],
            ':featured'    => isset($data['featured']) ? 1 : 0,
            ':stock'       => (int)($data['stock'] ?? 100)
        ]);
    } catch (Exception $e) {
        return false;
    }
}

function deleteProduct($id) {
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
    return $stmt->execute([':id' => (int)$id]);
}

function getAllOrders($limit = 50) {
    $db = getDB();
    $stmt = $db->prepare(
        "SELECT o.*, COUNT(oi.id) as item_count 
         FROM orders o 
         LEFT JOIN order_items oi ON o.id = oi.order_id 
         GROUP BY o.id 
         ORDER BY o.created_at DESC 
         LIMIT :limit"
    );
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getOrderById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM orders WHERE id = :id");
    $stmt->execute([':id' => (int)$id]);
    $order = $stmt->fetch();
    
    if ($order) {
        $stmtItems = $db->prepare("SELECT * FROM order_items WHERE order_id = :order_id");
        $stmtItems->execute([':order_id' => $order['id']]);
        $order['items'] = $stmtItems->fetchAll();
    }
    
    return $order;
}

function updateOrderStatus($id, $status) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE orders SET status = :status WHERE id = :id");
    return $stmt->execute([':id' => (int)$id, ':status' => $status]);
}

function getDashboardStats() {
    $db = getDB();
    
    $stats = [];
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM products");
    $stats['total_products'] = $stmt->fetch()['total'];
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM orders");
    $stats['total_orders'] = $stmt->fetch()['total'];
    
    $stmt = $db->query("SELECT COALESCE(SUM(total), 0) as revenue FROM orders");
    $stats['total_revenue'] = $stmt->fetch()['revenue'];
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM users");
    $stats['total_users'] = $stmt->fetch()['total'];
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM messages");
    $stats['total_messages'] = $stmt->fetch()['total'];
    
    return $stats;
}

function getAllUsers() {
    $db = getDB();
    $stmt = $db->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

function generateSlug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

function handleImageUpload($file) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error occurred.'];
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: JPG, PNG, GIF, WebP, SVG.'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File too large. Maximum size: 5MB.'];
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('product_') . '.' . $ext;
    $uploadDir = __DIR__ . '/../assets/images/';
    $destination = $uploadDir . $filename;
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Failed to save uploaded file.'];
}
