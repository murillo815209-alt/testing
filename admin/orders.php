<?php
session_start();
require_once '../config/database.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Check if tables exist
$tables_query = "SELECT COUNT(*) as count FROM information_schema.tables 
                WHERE table_schema = 'tastelee_db' 
                AND table_name IN ('orders', 'order_items')";
$tables_result = mysqli_query($conn, $tables_query);
$tables_data = mysqli_fetch_assoc($tables_result);

if ($tables_data['count'] < 2) {
    die("Required tables are missing. Please set up the database properly.");
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['orderId']) && isset($_POST['status'])) {
    $orderId = $_POST['orderId'];
    $status = $_POST['status'];
    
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
    
    header('Location: orders.php?success=1');
    exit;
}

// Get filter parameters
$status = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

// Simple direct query
$query = "SELECT * FROM orders";
$where_conditions = [];

if ($status !== 'all') {
    $where_conditions[] = "status = '" . mysqli_real_escape_string($conn, $status) . "'";
}

if ($search) {
    $search_escaped = mysqli_real_escape_string($conn, $search);
    $where_conditions[] = "(customer_name LIKE '%$search_escaped%' 
                          OR customer_email LIKE '%$search_escaped%' 
                          OR customer_phone LIKE '%$search_escaped%')";
}

if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(" AND ", $where_conditions);
}

$query .= " ORDER BY created_at DESC";

// Execute query directly
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Debug information
echo "<!-- Debug: Found " . mysqli_num_rows($result) . " orders -->";

// Add error checking for the loop
if (mysqli_num_rows($result) == 0) {
    echo "<tr><td colspan='7' class='text-center'>No orders found</td></tr>";
}

