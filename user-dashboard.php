<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn() || !isUser()) {
    redirect('user-login.php');
}

$database = new Database();
$db = $database->getConnection();

// Get user's inquiries
$query = "SELECT i.*, p.title as property_title, p.image, p.city, p.state, p.price 
          FROM inquiries i 
          JOIN properties p ON i.property_id = p.id 
          WHERE i.user_id = :user_id 
          ORDER BY i.created_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get inquiry statistics
$stats = [];
$query = "SELECT COUNT(*) as total FROM inquiries WHERE user_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$stats['total'] = $stmt->fetch()['total'];

$query = "SELECT COUNT(*) as pending FROM inquiries WHERE user_id = :user_id AND status = 'pending'";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$stats['pending'] = $stmt->fetch()['pending'];

$query = "SELECT COUNT(*) as contacted FROM inquiries WHERE user_id = :user_id AND status = 'contacted'";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$stats['contacted'] = $stmt->fetch()['contacted'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - RealEstate Pro</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style-enhanced.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>! 👋</h2>
                <p class="text-muted">Manage your property inquiries and profile</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Inquiries</h5>
                        <h2 class="mb-0"><?php echo $stats['total']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <h5 class="card-title">Pending</h5>
                        <h2 class="mb-0"><?php echo $stats['pending']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Contacted</h5>
                        <h2 class="mb-0"><?php echo $stats['contacted']; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Inquiries -->
        <div class="card">
            <div class="card-header bg-white">
                <h4 class="mb-0">My Inquiries</h4>
            </div>
            <div class="card-body">
                <?php if (count($inquiries) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Location</th>
                                    <th>Price</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inquiries as $inquiry): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span style="font-size: 2rem; margin-right: 10px;">
                                                    <?php echo $inquiry['image']; ?>
                                                </span>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($inquiry['property_title']); ?></strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($inquiry['city'] . ', ' . $inquiry['state']); ?></td>
                                        <td><?php echo formatPrice($inquiry['price']); ?></td>
                                        <td>
                                            <small><?php echo substr(htmlspecialchars($inquiry['message']), 0, 50) . '...'; ?></small>
                                        </td>
                                        <td>
                                            <?php 
                                            $status_class = [
                                                'pending' => 'warning',
                                                'contacted' => 'success',
                                                'closed' => 'secondary'
                                            ];
                                            ?>
                                            <span class="badge bg-<?php echo $status_class[$inquiry['status']]; ?>">
                                                <?php echo ucfirst($inquiry['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($inquiry['created_at'])); ?></td>
                                        <td>
                                            <a href="property-details.php?id=<?php echo $inquiry['property_id']; ?>" 
                                               class="btn btn-sm btn-primary">View Property</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <h5 class="text-muted">No inquiries yet</h5>
                        <p>Start browsing properties and send inquiries to get started!</p>
                        <a href="search.php" class="btn btn-primary">Browse Properties</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p>&copy; 2025 RealEstate Pro. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>