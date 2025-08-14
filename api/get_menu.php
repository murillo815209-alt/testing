<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $query = "SELECT * FROM menu_items WHERE is_available = 1 ORDER BY category, name";
    $result = mysqli_query($conn, $query);
    
    $items = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = array(
            'id' => $row['id'],
            'name' => $row['name'],
            'description' => $row['description'],
            'price' => $row['price'],
            'image' => $row['image_url'],
            'category' => $row['category']
        );
    }
    
    echo json_encode(['success' => true, 'items' => $items]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?> 