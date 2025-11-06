<?php
// Connect to database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ggk_hotel_and_suites";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get only available rooms
    $query = "SELECT * FROM rooms WHERE availability_status = 1";
    $stmt = $pdo->query($query);
    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='alert alert-danger text-center'>Database connection failed: " . htmlspecialchars($e->getMessage()) . "</div>";
    $rooms = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Available Rooms - GGK Hotel</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <style>
    body {
      background-color: #111;
      color: #fff;
    }
    .room-card {
      background: rgba(0, 0, 0, 0.85);
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.4s ease;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.5);
    }
    .room-card:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.7);
    }
    .room-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.6s ease;
    }
    .room-card:hover img {
      transform: scale(1.15);
    }
    .card-body {
      padding: 1.2rem;
    }
    .price {
      color: #ffcc00;
      font-weight: bold;
    }
    .btn-outline-light:hover {
      background-color: #ffcc00;
      color: #000;
      border-color: #ffcc00;
    }
  </style>
</head>

<?php include 'includes/header.php'; ?>

<body>
  <div class="container py-5">
    <h1 class="text-center mb-4" style="color:c">Available Rooms</h1>

    <div class="row g-4 justify-content-center">
      <?php if (!empty($rooms)): ?>
        <?php foreach ($rooms as $room): ?>
          <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
            <div class="card room-card text-white">
              <?php
                $image = !empty($room['featured_image'])
                    ? 'assets/images/' . htmlspecialchars($room['featured_image'])
                    : 'https://via.placeholder.com/400x200?text=No+Image';
              ?>
              <img src="<?= $image ?>" alt="<?= htmlspecialchars($room['room_name']) ?>" class="card-img-top">

              <div class="card-body">
                <h5 class="card-title text-uppercase"><?= htmlspecialchars($room['room_type']) ?></h5>
                <p class="card-text"><?= htmlspecialchars($room['description']) ?></p>
                <p><strong>Amenities:</strong> <?= htmlspecialchars($room['room_amenities']) ?></p>
                <p class="price">₦<?= number_format($room['price_per_night']) ?> / night</p>
                <a href="room.php?room_id=<?= urlencode($room['id']) ?>" class="btn btn-outline-light">VIEW MORE</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <p class="text-danger">No rooms available at the moment.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>
  <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