// Function to get order total
function getOrderTotal($conn, $orderId) {
    $total_query = "SELECT SUM(mi.price * oi.quantity) as total
                    FROM order_items oi 
                    JOIN menu_items mi ON oi.menu_item_id = mi.id 
                    WHERE oi.order_id = ?";
    $total_stmt = mysqli_prepare($conn, $total_query);
    mysqli_stmt_bind_param($total_stmt, 'i', $orderId);
    mysqli_stmt_execute($total_stmt);
    $total_result = mysqli_stmt_get_result($total_stmt);
    $total_row = mysqli_fetch_assoc($total_result);
    return $total_row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Tastelee Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- jQuery first -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            background-color: #f8f9fa;
            width: 250px;
            transition: all 0.3s ease-in-out;
        }

        /* Main Content Styles */
        main {
            margin-left: 250px;
            padding: 2rem;
            transition: margin-left 0.3s ease-in-out;
        }

        /* Navbar Styles */
        .navbar {
            padding: 0.5rem 1rem;
            position: fixed;
            width: 100%;
            z-index: 1000;
        }

        .navbar-brand {
            padding: 0.75rem 1rem;
            font-size: 1.1rem;
            white-space: nowrap;
        }

        /* Navigation Links */
        .nav-link {
            color: #333;
            padding: 0.8rem 1rem;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #FF6B6B;
            background-color: rgba(255, 107, 107, 0.1);
        }

        .nav-link.active {
            color: #FF6B6B;
            font-weight: 500;
            background-color: rgba(255, 107, 107, 0.1);
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Card and Table Styles */
        .card {
            border: none;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        /* Button Groups */
        .btn-group {
            flex-wrap: wrap;
            gap: 0.25rem;
        }

        .btn-group .btn {
            margin: 0.25rem 0;
        }

        /* Status Badge */
        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 500;
            font-size: 0.85rem;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 100%;
                max-width: 250px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            main {
                margin-left: 0;
                padding: 1rem;
                margin-top: 60px;
            }

            .navbar-brand {
                font-size: 1rem;
                max-width: 200px;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .card-body {
                padding: 1rem;
            }

            .table td {
                min-width: 100px;
            }

            .btn-group {
                display: flex;
                flex-direction: column;
                width: 100%;
            }

            .btn-group .btn {
                width: 100%;
                margin: 0.25rem 0;
                border-radius: 0.25rem !important;
            }

            /* Responsive table cells */
            .table-responsive table td {
                white-space: normal;
                word-wrap: break-word;
            }

            /* Stack customer info on mobile */
            .customer-info {
                display: flex;
                flex-direction: column;
                gap: 0.25rem;
            }

            /* Adjust modal content for mobile */
            .modal-dialog {
                margin: 0.5rem;
            }

            .modal-body {
                padding: 1rem;
            }
        }

        /* Print Styles */
        @media print {
            .sidebar, .navbar, .btn-group, .modal-footer, .no-print {
                display: none !important;
            }
            .receipt-content {
                padding: 20px;
            }
            body * {
                visibility: hidden;
            }
            #receiptContent * {
                visibility: visible;
            }
            #receiptContent {
                position: absolute;
                left: 0;
                top: 0;
            }
            main {
                margin-left: 0;
            }
        }

        /* Table Styles */
        .table {
            width: 100%;
            margin-bottom: 1rem;
            vertical-align: top;
            border-color: #dee2e6;
        }

        .table > :not(caption) > * > * {
            padding: 0.75rem;
            vertical-align: middle;
        }

        .table th {
            font-weight: 500;
            background-color: #f8f9fa;
            white-space: nowrap;
        }

        /* Action Buttons Styling */
        .action-buttons {
            display: flex;
            gap: 4px;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: flex-start;
            min-width: 200px;
        }

        .action-buttons .btn {
            padding: 4px 8px;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            min-width: 60px;
        }

        .action-buttons .btn i {
            margin-right: 4px;
            font-size: 0.875rem;
        }

        /* Status Badge Styling */
        .status-badge {
            padding: 6px 10px;
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: capitalize;
            min-width: 90px;
            text-align: center;
            display: inline-block;
        }

        .status-badge.bg-warning { background-color: #ffc107 !important; color: #000; }
        .status-badge.bg-success { background-color: #28a745 !important; color: #fff; }
        .status-badge.bg-info { background-color: #17a2b8 !important; color: #fff; }
        .status-badge.bg-primary { background-color: #007bff !important; color: #fff; }
        .status-badge.bg-danger { background-color: #dc3545 !important; color: #fff; }

        /* Customer Info Styling */
        .customer-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .customer-info .name {
            font-weight: 500;
        }

        .customer-info .details {
            font-size: 0.875rem;
            color: #6c757d;
        }

        /* Modal Styles */
        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .modal-footer {
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }

        @media (max-width: 768px) {
            .action-buttons {
                min-width: auto;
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
        <button class="navbar-toggler border-0" type="button" id="sidebarToggle">
            <span class="navbar-toggler-icon"></span>
        </button>
    </header>

    <div class="container-fluid">
        <div class="row">
            <nav id="sidebar" class="sidebar collapse d-md-block">
                <div class="sidebar-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-home me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="orders.php">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="menu.php">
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

            <main class="col px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Orders</h1>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">Order status updated successfully!</div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>All</option>
                                    <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $status === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="preparing" <?php echo $status === 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                                    <option value="ready" <?php echo $status === 'ready' ? 'selected' : ''; ?>>Ready</option>
                                    <option value="delivered" <?php echo $status === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name, email, or phone">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <?php
                        // Debug information
                        $debug_query = "SELECT * FROM orders";
                        $debug_result = mysqli_query($conn, $debug_query);
                        echo "<!-- Debug: Found " . mysqli_num_rows($debug_result) . " total orders -->";
                        ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Type</th>
                                        <th>Payment Mode</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Reset the result pointer
                                    mysqli_data_seek($result, 0);
                                    
                                    if (mysqli_num_rows($result) == 0) {
                                        echo "<tr><td colspan='7' class='text-center'>No orders found</td></tr>";
                                    } else {
                                        while ($row = mysqli_fetch_assoc($result)):
                                            $order_date = date('M d, Y h:i A', strtotime($row['created_at']));
                                    ?>
                                        <tr>
                                            <td>#<?php echo $row['id']; ?></td>
                                            <td>
                                                <div class="customer-info">
                                                    <span class="name"><?php echo htmlspecialchars($row['customer_name']); ?></span>
                                                    <span class="details"><?php echo htmlspecialchars($row['customer_email']); ?></span>
                                                    <span class="details"><?php echo htmlspecialchars($row['customer_phone']); ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <?php echo ucfirst($row['order_type']); ?>
                                                <?php if ($row['order_type'] === 'delivery'): ?>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars($row['delivery_address']); ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $paymentMode = ucfirst(str_replace('_', ' ', $row['payment_mode']));
                                                echo $paymentMode;
                                                if ($row['payment_mode'] !== 'cash' && !empty($row['payment_details'])) {
                                                    echo '<br><small class="text-muted">' . htmlspecialchars($row['payment_details']) . '</small>';
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo $order_date; ?></td>
                                            <td>
                                                <span class="status-badge bg-<?php 
                                                    echo match($row['status']) {
                                                        'pending' => 'warning',
                                                        'confirmed' => 'info',
                                                        'preparing' => 'primary',
                                                        'ready' => 'success',
                                                        'delivered' => 'success',
                                                        'cancelled' => 'danger',
                                                        default => 'secondary'
                                                    };
                                                ?>">
                                                    <?php echo ucfirst($row['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewOrderModal<?php echo $row['id']; ?>">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#updateStatusModal<?php echo $row['id']; ?>">
                                                        <i class="fas fa-edit"></i> Update
                                                    </button>
                                                    <button type="button" class="btn btn-success" onclick="printReceipt(<?php echo $row['id']; ?>)">
                                                        <i class="fas fa-print"></i> Print
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php
                // Reset the result pointer again for modals
                mysqli_data_seek($result, 0);
                while ($row = mysqli_fetch_assoc($result)):
                    $order_date = date('M d, Y h:i A', strtotime($row['created_at']));
                ?>
                <!-- View Order Modal -->
                <div class="modal fade" id="viewOrderModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="viewOrderModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Order #<?php echo $row['id']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Order details -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Customer Information</h6>
                                        <p><strong>Name:</strong> <span class="customer-name"><?php echo htmlspecialchars($row['customer_name']); ?></span></p>
                                        <p><strong>Email:</strong> <span class="customer-email"><?php echo htmlspecialchars($row['customer_email']); ?></span></p>
                                        <p><strong>Phone:</strong> <span class="customer-phone"><?php echo htmlspecialchars($row['customer_phone']); ?></span></p>
                                        <p><strong>Order Type:</strong> <?php echo ucfirst($row['order_type']); ?></p>
                                        <?php if ($row['order_type'] === 'delivery'): ?>
                                            <p><strong>Address:</strong> <span class="customer-address"><?php echo htmlspecialchars($row['delivery_address']); ?></span></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Payment Information</h6>
                                        <p><strong>Payment Mode:</strong> <span class="payment-method"><?php echo ucfirst(str_replace('_', ' ', $row['payment_mode'])); ?></span></p>
                                        <?php if ($row['payment_mode'] !== 'cash' && !empty($row['payment_details'])): ?>
                                            <p><strong>Payment Details:</strong> <?php echo htmlspecialchars($row['payment_details']); ?></p>
                                        <?php endif; ?>
                                        <p><strong>Order Date:</strong> <?php echo $order_date; ?></p>
                                        <p><strong>Status:</strong> <span class="order-status"><?php echo ucfirst($row['status']); ?></span></p>
                                    </div>
                                </div>
                                <hr>
                                <h6>Order Items</h6>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Item</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody class="order-items-body">
                                            <?php
                                            $items_query = "SELECT oi.*, mi.name, mi.price 
                                                           FROM order_items oi 
                                                           JOIN menu_items mi ON oi.menu_item_id = mi.id 
                                                           WHERE oi.order_id = ?";
                                            $items_stmt = mysqli_prepare($conn, $items_query);
                                            mysqli_stmt_bind_param($items_stmt, 'i', $row['id']);
                                            mysqli_stmt_execute($items_stmt);
                                            $items_result = mysqli_stmt_get_result($items_stmt);
                                            $total = 0;
                                            while ($item = mysqli_fetch_assoc($items_result)):
                                                $subtotal = $item['price'] * $item['quantity'];
                                                $total += $subtotal;
                                            ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                                <td>₱<?php echo number_format($subtotal, 2); ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                                <td><strong class="order-total">₱<?php echo number_format($total, 2); ?></strong></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Update Status Modal -->
                <div class="modal fade" id="updateStatusModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="updateStatusModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Update Order Status</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="orderId" value="<?php echo $row['id']; ?>">
                                    <div class="mb-3">
                                        <label for="status<?php echo $row['id']; ?>" class="form-label">Status</label>
                                        <select class="form-select" id="status<?php echo $row['id']; ?>" name="status">
                                            <option value="pending" <?php echo $row['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $row['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="preparing" <?php echo $row['status'] === 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                                            <option value="ready" <?php echo $row['status'] === 'ready' ? 'selected' : ''; ?>>Ready</option>
                                            <option value="delivered" <?php echo $row['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                            <option value="cancelled" <?php echo $row['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Update Status</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Print Receipt Template -->
                <div id="receiptTemplate<?php echo $row['id']; ?>" style="display: none;">
                    <div class="receipt-content">
                        <div class="text-center mb-4">
                            <img src="../photos/logo.png" alt="Tastelee Logo" style="max-width: 100px; height: auto;">
                        </div>
                        
                        <div class="receipt-details">
                            <p><strong>Order #:</strong> <?php echo $row['id']; ?></p>
                            <p><strong>Date:</strong> <?php echo $order_date; ?></p>
                            <p><strong>Customer:</strong> <?php echo htmlspecialchars($row['customer_name']); ?></p>
                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($row['customer_phone']); ?></p>
                            <?php if ($row['order_type'] === 'delivery'): ?>
                                <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($row['delivery_address']); ?></p>
                            <?php endif; ?>
                            <p><strong>Payment Mode:</strong> <?php echo ucfirst(str_replace('_', ' ', $row['payment_mode'])); ?></p>
                            <?php if ($row['payment_mode'] !== 'cash' && !empty($row['payment_details'])): ?>
                                <p><strong>Payment Details:</strong> <?php echo htmlspecialchars($row['payment_details']); ?></p>
                            <?php endif; ?>
                        </div>

                        <table class="table table-bordered mt-4">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                mysqli_stmt_execute($items_stmt);
                                $items_result = mysqli_stmt_get_result($items_stmt);
                                $print_total = 0;
                                while ($item = mysqli_fetch_assoc($items_result)):
                                    $item_total = $item['price'] * $item['quantity'];
                                    $print_total += $item_total;
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>₱<?php echo number_format($item_total, 2); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>₱<?php echo number_format($print_total, 2); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>

                        <div class="text-center mt-4">
                            <p>Thank you for your order!</p>
                            <p>For inquiries, please contact us at:</p>
                            <p>Email: tastelee.ph@gmail.com</p>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </main>
        </div>
    </div>

    <script>
        function viewOrder(orderId) {
            $.ajax({
                url: 'get_order_details.php?id=' + orderId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Update modal content with order details
                        $('#viewOrderModal' + orderId + ' .customer-name').text(response.order.customer_name);
                        $('#viewOrderModal' + orderId + ' .customer-email').text(response.order.customer_email);
                        $('#viewOrderModal' + orderId + ' .customer-phone').text(response.order.customer_phone);
                        $('#viewOrderModal' + orderId + ' .customer-address').text(response.order.delivery_address);
                        $('#viewOrderModal' + orderId + ' .payment-method').text(response.order.payment_mode);
                        $('#viewOrderModal' + orderId + ' .order-status').text(response.order.status);
                        
                        // Update order items table
                        let itemsHtml = '';
                        let total = 0;
                        response.items.forEach(function(item) {
                            const subtotal = parseFloat(item.price) * parseInt(item.quantity);
                            total += subtotal;
                            itemsHtml += `
                                <tr>
                                    <td>${item.name}</td>
                                    <td>${item.quantity}</td>
                                    <td>₱${parseFloat(item.price).toFixed(2)}</td>
                                    <td>₱${subtotal.toFixed(2)}</td>
                                </tr>
                            `;
                        });
                        $('#viewOrderModal' + orderId + ' .order-items-body').html(itemsHtml);
                        $('#viewOrderModal' + orderId + ' .order-total').text('₱' + total.toFixed(2));
                        
                        // Show the modal
                        $('#viewOrderModal' + orderId).modal('show');
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error fetching order details');
                }
            });
        }

        function updateStatus(orderId) {
            const newStatus = $('#updateStatusModal' + orderId + ' select[name="status"]').val();
            
            $.ajax({
                url: 'update_order_status.php',
                type: 'POST',
                data: {
                    order_id: orderId,
                    status: newStatus
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Close the modal
                        $('#updateStatusModal' + orderId).modal('hide');
                        
                        // Update the status badge in the table
                        const statusCell = $(`#order-${orderId}-status`);
                        statusCell.removeClass('pending processing completed cancelled');
                        statusCell.addClass(newStatus.toLowerCase());
                        statusCell.text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
                        
                        // Show success message
                        alert('Order status updated successfully');
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error updating order status');
                }
            });
        }

        function printReceipt(orderId) {
            $.ajax({
                url: 'get_order_details.php?id=' + orderId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Generate receipt content
                        let receiptContent = `
                            <div class="receipt">
                                <div class="text-center">
                                    <img src="../photos/logo.png" alt="Tastelee Logo" style="max-width: 100px; height: auto;">
                                </div>
                                <div class="text-center">
                                    <p style="margin: 5px 0;">Order #${orderId}</p>
                                    <p style="margin: 5px 0;">${response.order.delivery_date}</p>
                                </div>
                                <hr>
                                <div>
                                    <p style="margin: 3px 0;"><strong>Customer:</strong> ${response.order.customer_name}</p>
                                    <p style="margin: 3px 0;"><strong>Phone:</strong> ${response.order.customer_phone}</p>
                                    <p style="margin: 3px 0;"><strong>Address:</strong> ${response.order.delivery_address}</p>
                                </div>
                                <hr>
                                <table>
                                    <tr>
                                        <th style="text-align: left;">Item</th>
                                        <th style="text-align: center;">Qty</th>
                                        <th style="text-align: right;">Price</th>
                                        <th style="text-align: right;">Total</th>
                                    </tr>
                        `;
                        
                        let total = 0;
                        response.items.forEach(function(item) {
                            const subtotal = parseFloat(item.price) * parseInt(item.quantity);
                            total += subtotal;
                            receiptContent += `
                                <tr>
                                    <td style="text-align: left;">${item.name}</td>
                                    <td style="text-align: center;">${item.quantity}</td>
                                    <td style="text-align: right;">₱${parseFloat(item.price).toFixed(2)}</td>
                                    <td style="text-align: right;">₱${subtotal.toFixed(2)}</td>
                                </tr>
                            `;
                        });
                        
                        receiptContent += `
                                </table>
                                <hr>
                                <div style="text-align: right;">
                                    <p style="margin: 3px 0;"><strong>Total:</strong> ₱${total.toFixed(2)}</p>
                                    <p style="margin: 3px 0;"><strong>Payment:</strong> ${response.order.payment_mode}</p>
                                </div>
                                <hr>
                                <div class="text-center">
                                    <p style="margin: 3px 0;">Thank you for your order!</p>
                                    <p style="margin: 3px 0;">For inquiries:</p>
                                    <p style="margin: 3px 0;">tastelee.ph@gmail.com</p>
                                </div>
                            </div>
                        `;
                        
                        // Create a new window and print
                        const printWindow = window.open('', '_blank');
                        printWindow.document.write(`
                            <html>
                                <head>
                                    <title>Order Receipt #${orderId}</title>
                                    <style>
                                        @page {
                                            size: 80mm 297mm;
                                            margin: 0;
                                        }
                                        body { 
                                            font-family: 'Courier New', monospace;
                                            font-size: 12px;
                                            line-height: 1.2;
                                            margin: 0;
                                            padding: 0;
                                            width: 80mm;
                                        }
                                        .receipt { 
                                            padding: 5mm;
                                            width: 70mm;
                                            margin: 0 auto;
                                        }
                                        .text-center { text-align: center; }
                                        table { 
                                            width: 100%; 
                                            border-collapse: collapse; 
                                            margin: 5px 0; 
                                            font-size: 11px;
                                        }
                                        th, td { 
                                            padding: 2px 0;
                                            border-bottom: 1px dashed #000;
                                        }
                                        hr { 
                                            margin: 5px 0; 
                                            border: none;
                                            border-top: 1px dashed #000;
                                        }
                                        @media print {
                                            body { 
                                                width: 80mm;
                                                margin: 0;
                                                padding: 0;
                                            }
                                            .receipt { 
                                                padding: 5mm;
                                                width: 70mm;
                                            }
                                        }
                                    </style>
                                </head>
                                <body>
                                    ${receiptContent}
                                </body>
                            </html>
                        `);
                        printWindow.document.close();
                        printWindow.print();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error generating receipt');
                }
            });
        }

        // Initialize tooltips and popovers if needed
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile sidebar handling
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    if (sidebar) {
                        sidebar.classList.toggle('show');
                    }
                });
            }

            // Hide sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 768 && sidebar && !sidebar.contains(event.target) && event.target !== sidebarToggle) {
                    sidebar.classList.remove('show');
                }
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768 && sidebar) {
                    sidebar.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html> 