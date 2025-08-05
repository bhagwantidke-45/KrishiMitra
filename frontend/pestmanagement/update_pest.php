<?php
$host = 'localhost';
$db   = 'krishimitra';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
  die("Invalid ID.");
}

// Fetch existing data
$result = $conn->query("SELECT * FROM pest_records WHERE id = $id");
if (!$result || $result->num_rows === 0) {
  die("Record not found.");
}
$row = $result->fetch_assoc();

// Update handler
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $pest_name = $_POST['pest_name'];
  $crop = $_POST['crop'];
  $symptoms = $_POST['symptoms'];
  $treatment = $_POST['treatment'];
  $date_observed = $_POST['date_observed'];
  $image_path = $row['image']; // Default to old image

  // Handle image upload if new image selected
  if (!empty($_FILES['image']['name'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
      mkdir($target_dir);
    }
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

    // Delete old image
    if (file_exists($image_path)) {
      unlink($image_path);
    }

    $image_path = $target_file;
  }

  // Update database
  $stmt = $conn->prepare("UPDATE pest_records SET pest_name=?, crop=?, symptoms=?, treatment=?, date_observed=?, image=? WHERE id=?");
  $stmt->bind_param("ssssssi", $pest_name, $crop, $symptoms, $treatment, $date_observed, $image_path, $id);
  $stmt->execute();

  header("Location: pestupload.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Pest Record</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }
    form {
      background: white;
      max-width: 600px;
      margin: auto;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #2e7d32;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    input, textarea {
      width: 100%;
      padding: 8px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      margin-top: 20px;
      padding: 10px 15px;
      background: #4caf50;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    img.preview {
      margin-top: 10px;
      max-width: 100%;
      border-radius: 8px;
    }
  </style>
</head>
<body>

<form method="POST" enctype="multipart/form-data">
  <h2>Update Pest Record</h2>

  <label>Pest Name</label>
  <input type="text" name="pest_name" value="<?php echo htmlspecialchars($row['pest_name']); ?>" required>

  <label>Crop</label>
  <input type="text" name="crop" value="<?php echo htmlspecialchars($row['crop']); ?>" required>

  <label>Symptoms</label>
  <textarea name="symptoms" rows="3" required><?php echo htmlspecialchars($row['symptoms']); ?></textarea>

  <label>Treatment</label>
  <textarea name="treatment" rows="3" required><?php echo htmlspecialchars($row['treatment']); ?></textarea>

  <label>Date Observed</label>
  <input type="date" name="date_observed" value="<?php echo $row['date_observed']; ?>" required>

  <label>Current Image</label><br>
  <img src="<?php echo $row['image']; ?>" class="preview"><br><br>

  <label>Change Image (optional)</label>
  <input type="file" name="image" accept="image/*">

  <button type="submit">Update Record</button>
</form>

</body>
</html>
