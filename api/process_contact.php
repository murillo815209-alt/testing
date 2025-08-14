<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once '../config/database.php';

try {
    // Get form data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        throw new Exception('All fields must be filled out');
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }

    // Check database connection
    if (!$conn) {
        throw new Exception('Database connection failed: ' . mysqli_connect_error());
    }

    // Check if table exists
    $tableExists = mysqli_query($conn, "SHOW TABLES LIKE 'contact_messages'");
    if (mysqli_num_rows($tableExists) == 0) {
        // Create table if it doesn't exist
        $createTableQuery = "CREATE TABLE contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            message TEXT NOT NULL,
            status VARCHAR(20) DEFAULT 'unread',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        if (!mysqli_query($conn, $createTableQuery)) {
            throw new Exception('Error creating table: ' . mysqli_error($conn));
        }
    } else {
        // Check if phone column exists
        $columns = mysqli_query($conn, "SHOW COLUMNS FROM contact_messages LIKE 'phone'");
        if (mysqli_num_rows($columns) == 0) {
            // Add phone column if it doesn't exist
            $alterTableQuery = "ALTER TABLE contact_messages ADD COLUMN phone VARCHAR(20) NOT NULL AFTER email";
            if (!mysqli_query($conn, $alterTableQuery)) {
                throw new Exception('Error adding phone column: ' . mysqli_error($conn));
            }
        }
    }

    // Insert contact message
    $query = "INSERT INTO contact_messages (name, email, phone, message, status) VALUES (?, ?, ?, ?, 'unread')";
    $stmt = mysqli_prepare($conn, $query);
    
    if (!$stmt) {
        throw new Exception('Error preparing statement: ' . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $phone, $message);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Error executing statement: ' . mysqli_stmt_error($stmt));
    }

    // Send notification email to admin
    $to = "tastelee.ph@gmail.com";
    $subject = "New Contact Message - Tastelee";
    $adminMessage = "New contact message received:\n\n";
    $adminMessage .= "Name: $name\n";
    $adminMessage .= "Email: $email\n";
    $adminMessage .= "Phone: $phone\n";
    $adminMessage .= "Message:\n$message";
    
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    
    if (!mail($to, $subject, $adminMessage, $headers)) {
        // Log email error but don't throw exception
        error_log("Failed to send admin notification email to: $to");
    }

    // Send confirmation email to customer
    $customerSubject = "Thank you for contacting Tastelee";
    $customerMessage = "Dear $name,\n\n";
    $customerMessage .= "Thank you for contacting us. We have received your message and will get back to you shortly.\n\n";
    $customerMessage .= "Best regards,\nTastelee Team";
    
    $headers = "From: tastelee.ph@gmail.com\r\n";
    $headers .= "Reply-To: tastelee.ph@gmail.com\r\n";
    
    if (!mail($email, $customerSubject, $customerMessage, $headers)) {
        // Log email error but don't throw exception
        error_log("Failed to send customer confirmation email to: $email");
    }

    echo json_encode(['success' => true]);
    exit;
} catch (Exception $e) {
    error_log("Contact form error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    exit;
} finally {
    if (isset($stmt)) {
        mysqli_stmt_close($stmt);
    }
    if (isset($conn)) {
        mysqli_close($conn);
    }
}
?> 