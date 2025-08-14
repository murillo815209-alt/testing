<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = $_POST['name'];
                $category = $_POST['category'];
                $price = $_POST['price'];
                $description = $_POST['description'];
                $image = $_FILES['image'];
                
                // Handle image upload
                $target_dir = "../photos/menuphotos/";
                $imageFileType = strtolower(pathinfo($image["name"], PATHINFO_EXTENSION));
                $target_file = $target_dir . basename($image["name"]);
                
                // Check if image file is a actual image or fake image
                $check = getimagesize($image["tmp_name"]);
                if($check === false) {
                    $error = "File is not an image.";
                } else {
                    // Check file size
                    if ($image["size"] > 5000000) {
                        $error = "Sorry, your file is too large.";
                    } else {
                        // Allow certain file formats
                        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
                            $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                        } else {
                            if (move_uploaded_file($image["tmp_name"], $target_file)) {
                                $image_path = "photos/menuphotos/" . basename($image["name"]);
                                
                                // Insert into database
                                $query = "INSERT INTO menu_items (name, category, price, description, image_path) VALUES (?, ?, ?, ?, ?)";
                                $stmt = mysqli_prepare($conn, $query);
                                mysqli_stmt_bind_param($stmt, 'ssdss', $name, $category, $price, $description, $image_path);
                                mysqli_stmt_execute($stmt);
                                
                                $success = "Menu item added successfully.";
                            } else {
                                $error = "Sorry, there was an error uploading your file.";
                            }
                        }
                    }
                }
                break;
                
            case 'edit':
                $id = $_POST['id'];
                $name = $_POST['name'];
                $category = $_POST['category'];
                $price = $_POST['price'];
                $description = $_POST['description'];
                
                // Handle image upload if new image is provided
                if (!empty($_FILES['image']['name'])) {
                    $image = $_FILES['image'];
                    $target_dir = "../photos/menuphotos/";
                    $imageFileType = strtolower(pathinfo($image["name"], PATHINFO_EXTENSION));
                    $target_file = $target_dir . basename($image["name"]);
                    
                    if (move_uploaded_file($image["tmp_name"], $target_file)) {
                        $image_path = "photos/menuphotos/" . basename($image["name"]);
                        $query = "UPDATE menu_items SET name=?, category=?, price=?, description=?, image_path=? WHERE id=?";
                        $stmt = mysqli_prepare($conn, $query);
                        mysqli_stmt_bind_param($stmt, 'ssdssi', $name, $category, $price, $description, $image_path, $id);
                    }
                } else {
                    $query = "UPDATE menu_items SET name=?, category=?, price=?, description=? WHERE id=?";
                    $stmt = mysqli_prepare($conn, $query);
                    mysqli_stmt_bind_param($stmt, 'ssdsi', $name, $category, $price, $description, $id);
                }
                
                mysqli_stmt_execute($stmt);
                $success = "Menu item updated successfully.";
                break;
                
            case 'delete':
                $id = $_POST['id'];
                
                // Check if item is part of any active orders
                $check_query = "SELECT COUNT(*) as count FROM order_items WHERE menu_item_id = ?";
                $check_stmt = mysqli_prepare($conn, $check_query);
                mysqli_stmt_bind_param($check_stmt, 'i', $id);
                mysqli_stmt_execute($check_stmt);
                $result = mysqli_stmt_get_result($check_stmt);
                $row = mysqli_fetch_assoc($result);
                
                if ($row['count'] > 0) {
                    $error = "Cannot delete this item as it is part of active orders.";
                } else {
                    $query = "DELETE FROM menu_items WHERE id = ?";
                    $stmt = mysqli_prepare($conn, $query);
                    mysqli_stmt_bind_param($stmt, 'i', $id);
                    mysqli_stmt_execute($stmt);
                    $success = "Menu item deleted successfully.";
                }
                break;
        }
    }
}

