<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Handle message status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['messageId']) && isset($_POST['status'])) {
    $messageId = $_POST['messageId'];
    $status = $_POST['status'];
    
    $query = "UPDATE contact_messages SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'si', $status, $messageId);
    mysqli_stmt_execute($stmt);
    
    header('Location: messages.php?success=1');
    exit;
}

// Handle reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply'])) {
    $messageId = $_POST['messageId'];
    $reply = $_POST['reply'];
    
    // Get message details
    $query = "SELECT * FROM contact_messages WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $messageId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $message = mysqli_fetch_assoc($result);
    
    // Send reply email
    $to = $message['email'];
    $subject = "Re: Your message to Tastelee";
    $emailMessage = "Dear " . $message['name'] . ",\n\n";
    $emailMessage .= $reply . "\n\n";
    $emailMessage .= "Best regards,\nTastelee Team";
    
    $headers = "From: tastelee.ph@gmail.com\r\n";
    $headers .= "Reply-To: tastelee.ph@gmail.com\r\n";
    
    mail($to, $subject, $emailMessage, $headers);
    
    // Update message status
    $query = "UPDATE contact_messages SET status = 'replied' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $messageId);
    mysqli_stmt_execute($stmt);
    
    header('Location: messages.php?success=1');
    exit;
}

// Get filter parameters
$status = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT * FROM contact_messages WHERE 1=1";

if ($status !== 'all') {
    $query .= " AND status = '$status'";
}

if ($search) {
    $query .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR message LIKE '%$search%')";
}

$query .= " ORDER BY created_at DESC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages - Tastelee Admin</title>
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
        .message-content {
            white-space: pre-wrap;
        }
        .message-preview {
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .message-content {
            white-space: pre-wrap;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .message-details p {
            margin-bottom: 10px;
        }
        .message-details strong {
            display: inline-block;
            width: 80px;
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
                            <a class="nav-link" href="menu.php">
                                <i class="fas fa-utensils me-2"></i>
                                Menu Items
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="messages.php">
                                <i class="fas fa-envelope me-2"></i>
                                Messages
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Messages</h1>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">Message updated successfully!</div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>All</option>
                                    <option value="unread" <?php echo $status === 'unread' ? 'selected' : ''; ?>>Unread</option>
                                    <option value="read" <?php echo $status === 'read' ? 'selected' : ''; ?>>Read</option>
                                    <option value="replied" <?php echo $status === 'replied' ? 'selected' : ''; ?>>Replied</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name, email, or message">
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
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y h:i A', strtotime($row['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td>
                                            <div class="message-preview">
                                                <?php 
                                                $message = htmlspecialchars($row['message']);
                                                echo strlen($message) > 100 ? substr($message, 0, 100) . '...' : $message;
                                                ?>
                                            </div>
                                            <button type="button" class="btn btn-link btn-sm" data-bs-toggle="modal" data-bs-target="#viewMessageModal<?php echo $row['id']; ?>">
                                                View Full Message
                                            </button>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['status'] === 'unread' ? 'danger' : ($row['status'] === 'replied' ? 'success' : 'warning'); ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#replyModal<?php echo $row['id']; ?>">
                                                    <i class="fas fa-reply"></i> Reply
                                                </button>
                                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewMessageModal<?php echo $row['id']; ?>">
                                                    <i class="fas fa-eye"></i> View
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- View Message Modal -->
                                    <div class="modal fade" id="viewMessageModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Message from <?php echo htmlspecialchars($row['name']); ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="message-details">
                                                        <p><strong>Date:</strong> <?php echo date('M d, Y h:i A', strtotime($row['created_at'])); ?></p>
                                                        <p><strong>Name:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
                                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                                                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
                                                        <p><strong>Message:</strong></p>
                                                        <div class="message-content">
                                                            <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#replyModal<?php echo $row['id']; ?>">
                                                        Reply
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Reply Modal -->
                                    <div class="modal fade" id="replyModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Reply to <?php echo htmlspecialchars($row['name']); ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="process_reply.php" method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="message_id" value="<?php echo $row['id']; ?>">
                                                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($row['email']); ?>">
                                                        <div class="mb-3">
                                                            <label for="replySubject" class="form-label">Subject</label>
                                                            <input type="text" class="form-control" id="replySubject" name="subject" value="Re: Your message to Tastelee" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="replyMessage" class="form-label">Message</label>
                                                            <textarea class="form-control" id="replyMessage" name="message" rows="5" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Send Reply</button>
                                                    </div>
                                                </form>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 