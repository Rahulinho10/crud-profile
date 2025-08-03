<?php include('db.php'); ?>
<?php include('auth/auth-check.php'); ?>

<h2>Admin Profile Listing</h2>
<a href="add-profile.php">Add</a>
<div style="text-align: right;">
    Welcome, <?php echo $_SESSION['auth_user']['name']; ?> |
    <a href="auth/logout.php">Logout</a>
</div>


<?php
$result = $conn->query("SELECT id, name, image, phone FROM profiles ORDER BY id DESC");

while ($row = $result->fetch_assoc()) {
?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <img src="uploads/<?php echo $row['image']; ?>" width="100"><br>
        <strong><?php echo $row['name']; ?></strong><br>
        <span><?php echo $row['phone']; ?></span><br>

        <a href="view-profile.php?id=<?php echo $row['id']; ?>">View</a> |
        <a href="edit-profile.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete-profile.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this profile?')">Delete</a>
    </div>
<?php
}
?>
