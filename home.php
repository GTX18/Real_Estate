<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('index.php');
}

$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM properties WHERE status IN ('For Sale', 'For Rent') ORDER BY created_at DESC LIMIT 9";
$stmt = $db->prepare($query);
$stmt->execute();

include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero-section-modern" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 100px 0 80px; position: relative;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white mb-4 mb-lg-0">
                    <h1 class="display-4 fw-bold mb-3" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.5); color: #ffffff;">
                        Find Your Dream Property
                    </h1>
                    <p class="lead mb-4" style="font-size: 1.2rem; text-shadow: 1px 1px 4px rgba(0,0,0,0.3); color: #ffffff;">
                        Discover the perfect place to call home from our extensive collection of properties
                    </p>
                    <a href="search.php" class="btn btn-light btn-lg px-5 py-3" style="border-radius: 50px; font-weight: 600; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
                        <i class="fas fa-search me-2"></i> Start Searching
                    </a>
                </div>
                <div class="col-lg-6">
                    <div class="text-center" style="background: white; padding: 3rem; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
                        <div style="font-size: 10rem;">🏡</div>
                        <h3 class="mt-3" style="color: #667eea;">Your Home Awaits</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <section class="py-4" style="background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="stat-item">
                        <i class="fas fa-home fa-2x mb-2" style="color: #667eea;"></i>
                        <h3 class="fw-bold">500+</h3>
                        <p class="text-muted">Properties Available</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item">
                        <i class="fas fa-users fa-2x mb-2" style="color: #764ba2;"></i>
                        <h3 class="fw-bold">1000+</h3>
                        <p class="text-muted">Happy Customers</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item">
                        <i class="fas fa-award fa-2x mb-2" style="color: #667eea;"></i>
                        <h3 class="fw-bold">50+</h3>
                        <p class="text-muted">Awards Won</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Properties -->
    <section class="py-5" style="background: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-2">Featured Properties</h2>
                <p class="text-muted">Explore our handpicked selection of premium properties</p>
            </div>

            <div class="row g-4">
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="property-card-modern">
                            <div class="property-image-container">
                                <?php if (strpos($row['image'], 'uploads/') === 0 && file_exists($row['image'])): ?>
                                    <img src="<?php echo $row['image']; ?>" alt="Property" class="property-img-modern">
                                <?php else: ?>
                                    <div class="property-emoji-container" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 250px; display: flex; align-items: center; justify-content: center;">
                                        <span style="font-size: 6rem;"><?php echo (strpos($row['image'], 'uploads/') === 0) ? '🏠' : $row['image']; ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="property-status-badge">
                                    <?php 
                                    $badgeClass = $row['status'] == 'For Sale' ? 'bg-success' : 'bg-primary';
                                    echo '<span class="badge ' . $badgeClass . '">' . $row['status'] . '</span>';
                                    ?>
                                </div>
                            </div>
                            <div class="property-card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="property-title-modern"><?php echo htmlspecialchars($row['title']); ?></h5>
                                </div>
                                <div class="property-price-modern mb-3"><?php echo formatPrice($row['price']); ?></div>
                                <p class="property-desc-modern"><?php echo substr(htmlspecialchars($row['description']), 0, 100) . '...'; ?></p>
                                
                                <div class="property-features-modern mb-3">
                                    <span><i class="fas fa-map-marker-alt me-1"></i> <?php echo htmlspecialchars($row['city'] . ', ' . $row['state']); ?></span>
                                    <span><i class="fas fa-ruler-combined me-1"></i> <?php echo formatArea($row['area']); ?></span>
                                    <?php if ($row['bedrooms'] > 0): ?>
                                        <span><i class="fas fa-bed me-1"></i> <?php echo $row['bedrooms']; ?> Beds</span>
                                        <span><i class="fas fa-bath me-1"></i> <?php echo $row['bathrooms']; ?> Baths</span>
                                    <?php endif; ?>
                                </div>
                                
                                <a href="property-details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100 btn-modern">
                                    View Details <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="text-center mt-5">
                <a href="search.php" class="btn btn-outline-primary btn-lg px-5">
                    View All Properties <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>