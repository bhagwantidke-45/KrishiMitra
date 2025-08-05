<?php
// Handle upload logic
$host = "localhost";
$user = "root";
$pass = "";
$db   = "krishimitra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $pest = $_POST["pest_name"];
  $crop = $_POST["crop"];
  $symptoms = $_POST["symptoms"];
  $treatment = $_POST["treatment"];
  $date = $_POST["date_observed"];

  // Image upload
  $targetDir = "uploads/";
  $imageName = basename($_FILES["image"]["name"]);
  $targetPath = $targetDir . $imageName;

  if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath)) {
    $stmt = $conn->prepare("INSERT INTO pest_records (pest_name, crop, symptoms, treatment, date_observed, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $pest, $crop, $symptoms, $treatment, $date, $targetPath);
    $stmt->execute();
    $stmt->close();
    header("Location: pestupload.php");
    exit();
  } else {
    echo "Failed to upload image.";
  }
}
?>
<?php
// Handle deletion
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $getImg = $conn->query("SELECT image FROM pest_records WHERE id=$id");
  if ($getImg && $imgRow = $getImg->fetch_assoc()) {
    if (file_exists($imgRow['image'])) {
      unlink($imgRow['image']);
    }
  }
  $conn->query("DELETE FROM pest_records WHERE id=$id");
  header("Location: pestupload.php");
  exit;
}

$result = $conn->query("SELECT * FROM pest_records ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="pestviewstyle.css">
  <title>Upload Pest Record</title>
  <style>
    /* General Reset */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Body Styling */
body {
  background: #f2f7f5;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
  min-height: 100vh;
}

/* Container Styling */
.form-container {
  background-color: #ffffff;
  padding: 25px 30px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 500px;
}

/* Heading */
.form-container h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #2e7d32;
}

/* Labels */
form label {
  display: block;
  margin-top: 15px;
  margin-bottom: 5px;
  font-weight: 600;
  color: #333;
}

/* Input Fields */
form input[type="text"],
form input[type="date"],
form input[type="file"],
form textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 15px;
  transition: border-color 0.3s;
}

form input[type="text"]:focus,
form input[type="date"]:focus,
form input[type="file"]:focus,
form textarea:focus {
  border-color: #2e7d32;
  outline: none;
}

/* Submit Button */
form button {
  margin-top: 20px;
  width: 100%;
  background-color: #2e7d32;
  color: white;
  padding: 12px;
  font-size: 16px;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

form button:hover {
  background-color: #1b5e20;
}

/* Responsive Design */
@media (max-width: 600px) {
  .form-container {
    padding: 20px;
  }

  form button {
    font-size: 15px;
    padding: 10px;
  }
}
 </style>

</head>
<body>
  <div class="form-container">
    <h2>Upload Pest Record</h2>
    <form action="" method="POST" enctype="multipart/form-data">
      <label for="pest_name">Pest Name</label>
      <input type="text" id="pest_name" name="pest_name" required>

      <label for="crop">Affected Crop</label>
      <input type="text" id="crop" name="crop" required>

      <label for="symptoms">Symptoms</label>
      <textarea id="symptoms" name="symptoms" rows="3" required></textarea>

      <label for="treatment">Treatment</label>
      <textarea id="treatment" name="treatment" rows="3" required></textarea>

      <label for="date_observed">Date Observed</label>
      <input type="date" id="date_observed" name="date_observed" required>

      <label for="image">Upload Pest Image</label>
      <input type="file" id="image" name="image" accept="image/*" required>

      <button type="submit">Submit Record</button>
    </form>
  </div>
<div class="gallery-section">
<h2>Pest Management Gallery</h2>
<input type="text" id="searchBar" placeholder="Search pest name, crop, symptoms...">

<div class="gallery" id="gallery">
  <?php if ($result && $result->num_rows > 0): ?>
    
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="card" data-search="<?php echo strtolower($row['pest_name'] . ' ' . $row['crop'] . ' ' . $row['symptoms']); ?>">
        <img src="<?php echo $row['image']; ?>" onclick="zoomImage(this)">
        <div class="info">
          <h4><?php echo htmlspecialchars($row['pest_name']); ?></h4>
          <p><strong>Crop:</strong> <?php echo htmlspecialchars($row['crop']); ?></p>
          <p><strong>Symptoms:</strong> <?php echo htmlspecialchars($row['symptoms']); ?></p>
          <p><strong>Treatment:</strong> <?php echo htmlspecialchars($row['treatment']); ?></p>
          <p><strong>Date:</strong> <?php echo htmlspecialchars($row['date_observed']); ?></p>
        </div>
        <div class="buttons">
          <a href="update_pest.php?id=<?php echo $row['id']; ?>">Update</a>
          <form method="GET" onsubmit="return confirm('Are you sure you want to delete this record?');">
            <input type="hidden" name="delete" value="<?php echo $row['id']; ?>">
            <button type="submit" class="delete-btn">Delete</button>
          </form>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align:center;">No records found.</p>
  <?php endif; ?>
</div>
</div>

<!-- Zoom Modal -->
<div id="imageModal" class="modal" onclick="closeModal()">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg">
</div>

<script>
  // Search Function
  document.getElementById("searchBar").addEventListener("input", function () {
    const query = this.value.toLowerCase();
    const cards = document.querySelectorAll(".card");
    cards.forEach(card => {
      const searchableText = card.getAttribute("data-search");
      card.style.display = searchableText.includes(query) ? "block" : "none";
    });
  });

  // Image Zoom Modal
  function zoomImage(img) {
    const modal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImg");
    modal.style.display = "block";
    modalImg.src = img.src;
  }

  function closeModal() {
    document.getElementById("imageModal").style.display = "none";
  }
</script>

<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "krishimitra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle deletion
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $getImg = $conn->query("SELECT image FROM pest_records WHERE id=$id");
  if ($getImg && $imgRow = $getImg->fetch_assoc()) {
    if (file_exists($imgRow['image'])) {
      unlink($imgRow['image']);
    }
  }
  $conn->query("DELETE FROM pest_records WHERE id=$id");
  header("Location: view_pests.php");
  exit;
}

$result = $conn->query("SELECT * FROM pest_records ORDER BY id DESC");
?>
</body>
</html>

