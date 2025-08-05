<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Irrigation Management - KrishiMitra</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./cropstyle.css">
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400&display=swap" rel="stylesheet">
    <style>
        @media screen and (max-width: 768px) {
    table img {
        max-width: 60px;
    }
    th, td {
        font-size: 12px;
        padding: 6px;
    }
    .table-responsive {
        margin-bottom: 20px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
}

       
    </style>


<meta name="google-translate-customization" content="your_customization_id"></meta>
<script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en',
      includedLanguages: 'hi,mr,en', // Add other language codes as needed
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    }, 'google_translate_element');
  }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>



</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-inverse">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="../home.html">🌾KrishiMitra</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
          <li><a href="../home.html">Home</a></li>
          <li><a href="#">Irrigation Management</a></li>
        </ul>
      </div>
    </nav>

    <!-- Hero Section -->
    <div class="container-fluid hero-section text-center">
        <h1>Irrigation Management</h1>
        <p class="lead">Get crop-wise irrigation schedules, water-saving tips, and best practices for efficient water use.</p>
    </div>

    <!-- Irrigation Management Module -->
    <div class="container">
       



<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "krishimitra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT crop_name, image, best_season, soil_type, seed_rate, fertilizer, irrigation, common_diseases, tips FROM crops";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crop Information</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
        }
        img {
            max-width: 100px;
            height: auto;
        }
    </style>
</head>
<body>
<!-- Crop Information Section -->
<div class="container">
    <h2 class="text-center">Crop Information</h2>

    <!-- Search bar -->
    <div class="form-group">
        <input type="text" id="cropSearch" class="form-control" placeholder="Search crop by name...">
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped" id="cropTable">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Crop Name</th>
                    <th>Best Season</th>
                    <th>Soil Type</th>
                    <th>Seed Rate</th>
                    <th>Fertilizer</th>
                    <th>Irrigation</th>
                    <th>Common Diseases</th>
                    <th>Tips</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $image = base64_encode($row['image']);
                        echo "<tr>";
                        echo "<td><img src='data:image/jpeg;base64,{$image}' class='img-thumbnail zoom-img' data-image='data:image/jpeg;base64,{$image}' style='max-width:80px; cursor:pointer;' alt='" . htmlspecialchars($row['crop_name']) . "'></td>";
                        echo "<td>" . htmlspecialchars($row['crop_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['best_season']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['soil_type']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['seed_rate']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['fertilizer']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['irrigation']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['common_diseases']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['tips']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>No crop data found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 📸 Modal for zoom image -->
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body text-center">
        <img id="modalImage" src="" style="max-width:100%; height:auto;" class="img-responsive">
      </div>
    </div>
  </div>
</div>

<script>
   
    document.getElementById('cropSearch').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#cropTable tbody tr');
        rows.forEach(row => {
            let cropName = row.cells[1].textContent.toLowerCase();
            row.style.display = cropName.includes(filter) ? '' : 'none';
        });
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('zoom-img')) {
            let imgSrc = e.target.getAttribute('data-image');
            document.getElementById('modalImage').src = imgSrc;
            $('#imageModal').modal('show');
        }
    });
</script>


    </div>

    <!-- Footer -->
    <div class="footer">
        &copy; 2025 KrishiMitra. All rights reserved.
    </div>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- Bootstrap JavaScript -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <!-- Irrigation Management Script -->
   
</body>
</html>