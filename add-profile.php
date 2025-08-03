<?php include('db.php'); ?>
<?php include('auth/auth-check.php'); ?>


<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $occupation = $_POST['occupation'];
    $bio = $_POST['bio'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $is_important = isset($_POST['is_important']) ? 1 : 0;

    // Image upload
    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $stmt = $conn->prepare("INSERT INTO profiles (name, image, occupation, bio, address, phone, email, is_important) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssi", $name, $image, $occupation, $bio, $address, $phone, $email, $is_important);
    $stmt->execute();

    echo "Profile added successfully!";
}

function generateSlug($name) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    return $slug . '-' . uniqid();
}

$slug = generateSlug($name);

$stmt = $conn->prepare("INSERT INTO profiles (name, slug, ...) VALUES (?, ?, ...)");
$stmt->bind_param("ss...", $name, $slug /* other fields */);

?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Full Name" required><br>
    <input type="file" name="image" required><br>
    <input type="text" name="occupation" placeholder="Occupation"><br>
    <textarea name="bio" placeholder="Bio" id="editor"></textarea><br>
    <textarea name="address" placeholder="Address"></textarea><br>
    <input type="text" name="phone" placeholder="Phone"><br>
    <input type="email" name="email" placeholder="Email"><br>
    <input type="checkbox" name="is_important" value="1"> Mark as Important<br>
    <button type="submit" name="submit">Add Profile</button>
</form>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor');
</script>
