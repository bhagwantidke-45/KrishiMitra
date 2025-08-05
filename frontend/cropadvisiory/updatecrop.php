<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "krishimitra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    echo "Invalid crop ID.";
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $crop_name = $_POST['crop_name'];
    $best_season = $_POST['best_season'];
    $soil_type = $_POST['soil_type'];
    $seed_rate = $_POST['seed_rate'];
    $fertilizer = $_POST['fertilizer'];
    $irrigation = $_POST['irrigation'];
    $common_diseases = $_POST['common_diseases'];
    $tips = $_POST['tips'];

    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        $imageData = addslashes(file_get_contents($_FILES['image']['tmp_name']));
        $sql = "UPDATE crops SET 
            crop_name='$crop_name',
            best_season='$best_season',
            soil_type='$soil_type',
            seed_rate='$seed_rate',
            fertilizer='$fertilizer',
            irrigation='$irrigation',
            common_diseases='$common_diseases',
            tips='$tips',
            image='$imageData'
            WHERE id=$id";
    } else {
        $sql = "UPDATE crops SET 
            crop_name='$crop_name',
            best_season='$best_season',
            soil_type='$soil_type',
            seed_rate='$seed_rate',
            fertilizer='$fertilizer',
            irrigation='$irrigation',
            common_diseases='$common_diseases',
            tips='$tips'
            WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: adminadvisiory.php"); 
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Get crop details
$sql = "SELECT * FROM crops WHERE id = $id";
$result = $conn->query($sql);
if (!$result || $result->num_rows == 0) {
    echo "Crop not found.";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Crop</title>
</head>
<body>
    <h2>Update Crop</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Crop Name: <input type="text" name="crop_name" value="<?= htmlspecialchars($row['crop_name']) ?>" required></label><br><br>
        <label>Best Season: <input type="text" name="best_season" value="<?= htmlspecialchars($row['best_season']) ?>"></label><br><br>
        <label>Soil Type: <input type="text" name="soil_type" value="<?= htmlspecialchars($row['soil_type']) ?>"></label><br><br>
        <label>Seed Rate: <input type="text" name="seed_rate" value="<?= htmlspecialchars($row['seed_rate']) ?>"></label><br><br>
        <label>Fertilizer: <input type="text" name="fertilizer" value="<?= htmlspecialchars($row['fertilizer']) ?>"></label><br><br>
        <label>Irrigation: <input type="text" name="irrigation" value="<?= htmlspecialchars($row['irrigation']) ?>"></label><br><br>
        <label>Common Diseases: <input type="text" name="common_diseases" value="<?= htmlspecialchars($row['common_diseases']) ?>"></label><br><br>
        <label>Tips: <textarea name="tips"><?= htmlspecialchars($row['tips']) ?></textarea></label><br><br>
        <label>Replace Image: <input type="file" name="image"></label><br><br>
       <a href="/adminadvisiory.php"><button type="submit">Update</button></a>
    </form>
</body>
</html>
