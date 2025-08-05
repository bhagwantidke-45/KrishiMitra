<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crop Advisory - KrishiMitra</title>
    <link rel="stylesheet" href="./cropstyle.css">
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400&display=swap" rel="stylesheet">
    <style>
      
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-inverse">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="#">🌾KrishiMitra | Admin</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
          <li><a href="../home.html">Home</a></li>
          <li><a href="./cropdetails.html">Crop Advisory</a></li>
        </ul>
      </div>
    </nav>

    <!-- Hero Section -->
    <div class="container-fluid hero-section text-center">
        <h1>Crop Advisory</h1>
        <p class="lead">Add a crop to get detailed advisory, tips, and best practices for your farming success.</p>
    </div>

    <!-- Crop Advisory Form -->
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
             <form id="cropForm" action="add_crop.php" method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label for="cropName">Crop Name</label>
                        <input type="text" class="form-control" id="cropName" name="cropName" placeholder="Enter crop name" required>
                    </div>
                    <div class="form-group">
                        <label for="cropImage">Image</label>
                        <input type="file" class="form-control" id="cropImage" name="cropImage" accept="image/*" required>
                    </div>

                     <div class="form-group">
                        <label for="bestSeason">Best Season</label>
                        <input type="text" class="form-control" id="bestSeason" name="bestSeason" placeholder="Enter best season">
                    </div>
                     <div class="form-group">
                        <label for="soilType">Soil Type</label>
                        <input type="text" class="form-control" id="soilType" name="soilType" placeholder="Enter soil type">
                    </div>
                     <div class="form-group">
                        <label for="seedRate">Seed Rate</label>
                        <input type="text" class="form-control" id="seedRate" name="seedRate" placeholder="Enter seed rate">
                    </div>
                     <div class="form-group">
                        <label for="fertilizer">Fertilizer</label>
                        <input type="text" class="form-control" id="fertilizer" name="fertilizer" placeholder="Enter fertilizer">
                    </div>
                     <div class="form-group">
                        <label for="irrigation">Irrigation</label>
                        <input type="text" class="form-control" id="irrigation" name="irrigation" placeholder="Enter irrigation details">
                    </div>
                    <div class="form-group">
                        <label for="commonDiseases">Common Diseases</label>
                        <textarea class="form-control" id="commonDiseases" name="commonDiseases" rows="5" placeholder="Enter common diseases"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tips">Tips</label>
                        <textarea class="form-control" id="tips" name="tips" rows="5" placeholder="Enter tips"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-block">Add Crop</button>
                </form>
            </div>
        </div>
    </div>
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
$sql = "SELECT id, crop_name, image, best_season, soil_type, seed_rate, fertilizer, irrigation, common_diseases, tips FROM crops";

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

    <!--  Search bar -->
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
        <th>Actions</th> <!-- 👈 Add this -->
    </tr>
</thead>
<tbody>
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $image = base64_encode($row['image']);
        $id = $row['id']; // Assuming 'id' is the primary key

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
        
        // 👇 Action buttons
        echo "<td>
                <a href='updatecrop.php?id={$id}' class='btn btn-sm btn-primary'>Update</a>
                <a href='deletecrop.php?id={$id}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure to delete this crop?');\">Delete</a>
              </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='10'>No crop data found.</td></tr>";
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

<!-- 🔍 & 📸 Scripts -->
<script>
    // Search filter
    document.getElementById('cropSearch').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#cropTable tbody tr');
        rows.forEach(row => {
            let cropName = row.cells[1].textContent.toLowerCase();
            row.style.display = cropName.includes(filter) ? '' : 'none';
        });
    });

    // Zoom image modal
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
    <!-- Crop Advisory Script -->
   </body>
</html>
