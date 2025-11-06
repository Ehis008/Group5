<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Success - GGK Hotel</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <style>
        body {
            background-color: #111;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .success-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }
        .success-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="success-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <div class="card bg-dark text-white shadow-lg">
                        <div class="card-body p-5">
                            <i class="success-icon">✓</i>
                            <h2 class="text-warning mb-4">Booking Successful!</h2>
                            <p class="lead mb-4">Thank you for choosing GGK Hotel. Your booking request has been received.</p>
                            <p class="mb-4">We will send you a confirmation email shortly.</p>
                            <div class="mt-4">
                                <a href="rooms.php" class="btn btn-warning me-3">View More Rooms</a>
                                <a href="index.php" class="btn btn-outline-light">Return to Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking success page. Formspree email is sent from the booking form directly. -->

    <?php include 'includes/footer.php'; ?>
    <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
