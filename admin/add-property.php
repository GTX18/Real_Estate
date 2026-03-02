<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    // Handle image upload or emoji selection
    $image = $_POST['emoji']; // Default to emoji
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/properties/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = 'uploads/properties/' . $new_filename;
        }
    }
    
    $query = "INSERT INTO properties (title, description, property_type, status, price, area, bedrooms, bathrooms, address, city, state, zip_code, image, features) 
              VALUES (:title, :description, :property_type, :status, :price, :area, :bedrooms, :bathrooms, :address, :city, :state, :zip_code, :image, :features)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':title', $_POST['title']);
    $stmt->bindParam(':description', $_POST['description']);
    $stmt->bindParam(':property_type', $_POST['property_type']);
    $stmt->bindParam(':status', $_POST['status']);
    $stmt->bindParam(':price', $_POST['price']);
    $stmt->bindParam(':area', $_POST['area']);
    $stmt->bindParam(':bedrooms', $_POST['bedrooms']);
    $stmt->bindParam(':bathrooms', $_POST['bathrooms']);
    $stmt->bindParam(':address', $_POST['address']);
    $stmt->bindParam(':city', $_POST['city']);
    $stmt->bindParam(':state', $_POST['state']);
    $stmt->bindParam(':zip_code', $_POST['zip_code']);
    $stmt->bindParam(':image', $image);
    $stmt->bindParam(':features', $_POST['features']);
    
    if ($stmt->execute()) {
        $success = "Property added successfully!";
    } else {
        $error = "Failed to add property.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Property</title>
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
                            <a class="nav-link" href="dashboard.php">📊 Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">🏠 All Properties</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="add-property.php">➕ Add Property</a>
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
                <div class="pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Add New Property</h1>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title *</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Property Type *</label>
                            <select name="property_type" class="form-select" required>
                                <option value="House">House</option>
                                <option value="Apartment">Apartment</option>
                                <option value="Villa">Villa</option>
                                <option value="Commercial">Commercial</option>
                                <option value="Land">Land</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-select" required>
                                <option value="For Sale">For Sale</option>
                                <option value="For Rent">For Rent</option>
                                <option value="Sold">Sold</option>
                                <option value="Rented">Rented</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Price *</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Area (sq ft) *</label>
                            <input type="number" step="0.01" name="area" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Bedrooms</label>
                            <input type="number" name="bedrooms" class="form-control" value="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bathrooms</label>
                            <input type="number" name="bathrooms" class="form-control" value="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address *</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">State *</label>
                            <input type="text" name="state" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">ZIP Code</label>
                            <input type="text" name="zip_code" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Features (comma-separated)</label>
                        <input type="text" name="features" class="form-control" placeholder="Garden, Garage, Pool, etc.">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Property Emoji/Icon</label>
                            <select name="emoji" class="form-select">
                                <option value="🏠">🏠 House</option>
                                <option value="🏡">🏡 Home with Garden</option>
                                <option value="🏢">🏢 Office Building</option>
                                <option value="🏰">🏰 Castle/Villa</option>
                                <option value="🏬">🏬 Department Store</option>
                                <option value="🏖️">🏖️ Beach House</option>
                                <option value="🌳">🌳 Land</option>
                                <option value="🏘️">🏘️ Houses</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Or Upload Custom Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">If uploaded, this will override the emoji selection</small>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Property</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </main>
        </div>
    </div>
</body>
</html>