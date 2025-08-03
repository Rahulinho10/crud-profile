<?php include('db.php'); 

$limit = 5; // Profiles per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;


$totalResult = $conn->query("SELECT COUNT(*) AS total FROM profiles");
$totalRow = $totalResult->fetch_assoc();
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);


?>

<h2>Public Profile Listing</h2>

<?php
$result = $conn->query("SELECT id, name, image, phone FROM profiles ORDER BY id DESC LIMIT $limit OFFSET $offset");

while ($row = $result->fetch_assoc()) {
?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <img src="uploads/<?php echo $row['image']; ?>" width="100"><br>
        <strong><?php echo $row['name']; ?></strong><br>
        <span><?php echo $row['phone']; ?></span><br>
        <a href="view-profile.php?id=<?php echo $row['id']; ?>">View</a>
    </div>
<?php
}
?>

<div style="margin-top: 20px;">
    <?php if ($page > 1): ?>
        <a href="?page=<?php echo $page - 1; ?>">Prev</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?php echo $i; ?>" 
           style="<?php if ($i == $page) echo 'font-weight:bold;'; ?>">
           <?php echo $i; ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?php echo $page + 1; ?>">Next</a>
    <?php endif; ?>
</div>
<?php
$important = $conn->query("SELECT name, image FROM profiles WHERE is_important = 1 ORDER BY id DESC LIMIT 5");
while ($row = $important->fetch_assoc()) {
?>
  <div style="margin-bottom:10px;">
    <img src="uploads/<?php echo $row['image']; ?>" width="50"><br>
    <strong><?php echo $row['name']; ?></strong>
  </div>
<?php } ?>

