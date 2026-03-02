<?php 
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    redirect('index.php');
}

include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

$where = [];
$params = [];

if (isset($_GET['type']) && $_GET['type'] != '') {
    $where[] = "property_type = :type";
    $params[':type'] = $_GET['type'];
}

if (isset($_GET['status']) && $_GET['status'] != '') {
    $where[] = "status = :status";
    $params[':status'] = $_GET['status'];
}

if (isset($_GET['min_price']) && $_GET['min_price'] != '') {
    $where[] = "price >= :min_price";
    $params[':min_price'] = $_GET['min_price'];
}

if (isset($_GET['max_price']) && $_GET['max_price'] != '') {
    $where[] = "price <= :max_price";
    $params[':max_price'] = $_GET['max_price'];
}

if (isset($_GET['city']) && $_GET['city'] != '') {
    $where[] = "city LIKE :city";
    $params[':city'] = '%' . $_GET['city'] . '%';
}

$whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';
$query = "SELECT * FROM properties $whereClause ORDER BY created_at DESC";
$stmt = $db->prepare($query);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->execute();
?>

<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold mb-2">Search Properties</h1>
        <p class="text-muted">Find your perfect property from our extensive collection</p>
    </div>
    
    <div class="card search-section-modern mb-5">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-home me-2"></i>Property Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="House" <?php echo (isset($_GET['type']) && $_GET['type'] == 'House') ? 'selected' : ''; ?>>House</option>
                        <option value="Apartment" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Apartment') ? 'selected' : ''; ?>>Apartment</option>
                        <option value="Villa" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Villa') ? 'selected' : ''; ?>>Villa</option>
                        <option value="Commercial" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Commercial') ? 'selected' : ''; ?>>Commercial</option>
                        <option value="Land" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Land') ? 'selected' : ''; ?>>Land</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-tag me-2"></i>Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="For Sale" <?php echo (isset($_GET['status']) && $_GET['status'] == 'For Sale') ? 'selected' : ''; ?>>For Sale</option>
                        <option value="For Rent" <?php echo (isset($_GET['status']) && $_GET['status'] == 'For Rent') ? 'selected' : ''; ?>>For Rent</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-dollar-sign me-2"></i>Min Price</label>
                    <input type="number" name="min_price" class="form-control" value="<?php echo $_GET['min_price'] ?? ''; ?>" placeholder="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-dollar-sign me-2"></i>Max Price</label>
                    <input type="number" name="max_price" class="form-control" value="<?php echo $_GET['max_price'] ?? ''; ?>" placeholder="Any">
                </div>
                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-map-marker-alt me-2"></i>City</label>
                    <input type="text" name="city" class="form-control" value="<?php echo $_GET['city'] ?? ''; ?>" placeholder="Any City">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-modern px-4">
                        <i class="fas fa-search me-2"></i>Search Properties
                    </button>
                    <a href="search.php" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-redo me-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <div class="row g-4">
        <?php if ($stmt->rowCount() > 0): ?>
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
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-search fa-3x mb-3"></i>
                    <h4>No properties found</h4>
                    <p class="mb-0">Try adjusting your search criteria</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>