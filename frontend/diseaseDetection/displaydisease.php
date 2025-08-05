<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "krishimitra";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, name, description, image FROM diseases";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
      <link rel="stylesheet" href="./diseasestyle.css">
<head>

 <nav class="navbar navbar-inverse">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="../home.html">🌾KrishiMitra</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
          <li><a href="../home.html">Home</a></li>
          <li><a href="#">Disease Detection</a></li>
        </ul>
      </div>
    </nav>

    <div class="container-fluid hero-section text-center">
        <h1>Disease Detection</h1>
        <p class="lead">Select a crop and disease to view information and reference images for easy identification and management.</p>
    </div>
    <title>Disease Detection Gallery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f9fc;
        }

        h2 {
            font-weight: 600;
            color: #2c3e50;
        }

        .gallery-card {
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 25px;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease-in-out;
            position: relative;
        }

        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .gallery-img {
            height: 220px;
            width: 100%;
            object-fit: cover;
            cursor: pointer;
        }

        .gallery-card h5 {
            font-size: 20px;
            font-weight: 600;
            color: #27ae60;
        }

        .gallery-card p {
            font-size: 15px;
            color: #555;
        }

        .search-input {
            margin: 20px 0 30px 0;
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #ccc;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: border 0.3s;
        }

        .search-input:focus {
            border-color: #27ae60;
            outline: none;
        }

        .action-buttons {
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .action-buttons a {
            margin-left: 5px;
        }

        @media (max-width: 576px) {
            .gallery-img {
                height: 180px;
            }
            .gallery-card h5 {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
<div class="container py-4">
    <h2 class="text-center mb-4">🌿 Plant Disease Information Gallery</h2>

    <input type="text" class="form-control search-input" id="diseaseSearch" placeholder="Search for disease name...">


    <div class="row" id="galleryContainer">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $id = $row['id'];
                $image = base64_encode($row['image']);
                $name = htmlspecialchars($row['name']);
                $desc = htmlspecialchars($row['description']);
                echo "
                <div class='col-sm-12 col-md-6 col-lg-4 disease-card'>
                    <div class='gallery-card'>
                        <img src='data:image/jpeg;base64,{$image}' class='gallery-img' alt='{$name}' data-toggle='modal' data-target='#imageModal' data-img='data:image/jpeg;base64,{$image}'>
                        <div class='p-3'>
                            <h5>{$name}</h5>
                            <p>{$desc}</p>
                          
                        </div>
                    </div>
                </div>";
            }
        } else {
            echo "<p class='text-center w-100'>No disease data found.</p>";
        }
        ?>
    </div>
</div>

<!-- 🖼️ Modal Preview -->
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <img id="modalImage" src="" class="img-fluid rounded" alt="Preview">
    </div>
  </div>
</div>


    <!-- Footer -->
    <div class="footer">
        &copy; 2025 KrishiMitra. All rights reserved.
    </div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    
    document.getElementById('diseaseSearch').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase();
        let cards = document.querySelectorAll('.disease-card');
        cards.forEach(card => {
            let name = card.querySelector('h5').textContent.toLowerCase();
            let desc = card.querySelector('p').textContent.toLowerCase();
            card.style.display = (name.includes(filter) || desc.includes(filter)) ? 'block' : 'none';
        });
    });

    document.querySelectorAll('.gallery-img').forEach(img => {
        img.addEventListener('click', function () {
            document.getElementById('modalImage').src = this.dataset.img;
        });
    });
</script>
</body>
</html>
