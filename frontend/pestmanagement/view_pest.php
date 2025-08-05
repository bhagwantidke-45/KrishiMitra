<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Important for mobile -->
  <title>Pest Management Gallery</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400&display=swap" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="./peststyle.css">

  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    h2 {
      text-align: center;
      color: #2e7d32;
      margin-top: 20px;
    }

    #searchBar {
      width: 90%;
      max-width: 600px;
      padding: 10px;
      margin: 20px auto;
      display: block;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 20px;
      padding: 20px;
    }

    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      cursor: pointer;
      transition: transform 0.3s ease;
    }

    .info {
      padding: 15px;
    }

    .info h4 {
      margin: 0;
      color: #333;
    }

    .info p {
      margin: 5px 0;
      font-size: 16px;
      color: #555;
    }

    .footer {
      text-align: center;
      padding: 15px;
      background-color: #222;
      color: white;
      margin-top: 20px;
    }

    /* Modal styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.8);
    }

    .modal-content {
      margin: 5% auto;
      display: block;
      max-width: 90%;
      max-height: 80vh;
      border-radius: 10px;
    }

    .close {
      position: absolute;
      top: 20px;
      right: 30px;
      color: #fff;
      font-size: 40px;
      font-weight: bold;
      cursor: pointer;
    }

    @media screen and (max-width: 600px) {
      .info p {
        font-size: 14px;
      }

      .info h4 {
        font-size: 16px;
      }

      .card img {
        height: 150px;
      }
    }
  </style>
</head>
<body>

<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "krishimitra";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT * FROM pest_records ORDER BY id DESC");
?>

<nav class="navbar navbar-inverse">
  <div class="container">
    <div class="navbar-header">
      <a class="navbar-brand" href="../home.html">🌾KrishiMitra</a>
    </div>
    <ul class="nav navbar-nav navbar-right">
      <li><a href="../home.html">Home</a></li>
      <li><a href="#">Pest Management</a></li>
    </ul>
  </div>
</nav>

<div class="container-fluid hero-section text-center">
  <h1>Pest Management</h1>
  <p class="lead">Select a crop and pest to view identification, management strategies, and reference images.</p>
</div>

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
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align:center;">No records found.</p>
  <?php endif; ?>
</div>

<!-- Modal for zoom image -->
<div id="imageModal" class="modal" onclick="closeModal()">
  <span class="close" onclick="closeModal()">&times;</span>
  <img class="modal-content" id="modalImg">
</div>

<div class="footer">
  &copy; 2025 KrishiMitra. All rights reserved.
</div>

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Bootstrap JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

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

</body>
</html>
