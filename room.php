<?php
require __DIR__ . '/config/db-connect.php';

$room = null;
$error = '';

if (isset($_GET['room_id']) && !empty($_GET['room_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$_GET['room_id']]);
        $room = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "Error fetching room details.";
        error_log($e->getMessage());
    }
}

// Helper to pick a column name from candidates
function pick($row, $candidates) {
    foreach ($candidates as $c) {
        if (isset($row[$c]) && $row[$c] !== null) return $row[$c];
    }
    return '';
}

include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Details</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <style>
        .room-details { padding: 40px 0; }
        .room-image {
            height: 300px;
            object-fit: cover;
            border-radius: 12px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .gallery-image {
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .gallery-image:hover {
            transform: scale(1.03);
        }
        .amenities-list {
            list-style: none;
            padding: 0;
        }
        .amenities-list li {
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .amenities-list li:last-child {
            border-bottom: none;
        }
        .feature-icon {
            color: #ffcc00;
            margin-right: 10px;
        }
    </style>
</head>
<body class="bg-dark text-white">
    <div class="container room-details">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($room): ?>
            <?php
                $title = htmlspecialchars($room['room_type']);
                $desc = htmlspecialchars($room['description']);
                $price = $room['price_per_night'];
                $priceFormatted = $price !== '' ? number_format((float)$price, 0) : '';
                $isAvailable = isset($room['availability_status']) && (int)$room['availability_status'] === 1;
                $amenities = htmlspecialchars($room['room_amenities']);

                // Main featured image
                $mainImage = !empty($room['featured_image']) 
                    ? 'assets/images/' . ltrim($room['featured_image'], '/\\') 
                    : 'https://via.placeholder.com/800x600?text=No+Image';

                // Gallery images
                $galleryImages = [];
                if (!empty($room['gallery_images'])) {
                    $images = explode(',', $room['gallery_images']);
                    foreach ($images as $img) {
                        $img = trim($img);
                        if (!empty($img)) {
                            $galleryImages[] = 'assets/images/' . ltrim($img, '/\\');
                        }
                    }
                }

                // Combine: main image + gallery (avoid duplicates)
                $allImages = [$mainImage];
                foreach ($galleryImages as $img) {
                    if ($img !== $mainImage) {
                        $allImages[] = $img;
                    }
                }
            ?>
            
            <div class="row g-4">
                <!-- Image Gallery -->
                <div class="col-md-6">
                    <!-- Main Image -->
                    <div class="mb-3">
                        <img 
                            id="mainRoomImage" 
                            src="<?= htmlspecialchars($allImages[0]) ?>" 
                            class="room-image shadow w-100" 
                            alt="<?= $title ?>"
                            onerror="this.src='https://via.placeholder.com/800x600?text=No+Image'"
                        >
                    </div>

                    <!-- Thumbnail Gallery (only if more than 1 image) -->
                    <?php if (count($allImages) > 1): ?>
                    <div class="row g-2">
                        <?php foreach ($allImages as $index => $imgUrl): ?>
                            <div class="col-3">
                                <img 
                                    src="<?= htmlspecialchars($imgUrl) ?>" 
                                    class="gallery-image w-100" 
                                    alt="<?= $title ?> - <?= $index + 1 ?>"
                                    onclick="document.getElementById('mainRoomImage').src = this.src"
                                    onerror="this.src='https://via.placeholder.com/200x200?text=Thumb'"
                                >
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Room Info -->
                <div class="col-md-6">
                    <h1 class="text-warning mb-3"><?= $title ?></h1>
                    
                    <?php if ($isAvailable): ?>
                        <span class="badge bg-success mb-3">Available</span>
                    <?php else: ?>
                        <span class="badge bg-danger mb-3">Not Available</span>
                    <?php endif; ?>

                    <?php if ($priceFormatted !== ''): ?>
                        <h3 class="text-warning mb-4">₦<?= htmlspecialchars($priceFormatted) ?> <small class="text-light">/ night</small></h3>
                    <?php endif; ?>

                    <p class="lead mb-4"><?= $desc ?></p>

                    <h4 class="text-warning mb-3">Room Amenities</h4>
                    <p class="mb-4"><?= $amenities ?></p>

                    <?php if ($isAvailable): ?>
                        <button type="button" class="btn btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#bookingModal">
                            Book Now
                        </button>
                    <?php endif; ?>
                </div>
            </div>

        <?php else: ?>
            <div class="alert alert-warning">Room not found.</div>
        <?php endif; ?>
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title text-warning" id="bookingModalLabel">Book Room: <?= $title ?? 'Room' ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="bookingForm" action="https://formsubmit.co/muhammedtahirukamil27@gmail.com" method="POST">
                   
                        <!-- use relative redirect to avoid hostname/folder typos -->
                        <input type="hidden" name="_next" value="booking-success.php">

                        <input type="hidden" name="_subject" value="New Room Booking - <?= htmlspecialchars($room['room_type'] ?? '') ?>">
                        <input type="hidden" name="room_id" value="<?= htmlspecialchars($room['id'] ?? '') ?>">
                        <input type="hidden" name="room_type" value="<?= htmlspecialchars($room['room_type'] ?? '') ?>">
                        <input type="hidden" name="price" value="<?= htmlspecialchars($room['price_per_night'] ?? '') ?>">
                        <input type="hidden" name="_cc" value="muhammedtahirukamil27@gmail.com">
                        <input type="hidden" name="_replyto" id="_replyto" value="">

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control bg-dark text-white" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control bg-dark text-white" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control bg-dark text-white" id="phone" name="phone" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="check_in" class="form-label">Check-in Date</label>
                                <input type="date" class="form-control bg-dark text-white" id="check_in" name="check_in" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="check_out" class="form-label">Check-out Date</label>
                                <input type="date" class="form-control bg-dark text-white" id="check_out" name="check_out" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="guests" class="form-label">Number of Guests</label>
                            <select class="form-select bg-dark text-white" id="guests" name="guests" required>
                                <option value="">Select number of guests</option>
                                <option value="1">1 Person</option>
                                <option value="2">2 People</option>
                                <option value="3">3 People</option>
                                <option value="4">4 People</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="special_requests" class="form-label">Special Requests (Optional)</label>
                            <textarea class="form-control bg-dark text-white" id="special_requests" name="special_requests" rows="3"></textarea>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-warning">Confirm Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        const checkIn = document.getElementById('check_in');
        const checkOut = document.getElementById('check_out');
        if (checkIn && checkOut) {
            checkIn.min = today;
            checkOut.min = today;
            checkIn.addEventListener('change', function() {
                checkOut.min = this.value;
                if (checkOut.value < this.value) checkOut.value = this.value;
            });
        }

        const form = document.getElementById('bookingForm');
        if (!form) return;

        function handleBookingSubmit(e) {
            e.preventDefault();
            let alertDiv = form.querySelector('.alert');
            if (!alertDiv) {
                alertDiv = document.createElement('div');
                alertDiv.className = 'alert mt-3';
                form.appendChild(alertDiv);
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.dataset.origText = submitBtn.innerText;
                submitBtn.innerText = 'Saving...';
            }

            const formData = new FormData(form);
            const emailEl = document.getElementById('email');
            if (emailEl) {
                document.getElementById('_replyto').value = emailEl.value;
            }

            fetch('booking-save.php', {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json' }
            })
            .then(async res => {
                const text = await res.text();
                try {
                    return JSON.parse(text);
                } catch (e) {
                    throw new Error('Invalid server response');
                }
            })
            .then(json => {
                if (json && json.success) {
                    if (submitBtn) submitBtn.innerText = 'Submitting...';
                    alertDiv.className = 'alert alert-success mt-3';
                    alertDiv.innerHTML = 'Successfully saved booking...';
                    form.removeEventListener('submit', handleBookingSubmit);
                    // Redirect to local success page (don't rely on third-party redirect)
                    window.location.href = '<?= "http://" . $_SERVER['HTTP_HOST'] . "/Hackahton/booking-success.php" ?>';
                } else {
                    const msg = (json && json.error) ? json.error : 'Unknown error saving booking';
                    alertDiv.className = 'alert alert-danger mt-3';
                    alertDiv.innerHTML = 'Booking failed: ' + msg;
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerText = submitBtn.dataset.origText || 'Confirm Booking';
                    }
                }
            })
            .catch(err => {
                console.error('Booking save error:', err);
                alertDiv.className = 'alert alert-danger mt-3';
                alertDiv.innerHTML = 'Server error. Please try again. Details: ' + err.message;
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerText = submitBtn.dataset.origText || 'Confirm Booking';
                }
            });
        }

        form.addEventListener('submit', handleBookingSubmit);
    });

    
    </script>
</body>
</html>