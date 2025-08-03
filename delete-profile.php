<?php
include('db.php');

if (!isset($_GET['id'])) {
    die("ID missing.");
}

$id = $_GET['id'];

// Get image name to delete it later
$stmt = $conn->prepare("SELECT image FROM profiles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    die("Profile not found.");
}
$row = $result->fetch_assoc();
$imagePath = 'uploads/' . $row['image'];

// Delete profile
$deleteStmt = $conn->prepare("DELETE FROM profiles WHERE id = ?");
$deleteStmt->bind_param("i", $id);
$deleteStmt->execute();

// Delete image from uploads folder
if (file_exists($imagePath)) {
    unlink($imagePath);
}

header("Location: list-admin.php");
exit;
?>
