<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "krishimitra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cropName = $_POST['cropName'];
    $bestSeason = $_POST['bestSeason'];
    $soilType = $_POST['soilType'];
    $seedRate = $_POST['seedRate'];
    $fertilizer = $_POST['fertilizer'];
    $irrigation = $_POST['irrigation'];
    $commonDiseases = $_POST['commonDiseases'];
    $tips = $_POST['tips'];

    if (isset($_FILES['cropImage']) && $_FILES['cropImage']['error'] == 0) {
        $imgData = file_get_contents($_FILES['cropImage']['tmp_name']);
        $imgName = $_FILES['cropImage']['name'];

        $stmt = $conn->prepare("INSERT INTO crops (crop_name, image_name, image, best_season, soil_type, seed_rate, fertilizer, irrigation, common_diseases, tips) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssbsssssss", $cropName, $imgName, $null, $bestSeason, $soilType, $seedRate, $fertilizer, $irrigation, $commonDiseases, $tips);

        $null = NULL;
        $stmt->send_long_data(2, $imgData); 

        if ($stmt->execute()) {
            echo "✅ Crop added successfully!";
        } else {
            echo "❌ Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "❌ Image upload failed.";
    }
}

$conn->close();
?>
