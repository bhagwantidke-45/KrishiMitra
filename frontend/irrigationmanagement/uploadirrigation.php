<?php
$conn = new mysqli("localhost", "root", "", "krishimitra");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $crop_name = $_POST['crop_name'];
    $method = $_POST['method'];
    $frequency = $_POST['frequency'];
    $duration = $_POST['duration'];
    $description = $_POST['description'];
    $image = addslashes(file_get_contents($_FILES["image"]["tmp_name"]));

    $sql = "INSERT INTO irrigation_methods (crop_name, method, frequency, duration, description, image)
            VALUES ('$crop_name', '$method', '$frequency', '$duration', '$description', '$image')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Irrigation method added successfully'); window.location.href='addirrigation.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
