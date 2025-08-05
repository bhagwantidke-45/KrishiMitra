
<?php

$host = "localhost";

$user = "root";
$pass = "";
$db   = "krishimitra";

// Connect to DB
$conn = new mysqli($host, $user, $pass, $db);

// Check DB connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Collect form data
  $pest_name = $_POST['pest_name'];
  $crop = $_POST['crop'];
  $symptoms = $_POST['symptoms'];
  $treatment = $_POST['treatment'];
  $date_observed = $_POST['date_observed'];

  // Handle file upload
  $image = $_FILES['image'];
  $image_name = basename($image["name"]);
  $target_dir = "uploads/";
  $target_file = $target_dir . time() . "_" . $image_name;

  // Create uploads folder if not exists
  if (!file_exists($target_dir)) {
    mkdir($target_dir, 0755, true);
  }

  // Check if it's a valid image
  $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
  $valid_types = ['jpg', 'jpeg', 'png', 'gif'];

  if (in_array($imageFileType, $valid_types)) {
    if (move_uploaded_file($image["tmp_name"], $target_file)) {
      // Insert into database
      $stmt = $conn->prepare("INSERT INTO pest_records (pest_name, crop, symptoms, treatment, date_observed, image) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->bind_param("ssssss", $pest_name, $crop, $symptoms, $treatment, $date_observed, $target_file);

      if ($stmt->execute()) {
        echo "<h3>✅ Pest record uploaded successfully.</h3>";
      } else {
        echo "❌ Error inserting into database: " . $stmt->error;
      }

      $stmt->close();
    } else {
      echo "❌ Failed to upload image.";
    }
  } else {
    echo "❌ Invalid image file type. Only JPG, PNG, and GIF allowed.";
  }
}

$conn->close();
?>
