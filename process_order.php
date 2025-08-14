<?php
require_once 'config/database.php';

// Set header to return JSON
header('Content-Type: application/json');

try {
    // Validate required fields
    $required_fields = ['name', 'email', 'phone', 'deliveryDate', 'orderType', 'paymentMode', 'items'];
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // Start transaction
    mysqli_begin_transaction($conn);

    // Insert order
    $order_query = "INSERT INTO orders (customer_name, customer_email, customer_phone, delivery_date, order_type, 
                                      delivery_address, payment_mode, payment_details, total_amount, status) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = mysqli_prepare($conn, $order_query);
    if (!$stmt) {
        throw new Exception("Database error: " . mysqli_error($conn));
    }

    $delivery_address = $_POST['orderType'] === 'delivery' ? $_POST['address'] : null;
    $payment_details = $_POST['paymentMode'] !== 'cash' ? $_POST['paymentDetails'] : null;
    
    mysqli_stmt_bind_param($stmt, 'ssssssssd', 
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['deliveryDate'],
        $_POST['orderType'],
        $delivery_address,
        $_POST['paymentMode'],
        $payment_details,
        $_POST['total_amount']
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error creating order: " . mysqli_error($conn));
    }

    $order_id = mysqli_insert_id($conn);

    // Insert order items
    $items = json_decode($_POST['items'], true);
    if (!$items) {
        throw new Exception("Invalid items data");
    }

    // Get menu item prices
    $menu_items_query = "SELECT id, price FROM menu_items WHERE id IN (" . implode(',', array_column($items, 'id')) . ")";
    $menu_items_result = mysqli_query($conn, $menu_items_query);
    $menu_prices = [];
    while ($row = mysqli_fetch_assoc($menu_items_result)) {
        $menu_prices[$row['id']] = $row['price'];
    }

    $item_query = "INSERT INTO order_items (order_id, menu_item_id, quantity) VALUES (?, ?, ?)";
    $item_stmt = mysqli_prepare($conn, $item_query);
    if (!$item_stmt) {
        throw new Exception("Database error: " . mysqli_error($conn));
    }

    foreach ($items as $item) {
        if (!isset($menu_prices[$item['id']])) {
            throw new Exception("Invalid menu item ID: " . $item['id']);
        }
        
        mysqli_stmt_bind_param($item_stmt, 'iii', 
            $order_id,
            $item['id'],
            $item['quantity']
        );
        if (!mysqli_stmt_execute($item_stmt)) {
            throw new Exception("Error adding order item: " . mysqli_error($conn));
        }
    }

    // Commit transaction
    mysqli_commit($conn);

    // Send success response
    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully',
        'order_id' => $order_id
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    if (isset($conn)) {
        mysqli_rollback($conn);
    }

    // Send error response
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

// Close database connection
if (isset($conn)) {
    mysqli_close($conn);
} 