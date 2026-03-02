<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats = [];
$query = "SELECT COUNT(*) as total FROM properties";
$stats['total_properties'] = $db->query($query)->fetch()['total'];

$query = "SELECT COUNT(*) as total FROM properties WHERE status = 'For Sale'";
$stats['for_sale'] = $db->query($query)->fetch()['total'];

$query = "SELECT COUNT(*) as total FROM properties WHERE status = 'For Rent'";
$stats['for_rent'] = $db->query($query)->fetch()['total'];

$query = "SELECT COUNT(*) as total FROM inquiries";
$stats['inquiries'] = $db->query($query)->fetch()['total'];

// Get recent properties
$query = "SELECT * FROM properties ORDER BY created_at DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
                            <a class="nav-link active" href="dashboard.php">📊 Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">🏠 All Properties</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="add-property.php">➕ Add Property</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="inquiries.php">📧 Inquiries</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php" target="_blank">🌐 View Website</a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-10 ms-sm-auto px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <h5 class="card-title">Total Properties</h5>
                                <h2><?php echo $stats['total_properties']; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <h5 class="card-title">For Sale</h5>
                                <h2><?php echo $stats['for_sale']; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <h5 class="card-title">For Rent</h5>
                                <h2><?php echo $stats['for_rent']; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <h5 class="card-title">Inquiries</h5>
                                <h2><?php echo $stats['inquiries']; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <h3 class="mb-3">Recent Properties</h3>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo $row['property_type']; ?></td>
                                    <td><?php echo formatPrice($row['price']); ?></td>
                                    <td><?php echo $row['status']; ?></td>
                                    <td>
                                        <a href="edit-property.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="delete-property.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</body>
</html>