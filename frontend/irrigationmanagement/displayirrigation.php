<?php
$conn = new mysqli("localhost", "root", "", "krishimitra");
$sql = "SELECT * FROM irrigation_methods ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Irrigation Management Gallery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./irrigationstyle.css">
    <!-- Bootstrap & jQuery CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .gallery-card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.2s;
        }
        .gallery-card:hover {
            transform: scale(1.02);
        }
        .gallery-img {
            height: 200px;
            object-fit: cover;
            cursor: pointer;
            transition: 0.2s ease-in-out;
        }
        .card-body {
            background-color: #f9f9f9;
        }
        .card-footer {
            background-color: #f1f1f1;
            border-top: 1px solid #ddd;
        }

        /* Modal background */
        .modal-content {
            background-color: rgba(0, 0, 0, 0.85);
            border: none;
        }

        /* Zoom effect */
        #modalZoomImg {
            transition: transform 0.3s ease;
            cursor: zoom-in;
            max-width: 100%;
            max-height: 80vh;
            margin: auto;
            display: block;
        }

        #modalZoomImg.zoomed {
            transform: scale(2);
            cursor: zoom-out;
        }
    </style>
</head>
<body>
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

<div class="container-fluid hero-section text-center">
    <h1>Irrigation Management</h1>
    <p class="lead">Get crop-wise irrigation schedules, water-saving tips, and best practices for efficient water use.</p>
</div>

<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div class="input-group w-100 w-md-50 mb-3 mb-md-0">
            <input type="text" class="form-control" id="searchInput" placeholder="Search by crop, method, or description">
            <div class="input-group-append">
                <span class="input-group-text">🔍</span>
            </div>
        </div>
    </div>

    <div class="row" id="galleryContainer">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4 mb-4 irrigation-card">
                <div class="gallery-card">
                    <img src="data:image/jpeg;base64,<?= base64_encode($row['image']) ?>"
                         class="w-100 gallery-img"
                         data-img="data:image/jpeg;base64,<?= base64_encode($row['image']) ?>"
                         alt="<?= htmlspecialchars($row['crop_name']) ?>">

                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['crop_name']) ?> - <?= htmlspecialchars($row['method']) ?></h5>
                        <p><strong>Frequency:</strong> <?= htmlspecialchars($row['frequency']) ?></p>
                        <p><strong>Duration:</strong> <?= htmlspecialchars($row['duration']) ?></p>
                        <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Modal for image zoom -->
<div class="modal fade" id="zoomModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <img id="modalZoomImg" src="" alt="Zoomed Image">
        </div>
    </div>
</div>

<!-- Footer -->
<div class="footer text-center p-3" style="background-color: #f1f1f1;">
    &copy; 2025 KrishiMitra. All rights reserved.
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    // Search filter
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const filter = this.value.toLowerCase();
        document.querySelectorAll('.irrigation-card').forEach(card => {
            const title = card.querySelector('.card-title').textContent.toLowerCase();
            const desc = card.querySelector('.card-text').textContent.toLowerCase();
            card.style.display = (title.includes(filter) || desc.includes(filter)) ? 'block' : 'none';
        });
    });

    // Image modal trigger
    $('.gallery-img').on('click', function () {
        const imgSrc = $(this).attr('data-img');
        $('#modalZoomImg').attr('src', imgSrc).removeClass('zoomed');
        $('#zoomModal').modal('show');
    });

    // Toggle zoom class on modal image click
    $('#modalZoomImg').on('click', function () {
        $(this).toggleClass('zoomed');
    });
</script>
</body>
</html>