// Get all menu items
$query = "SELECT * FROM menu_items ORDER BY category, name";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management - Tastelee Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            background-color: #f8f9fa;
        }
        .sidebar-sticky {
            position: relative;
            top: 0;
            height: calc(100vh - 48px);
            padding-top: .5rem;
            overflow-x: hidden;
            overflow-y: auto;
        }
        .navbar-brand {
            padding-top: .75rem;
            padding-bottom: .75rem;
        }
        .nav-link {
            color: #333;
            padding: .5rem 1rem;
        }
        .nav-link:hover {
            color: #FF6B6B;
        }
        .nav-link.active {
            color: #FF6B6B;
            font-weight: 500;
        }
        .card {
            border: none;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .menu-item-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        .menu-item-image.bg-light {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }
        .category-header {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .main-content {
            margin-left: 240px;
            padding: 20px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">
            <img src="../photos/logo.png" alt="Tastelee Logo" height="30" class="me-2">
            Tastelee Admin
        </a>
        <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="w-100"></div>
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <a class="nav-link px-3" href="logout.php">Sign out</a>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="sidebar-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-home me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="orders.php">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="menu.php">
                                <i class="fas fa-utensils me-2"></i>
                                Menu Items
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="messages.php">
                                <i class="fas fa-envelope me-2"></i>
                                Messages
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Menu Management</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
                        <i class="fas fa-plus me-2"></i>Add New Item
                    </button>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $current_category = '';
                                    while ($row = mysqli_fetch_assoc($result)): 
                                        if ($current_category !== $row['category']) {
                                            $current_category = $row['category'];
                                            echo '<tr class="category-header"><td colspan="6">' . ucfirst($current_category) . '</td></tr>';
                                        }
                                    ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($row['image_path']) && file_exists("../" . $row['image_path'])): ?>
                                                <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" 
                                                     alt="<?php echo htmlspecialchars($row['name']); ?>" 
                                                     class="menu-item-image">
                                            <?php else: ?>
                                                <div class="menu-item-image bg-light d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-utensils fa-2x text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                                        <td>₱<?php echo number_format($row['price'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editItemModal<?php echo $row['id']; ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteItemModal<?php echo $row['id']; ?>">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Edit Item Modal -->
                                    <div class="modal fade" id="editItemModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Menu Item</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="" method="POST" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="action" value="edit">
                                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                        <div class="mb-3">
                                                            <label for="editName<?php echo $row['id']; ?>" class="form-label">Name</label>
                                                            <input type="text" class="form-control" id="editName<?php echo $row['id']; ?>" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="editCategory<?php echo $row['id']; ?>" class="form-label">Category</label>
                                                            <select class="form-select" id="editCategory<?php echo $row['id']; ?>" name="category" required>
                                                                <option value="bars_cookies" <?php echo $row['category'] === 'bars_cookies' ? 'selected' : ''; ?>>Bars & Cookies</option>
                                                                <option value="cakes" <?php echo $row['category'] === 'cakes' ? 'selected' : ''; ?>>Cakes</option>
                                                                <option value="pasta" <?php echo $row['category'] === 'pasta' ? 'selected' : ''; ?>>Pasta</option>
                                                                <option value="sandwich" <?php echo $row['category'] === 'sandwich' ? 'selected' : ''; ?>>Sandwich</option>
                                                                <option value="customized_cakes" <?php echo $row['category'] === 'customized_cakes' ? 'selected' : ''; ?>>Customized Cakes</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="editPrice<?php echo $row['id']; ?>" class="form-label">Price</label>
                                                            <input type="number" class="form-control" id="editPrice<?php echo $row['id']; ?>" name="price" value="<?php echo $row['price']; ?>" step="0.01" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="editDescription<?php echo $row['id']; ?>" class="form-label">Description</label>
                                                            <textarea class="form-control" id="editDescription<?php echo $row['id']; ?>" name="description" rows="3" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="editImage<?php echo $row['id']; ?>" class="form-label">Image (leave empty to keep current)</label>
                                                            <input type="file" class="form-control" id="editImage<?php echo $row['id']; ?>" name="image" accept="image/*">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Delete Item Modal -->
                                    <div class="modal fade" id="deleteItemModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Delete Menu Item</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete "<?php echo htmlspecialchars($row['name']); ?>"?</p>
                                                    <p class="text-danger">This action cannot be undone.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <form action="" method="POST">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Item Modal -->
    <div class="modal fade" id="addItemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Menu Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="bars_cookies">Bars & Cookies</option>
                                <option value="cakes">Cakes</option>
                                <option value="pasta">Pasta</option>
                                <option value="sandwich">Sandwich</option>
                                <option value="customized_cakes">Customized Cakes</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 