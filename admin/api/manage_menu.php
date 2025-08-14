<?php
session_start();
require_once '../../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add':
            $name = $_POST['name'] ?? '';
            $category = $_POST['category'] ?? '';
            $price = $_POST['price'] ?? '';
            $description = $_POST['description'] ?? '';
            $imageUrl = $_POST['imageUrl'] ?? '';

            if (empty($name) || empty($category) || empty($price)) {
                throw new Exception('Missing required fields');
            }

            $query = "INSERT INTO menu_items (name, category, price, description, image_url) 
                     VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, 'ssdss', $name, $category, $price, $description, $imageUrl);
            mysqli_stmt_execute($stmt);
            break;

        case 'edit':
            $id = $_POST['id'] ?? '';
            $name = $_POST['name'] ?? '';
            $category = $_POST['category'] ?? '';
            $price = $_POST['price'] ?? '';
            $description = $_POST['description'] ?? '';
            $imageUrl = $_POST['imageUrl'] ?? '';
            $isAvailable = $_POST['isAvailable'] ?? 1;

            if (empty($id) || empty($name) || empty($category) || empty($price)) {
                throw new Exception('Missing required fields');
            }

            $query = "UPDATE menu_items 
                     SET name = ?, category = ?, price = ?, description = ?, image_url = ?, is_available = ? 
                     WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, 'ssdssii', $name, $category, $price, $description, $imageUrl, $isAvailable, $id);
            mysqli_stmt_execute($stmt);
            break;

        case 'delete':
            $id = $_POST['id'] ?? '';
            
            if (empty($id)) {
                throw new Exception('Missing item ID');
            }

            // Check if item is in any active orders
            $query = "SELECT COUNT(*) as count FROM order_items oi 
                     JOIN orders o ON oi.order_id = o.id 
                     WHERE oi.menu_item_id = ? AND o.status IN ('pending', 'confirmed', 'preparing')";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);

            if ($row['count'] > 0) {
                throw new Exception('Cannot delete item that is part of active orders');
            }

            // Delete the item
            $query = "DELETE FROM menu_items WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            break;

        default:
            throw new Exception('Invalid action');
    }

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?> 