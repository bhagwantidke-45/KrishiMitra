
<?php
$conn = new mysqli("localhost", "root", "", "krishimitra");
$sql = "SELECT * FROM irrigation_methods ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Irrigation Method</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .preview-img {
            max-width: 100%;
            height: auto;
            margin-top: 10px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class="container mt-4 mb-5">
    <h3 class="text-center mb-4">➕ Add New Irrigation Method</h3>
    <form action="uploadirrigation.php" method="POST" enctype="multipart/form-data" class="p-4 shadow-sm rounded bg-light">
        <div class="form-group">
            <label>Crop Name</label>
            <input type="text" name="crop_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Irrigation Method</label>
            <input type="text" name="method" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Frequency</label>
            <input type="text" name="frequency" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Duration</label>
            <input type="text" name="duration" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Upload Image</label>
            <input type="file" name="image" class="form-control-file" accept="image/*" onchange="previewImage(event)" required>
            <img id="preview" class="preview-img d-none" alt="Image Preview">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Upload</button>
    </form>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const preview = document.getElementById('preview');
            preview.src = reader.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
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
    </style>


<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <h3 class="mb-3 mb-md-0">Irrigation Management Gallery</h3>
        <div class="input-group w-100 w-md-50 mb-3 mb-md-0">
            <input type="text" class="form-control" id="searchInput" placeholder="Search by crop, method, or description">
            <div class="input-group-append">
                <span class="input-group-text">🔍</span>
            </div>
        </div>
        <a href="addirrigation.php" class="btn btn-success ml-md-3">➕ Add New</a>
    </div>

    <div class="row" id="galleryContainer">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4 mb-4 irrigation-card">
                <div class="gallery-card">
                    <img src="data:image/jpeg;base64,<?= base64_encode($row['image']) ?>" 
                         class="w-100 gallery-img" 
                         data-toggle="modal" 
                         data-target="#zoomModal" 
                         data-img="data:image/jpeg;base64,<?= base64_encode($row['image']) ?>"
                         alt="<?= htmlspecialchars($row['crop_name']) ?>">

                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['crop_name']) ?> - <?= htmlspecialchars($row['method']) ?></h5>
                        <p><strong>Frequency:</strong> <?= htmlspecialchars($row['frequency']) ?></p>
                        <p><strong>Duration:</strong> <?= htmlspecialchars($row['duration']) ?></p>
                        <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
                    </div>
                    <div class="card-footer text-center">
                        <a href="editirrigation.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning mr-2">✏️ Edit</a>
                        <a href="deleteirrigation.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">🗑 Delete</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Zoom Modal -->
<div class="modal fade" id="zoomModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <img id="modalZoomImg" src="" class="img-fluid rounded shadow">
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    // 🔍 Search filter logic
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const filter = this.value.toLowerCase();
        const cards = document.querySelectorAll('.irrigation-card');

        cards.forEach(card => {
            const title = card.querySelector('.card-title').textContent.toLowerCase();
            const desc = card.querySelector('.card-text').textContent.toLowerCase();

            card.style.display = (title.includes(filter) || desc.includes(filter)) ? 'block' : 'none';
        });
    });

    // 🖼️ Zoom image modal
    $(document).on("click", ".gallery-img", function () {
        let imgSrc = $(this).attr("data-img");
        $("#modalZoomImg").attr("src", imgSrc);
    });
</script>


</body>
</html>
