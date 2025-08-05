<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "krishimitra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id']);
$disease = $conn->query("SELECT * FROM diseases WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $image = null;

    if ($_FILES['image']['size'] > 0) {
        $image = addslashes(file_get_contents($_FILES['image']['tmp_name']));
        $sql = "UPDATE diseases SET name='$name', description='$desc', image='$image' WHERE id=$id";
    } else {
        $sql = "UPDATE diseases SET name='$name', description='$desc' WHERE id=$id";
    }

    if ($conn->query($sql)) {
        header("Location: uploaddisease.php");
        exit;
    } else {
        echo "Update failed: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Disease</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h3>Edit Disease</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Disease Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($disease['name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($disease['description']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Change Image (optional)</label>
            <input type="file" name="image" class="form-control-file">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="disease_gallery.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
