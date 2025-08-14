<?php
// Disable error display
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Set JSON header
header('Content-Type: application/json');

try {
    require_once '../config/database.php';

    // Get form data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $items = $_POST['orderItems'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $deliveryDate = $_POST['deliveryDate'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $orderType = $_POST['orderType'] ?? 'delivery';
    $address = $_POST['address'] ?? '';
    $paymentMode = $_POST['paymentMode'] ?? 'cash';
    $paymentDetails = $_POST['paymentDetails'] ?? '';

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($items) || empty($deliveryDate)) {
        throw new Exception('All required fields must be filled out');
    }

    // Validate quantities
    foreach ($items as $itemId) {
        if (!isset($quantities[$itemId]) || !is_numeric($quantities[$itemId]) || $quantities[$itemId] < 1) {
            throw new Exception('Invalid quantity for one or more items');
        }
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address');
    }

    // Validate phone number (basic validation)
    if (!preg_match('/^[0-9+\-\s()]{10,}$/', $phone)) {
        throw new Exception('Invalid phone number');
    }

    // Validate delivery date
    $deliveryDateTime = strtotime($deliveryDate);
    if ($deliveryDateTime < time()) {
        throw new Exception('Delivery date must be in the future');
    }

    // Validate order type and address
    if ($orderType === 'delivery' && empty($address)) {
        throw new Exception('Delivery address is required for delivery orders');
    }

    // Validate payment mode
    if (!in_array($paymentMode, ['cash', 'gcash', 'bank_transfer'])) {
        throw new Exception('Invalid payment mode');
    }

    // Validate payment details for non-cash payments
    if ($paymentMode !== 'cash' && empty($paymentDetails)) {
        throw new Exception('Payment details are required for GCash and Bank Transfer payments');
    }

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Insert order
        $query = "INSERT INTO orders (customer_name, customer_email, customer_phone, delivery_date, notes, order_type, delivery_address, payment_mode, payment_details) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'sssssssss', $name, $email, $phone, $deliveryDate, $notes, $orderType, $address, $paymentMode, $paymentDetails);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Error creating order: ' . mysqli_error($conn));
        }
        
        $orderId = mysqli_insert_id($conn);
        
        // Insert order items with quantities
        $query = "INSERT INTO order_items (order_id, menu_item_id, quantity) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        
        foreach ($items as $itemId) {
            mysqli_stmt_bind_param($stmt, 'iii', $orderId, $itemId, $quantities[$itemId]);
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception('Error adding order items: ' . mysqli_error($conn));
            }
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        // Send confirmation email
        $to = $email;
        $subject = "Order Confirmation - Tastelee";
        $message = "Dear " . $name . ",\n\n";
        $message .= "Thank you for your order!\n\n";
        $message .= "Order Details:\n";
        $message .= "Order ID: #" . $orderId . "\n";
        $message .= "Delivery/Pickup Date: " . $deliveryDate . "\n";
        $message .= "Order Type: " . ucfirst($orderType) . "\n";
        if ($orderType === 'delivery') {
            $message .= "Delivery Address: " . $address . "\n";
        }
        $message .= "\nPayment Mode: " . ucfirst(str_replace('_', ' ', $paymentMode)) . "\n";
        
        // Get order items details
        $items_query = "SELECT mi.name, mi.price, oi.quantity 
                       FROM order_items oi 
                       JOIN menu_items mi ON oi.menu_item_id = mi.id 
                       WHERE oi.order_id = ?";
        $items_stmt = mysqli_prepare($conn, $items_query);
        mysqli_stmt_bind_param($items_stmt, 'i', $orderId);
        mysqli_stmt_execute($items_stmt);
        $items_result = mysqli_stmt_get_result($items_stmt);
        
        $message .= "\nOrdered Items:\n";
        $total = 0;
        while ($item = mysqli_fetch_assoc($items_result)) {
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            $message .= $item['name'] . " x " . $item['quantity'] . " - ₱" . number_format($subtotal, 2) . "\n";
        }
        $message .= "\nTotal Amount: ₱" . number_format($total, 2) . "\n\n";
        
        $message .= "We will contact you shortly to confirm your order.\n\n";
        $message .= "Best regards,\nTastelee Team";
        
        $headers = "From: tastelee.ph@gmail.com\r\n";
        $headers .= "Reply-To: tastelee.ph@gmail.com\r\n";
        
        mail($to, $subject, $message, $headers);
        
        echo json_encode(['success' => true, 'message' => 'Order placed successfully']);
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        throw $e;
    }

    // Send notification to admin
    $adminEmail = "tastelee.ph@gmail.com";
    $adminSubject = "New Order Received - #$orderId";
    $adminMessage = "A new order has been received:\n\n";
    $adminMessage .= "Order Number: $orderId\n";
    $adminMessage .= "Customer: $name\n";
    $adminMessage .= "Email: $email\n";
    $adminMessage .= "Phone: $phone\n";
    $adminMessage .= "Order Type: " . ucfirst($orderType) . "\n";
    if ($orderType === 'delivery') {
        $adminMessage .= "Delivery Address: $address\n";
    }
    $adminMessage .= "Payment Mode: " . ucfirst(str_replace('_', ' ', $paymentMode)) . "\n";
    if ($paymentMode !== 'cash') {
        $adminMessage .= "Payment Details: $paymentDetails\n";
    }
    $adminMessage .= "Delivery/Pickup Date: " . date('F j, Y g:i A', strtotime($deliveryDate)) . "\n";
    $adminMessage .= "Notes: $notes\n";
    
    mail($adminEmail, $adminSubject, $adminMessage, $headers);

} catch (Exception $e) {
    if (isset($conn)) {
        mysqli_rollback($conn);
    }
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} catch (Error $e) {
    if (isset($conn)) {
        mysqli_rollback($conn);
    }
    echo json_encode(['success' => false, 'error' => 'An unexpected error occurred']);
}
?> 