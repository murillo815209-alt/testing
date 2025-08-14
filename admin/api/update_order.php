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
    $orderId = $_POST['orderId'] ?? '';
    $status = $_POST['status'] ?? '';

    if (empty($orderId) || empty($status)) {
        throw new Exception('Missing required parameters');
    }

    // Update order status
    $query = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'si', $status, $orderId);
    mysqli_stmt_execute($stmt);

    // Get order details for email
    $query = "SELECT * FROM orders WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $orderId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $order = mysqli_fetch_assoc($result);

    // Send email notification
    $to = $order['customer_email'];
    $subject = "Order Status Update - Tastelee";
    $message = "Dear " . $order['customer_name'] . ",\n\n";
    $message .= "Your order #" . $orderId . " status has been updated to: " . $status . "\n\n";
    $message .= "Best regards,\nTastelee Team";
    
    $headers = "From: tastelee.ph@gmail.com\r\n";
    $headers .= "Reply-To: tastelee.ph@gmail.com\r\n";
    
    mail($to, $subject, $message, $headers);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?> 