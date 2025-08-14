<?php
require_once '../config/database.php';

// Create directories if they don't exist
$directories = [
    'photos/cakes',
    'photos/pastries',
    'photos/pasta',
    'photos/gallery'
];

foreach ($directories as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
}

// Copy and rename existing photos
$photo_mappings = [
    'product1.jpg' => 'photos/cakes/chocolate-cake.jpg',
    'product2.jpg' => 'photos/cakes/red-velvet-cake.jpg',
    'pic1.png' => 'photos/gallery/gallery1.jpg',
    'pic2.jpg' => 'photos/gallery/gallery2.jpg',
    'pic3.jpg' => 'photos/gallery/gallery3.jpg',
    'drinks1.jpg' => 'photos/pastries/tiramisu.jpg',
    'drinks2.jpg' => 'photos/pastries/cheesecake.jpg',
    'drinks3.jpg' => 'photos/pastries/chocolate-mousse.jpg',
    'drinks4.jpg' => 'photos/pastries/fruit-tart.jpg',
    'drinks5.jpg' => 'photos/pastries/eclair.jpg',
    'drinks6.jpg' => 'photos/pastries/macarons.jpg'
];

foreach ($photo_mappings as $source => $destination) {
    if (file_exists('photos/' . $source)) {
        copy('photos/' . $source, $destination);
    }
}

// Update menu items with image paths
$menu_items = [
    [
        'name' => 'Chocolate Cake',
        'image' => 'photos/cakes/chocolate-cake.jpg',
        'category' => 'Cakes'
    ],
    [
        'name' => 'Red Velvet Cake',
        'image' => 'photos/cakes/red-velvet-cake.jpg',
        'category' => 'Cakes'
    ],
    [
        'name' => 'Tiramisu',
        'image' => 'photos/pastries/tiramisu.jpg',
        'category' => 'Pastries'
    ],
    [
        'name' => 'Cheesecake',
        'image' => 'photos/pastries/cheesecake.jpg',
        'category' => 'Pastries'
    ],
    [
        'name' => 'Chocolate Mousse',
        'image' => 'photos/pastries/chocolate-mousse.jpg',
        'category' => 'Pastries'
    ],
    [
        'name' => 'Fruit Tart',
        'image' => 'photos/pastries/fruit-tart.jpg',
        'category' => 'Pastries'
    ],
    [
        'name' => 'Éclair',
        'image' => 'photos/pastries/eclair.jpg',
        'category' => 'Pastries'
    ],
    [
        'name' => 'Macarons',
        'image' => 'photos/pastries/macarons.jpg',
        'category' => 'Pastries'
    ]
];

// Update menu items in database
foreach ($menu_items as $item) {
    $query = "UPDATE menu_items SET image_url = ? WHERE name = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $item['image'], $item['name']);
    mysqli_stmt_execute($stmt);
}

echo "Photos have been organized and database updated successfully!";
?> 