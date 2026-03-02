<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$database = new Database();
$db = $database->getConnection();

// Get property to check for uploaded image
$query = "SELECT image FROM properties WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $_GET['id']);
$stmt->execute();
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if ($property) {
    // Delete uploaded image if exists
    if (strpos($property['image'], 'uploads/') === 0 && file_exists('../' . $property['image'])) {
        unlink('../' . $property['image']);
    }
    
    // Delete property
    $query = "DELETE FROM properties WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
}

redirect('index.php');
?>
