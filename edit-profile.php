<?php include('db.php');

if (!isset($_GET['id'])) {
    die("No profile ID provided.");
}

$id = $_GET['id'];

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM profiles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

if (!$profile) {
    die("Profile not found.");
}

// Update logic
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $occupation = $_POST['occupation'];
    $bio = $_POST['bio'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $is_important = isset($_POST['is_important']) ? 1 : 0;

    $image = $profile['image']; // keep old image by default
    if ($_FILES['image']['name']) {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $stmt = $conn->prepare("UPDATE profiles SET name=?, image=?, occupation=?, bio=?, address=?, phone=?, email=?, is_important=? WHERE id=?");
    $stmt->bind_param("sssssssii", $name, $image, $occupation, $bio, $address, $phone, $email, $is_important, $id);
    $stmt->execute();

    echo "Profile updated successfully!";
}
?>

<h2>Edit Profile</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo $profile['name']; ?>" required><br>
    <img src="uploads/<?php echo $profile['image']; ?>" width="100"><br>
    <input type="file" name="image"><br>
    <input type="text" name="occupation" value="<?php echo $profile['occupation']; ?>"><br>
    <textarea name="bio"><?php echo $profile['bio']; ?></textarea><br>
    <textarea name="address"><?php echo $profile['address']; ?></textarea><br>
    <input type="text" name="phone" value="<?php echo $profile['phone']; ?>"><br>
    <input type="email" name="email" value="<?php echo $profile['email']; ?>"><br>
    <input type="checkbox" name="is_important" value="1" <?php if ($profile['is_important']) echo 'checked'; ?>><br>
    <button type="submit" name="update">Update</button>
</form>
