<?php include('db.php');

if (!isset($_GET['id'])) {
    die("Profile ID not found.");
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM profiles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Profile not found.";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $row['occupation']; ?></title>
</head>

<body>
    <h2><?php echo $row['name']; ?></h2>
    <img src="uploads/<?php echo $row['image']; ?>" width="200"><br><br>
    <b>Occupation:</b> <?php echo $row['occupation']; ?><br><br>
    <b>Bio:</b> <?php echo $row['bio']; ?><br><br>
    <b>Address:</b> <?php echo $row['address']; ?><br><br>
    <b>Phone:</b> <?php echo $row['phone']; ?><br><br>
    <b>Email:</b> <?php echo $row['email']; ?><br><br>
</body>

</html>