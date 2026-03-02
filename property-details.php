<?php 
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'property-details.php?id=' . (isset($_GET['id']) ? $_GET['id'] : '');
    redirect('index.php');
}

if (!isset($_GET['id'])) {
    redirect('home.php');
}

$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM properties WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $_GET['id']);
$stmt->execute();
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    redirect('home.php');
}

// Handle inquiry form submission - NOW WITH SESSION DATA
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Use session data for logged-in users
    $name = $_SESSION['full_name'] ?? $_SESSION['username'];
    $email = $_SESSION['email'];
    $phone = $_SESSION['phone'] ?? '';
    $message = sanitize($_POST['message']);
    $user_id = $_SESSION['user_id'];
    
    $query = "INSERT INTO inquiries (property_id, user_id, name, email, phone, message) VALUES (:property_id, :user_id, :name, :email, :phone, :message)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':property_id', $_GET['id']);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':message', $message);
    
    if ($stmt->execute()) {
        $success = "Your inquiry has been submitted successfully! We'll contact you soon.";
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="home.php">Home</a></li>
            <li class="breadcrumb-item"><a href="search.php">Properties</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($property['title']); ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="property-detail-image-large mb-4">
                    <?php if (strpos($property['image'], 'uploads/') === 0 && file_exists($property['image'])): ?>
                        <img src="<?php echo $property['image']; ?>" alt="Property" style="width: 100%; height: 500px; object-fit: cover; border-radius: 16px;">
                    <?php else: ?>
                        <div style="width: 100%; height: 500px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; border-radius: 16px; flex-direction: column; color: white;">
                            <span style="font-size: 12rem;"><?php echo (strpos($property['image'], 'uploads/') === 0) ? '🏠' : $property['image']; ?></span>
                            <p style="font-size: 1.2rem; margin-top: 1rem; opacity: 0.9;">Property Image</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="mb-2"><?php echo htmlspecialchars($property['title']); ?></h1>
                            <p class="text-muted mb-0"><i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($property['address'] . ', ' . $property['city'] . ', ' . $property['state']); ?></p>
                        </div>
                        <?php 
                        $badgeClass = $property['status'] == 'For Sale' ? 'bg-success' : 'bg-primary';
                        echo '<span class="badge ' . $badgeClass . ' fs-6">' . $property['status'] . '</span>';
                        ?>
                    </div>
                    
                    <div class="property-price-modern mb-4" style="font-size: 2.5rem;"><?php echo formatPrice($property['price']); ?></div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Property Details</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="detail-box">
                                <i class="fas fa-home text-primary fa-2x mb-2"></i>
                                <p class="text-muted mb-1">Type</p>
                                <h6><?php echo $property['property_type']; ?></h6>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="detail-box">
                                <i class="fas fa-ruler-combined text-primary fa-2x mb-2"></i>
                                <p class="text-muted mb-1">Area</p>
                                <h6><?php echo formatArea($property['area']); ?></h6>
                            </div>
                        </div>
                        <?php if ($property['bedrooms'] > 0): ?>
                            <div class="col-md-3">
                                <div class="detail-box">
                                    <i class="fas fa-bed text-primary fa-2x mb-2"></i>
                                    <p class="text-muted mb-1">Bedrooms</p>
                                    <h6><?php echo $property['bedrooms']; ?></h6>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="detail-box">
                                    <i class="fas fa-bath text-primary fa-2x mb-2"></i>
                                    <p class="text-muted mb-1">Bathrooms</p>
                                    <h6><?php echo $property['bathrooms']; ?></h6>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-align-left me-2"></i>Description</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="line-height: 1.8;"><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
                </div>
            </div>
            
            <?php if ($property['features']): ?>
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-star me-2"></i>Features & Amenities</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php 
                            $features = explode(',', $property['features']);
                            foreach ($features as $feature): 
                            ?>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span><?php echo trim(htmlspecialchars($feature)); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 100px;">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Send Inquiry</h5>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i><small>Your contact details are auto-filled from your profile</small>
                    </div>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-user me-2"></i>Name</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>" readonly style="background-color: #f3f4f6;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly style="background-color: #f3f4f6;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-phone me-2"></i>Phone</label>
                            <input type="tel" class="form-control" value="<?php echo htmlspecialchars($_SESSION['phone'] ?? 'Not provided'); ?>" readonly style="background-color: #f3f4f6;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-comment me-2"></i>Your Message *</label>
                            <textarea name="message" class="form-control" rows="5" required placeholder="I am interested in this property..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-modern">
                            <i class="fas fa-paper-plane me-2"></i>Send Inquiry
                        </button>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="text-muted mb-2"><small>Need to update your contact info?</small></p>
                        <a href="user-profile.php" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .detail-box {
        text-align: center;
        padding: 1.5rem;
        border: 2px solid #f3f4f6;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    .detail-box:hover {
        border-color: #667eea;
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
    }
    .breadcrumb {
        background: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
</style>

<?php include 'includes/footer.php'; ?>