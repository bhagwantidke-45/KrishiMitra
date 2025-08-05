<?php
$conn = new mysqli("localhost", "root", "", "krishimitra");
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $crop_name = $_POST['crop_name'];
    $method = $_POST['method'];
    $frequency = $_POST['frequency'];
    $duration = $_POST['duration'];
    $description = $_POST['description'];

    if (!empty($_FILES["image"]["tmp_name"])) {
        $image = addslashes(file_get_contents($_FILES["image"]["tmp_name"]));
        $sql = "UPDATE irrigation_methods SET crop_name='$crop_name', method='$method', frequency='$frequency', duration='$duration', description='$description', image='$image' WHERE id=$id";
    } else {
        $sql = "UPDATE irrigation_methods SET crop_name='$crop_name', method='$method', frequency='$frequency', duration='$duration', description='$description' WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: addirrigation.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM irrigation_methods WHERE id=$id");
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Irrigation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Edit Irrigation Data</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="crop_name" value="<?= $data['crop_name'] ?>" class="form-control mb-2" required>
        <input type="text" name="method" value="<?= $data['method'] ?>" class="form-control mb-2" required>
        <input type="text" name="frequency" value="<?= $data['frequency'] ?>" class="form-control mb-2" required>
        <input type="text" name="duration" value="<?= $data['duration'] ?>" class="form-control mb-2" required>
        <textarea name="description" class="form-control mb-2" required><?= $data['description'] ?></textarea>
        <label>Change Image (optional)</label>
        <input type="file" name="image" class="form-control mb-3">
        <button class="btn btn-success">Update</button>
        <a href="addirrigation.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
