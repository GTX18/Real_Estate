<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$database = new Database();
$db = $database->getConnection();

// Handle status update
if (isset($_POST['update_status'])) {
    $inquiry_id = $_POST['inquiry_id'];
    $status = $_POST['status'];
    
    $query = "UPDATE inquiries SET status = :status WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $inquiry_id);
    $stmt->execute();
}

// Get all inquiries
$query = "SELECT i.*, p.title as property_title, p.image, u.username, u.full_name 
          FROM inquiries i 
          JOIN properties p ON i.property_id = p.id 
          LEFT JOIN users u ON i.user_id = u.id 
          ORDER BY i.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style-enhanced.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #1f2937 0%, #111827 100%); box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php" style="font-size: 1.3rem; font-weight: 700;">
                <i class="fas fa-shield-alt me-2"></i> Admin Panel
            </a>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3 text-light"><i class="fas fa-user-circle me-2"></i>Welcome, <strong><?php echo $_SESSION['username']; ?></strong></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">All Properties</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="add-property.php">Add Property</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="inquiries.php">Inquiries</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php" target="_blank">View Website</a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-10 ms-sm-auto px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Inquiries</h1>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Property</th>
                                <th>User</th>
                                <th>Contact Info</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span style="font-size: 1.5rem; margin-right: 5px;">
                                                <?php echo $row['image']; ?>
                                            </span>
                                            <?php echo htmlspecialchars($row['property_title']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                        if ($row['username']) {
                                            echo htmlspecialchars($row['full_name'] ?? $row['username']);
                                        } else {
                                            echo htmlspecialchars($row['name']);
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <small>
                                            📧 <?php echo htmlspecialchars($row['email']); ?><br>
                                            <?php if ($row['phone']): ?>
                                                📞 <?php echo htmlspecialchars($row['phone']); ?>
                                            <?php endif; ?>
                                        </small>
                                    </td>
                                    <td>
                                        <small><?php echo substr(htmlspecialchars($row['message']), 0, 50) . '...'; ?></small>
                                    </td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="inquiry_id" value="<?php echo $row['id']; ?>">
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="contacted" <?php echo $row['status'] == 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                                <option value="closed" <?php echo $row['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                    <td>
                                        <small><?php echo date('M d, Y', strtotime($row['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modal<?php echo $row['id']; ?>">
                                            View Details
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal for full details -->
                                <div class="modal fade" id="modal<?php echo $row['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Inquiry Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Property:</strong> <?php echo htmlspecialchars($row['property_title']); ?></p>
                                                <p><strong>Name:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></p>
                                                <p><strong>Message:</strong></p>
                                                <p><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                                                <p><strong>Date:</strong> <?php echo date('F d, Y h:i A', strtotime($row['created_at'])); ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" class="btn btn-primary">
                                                    Send Email
                                                </a>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>