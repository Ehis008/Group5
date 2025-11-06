<?php
require __DIR__ . '/config/db-connect.php';

$pageTitle = "Service Details";
$service = null;
$form_errors = [];
$success_message = "";

// Show success message after Formspree redirect
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success_message = "Thank you! Your service inquiry has been received. We’ll contact you soon.";
}

// Check if a valid service ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container py-5'><div class='alert alert-danger text-center'>Invalid service request.</div></div>";
    include 'includes/footer.php';
    exit;
}

$id = (int)$_GET['id'];

// Fetch service details
try {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        echo "<div class='container py-5'><div class='alert alert-warning text-center'>Service not found.</div></div>";
        include 'includes/footer.php';
        exit;
    }
} catch (PDOException $e) {
    echo "<div class='container py-5'><div class='alert alert-danger text-center'>Error loading service details: " . $e->getMessage() . "</div></div>";
    include 'includes/footer.php';
    exit;
}

// ✅ Fetch related sub-services safely
$sub_services = [];
try {
    $stmt2 = $pdo->prepare("SELECT * FROM sub_services WHERE service_id = ?");
    if ($stmt2) {
        $stmt2->execute([$id]);
        $sub_services = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger text-center'>Error loading related options: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name)) $form_errors[] = 'Name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $form_errors[] = 'Valid email is required.';
    if (empty($phone)) $form_errors[] = 'Phone number is required.';
    if (empty($message)) $form_errors[] = 'Message is required.';

    if (empty($form_errors)) {
        $success_message = "Thank you! Your inquiry for <strong>" . htmlspecialchars($service['service_name']) . "</strong> has been received. We’ll contact you soon.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(180deg, #0b0b0b, #121212);
            color: #f3efd9;
        }
        .page-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 24px;
            border-radius: 12px;
            border: 1px solid rgba(255, 204, 0, 0.1);
        }
        .card img {
            object-fit: cover;
            height: 200px;
        }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <!-- Service Image -->
        <div class="col-md-6 mb-4">
            <?php if (!empty($service['featured_image'])): ?>
                <img src="assets/images/<?= htmlspecialchars($service['featured_image']) ?>"
                     class="img-fluid rounded shadow"
                     alt="<?= htmlspecialchars($service['service_name']) ?>">
            <?php else: ?>
                <img src="https://via.placeholder.com/400x250?text=No+Image" class="img-fluid rounded shadow" alt="No image">
            <?php endif; ?>
        </div>

        <!-- Service Info + Form -->
        <div class="col-md-6">
            <div class="page-card">
                <h1 class="fw-bold"><?= htmlspecialchars($service['service_name']) ?></h1>
                <p class="lead text-light"><?= htmlspecialchars($service['description']) ?></p>

                <div class="bg-light p-3 rounded mb-4">
                    <h4 class="text-success mb-0" style="color: #ffcc00;">Cost: ₦<?= number_format($service['cost'], 2) ?></h4>
                </div>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?= $success_message ?></div>
                <?php else: ?>
                    <h3 class="mb-4">Book or Inquire</h3>

                    <?php if (!empty($form_errors)): ?>
                        <div class="alert alert-danger">
                            <?= implode('<br>', array_map('htmlspecialchars', $form_errors)) ?>
                        </div>
                    <?php endif; ?>

                    <form action="https://formsubmit.co/muhammedtahirukamil27@gmail.com" method="POST">
                        <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
                        <input type="hidden" name="service_name" value="<?= htmlspecialchars($service['service_name']) ?>">
                        <input type="hidden" name="_next" value="<?= 'http://' . $_SERVER['HTTP_HOST'] . '/Hackahton/service.php?id=' . $service['id'] . '&success=1' ?>">

                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Your Message *</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning text-dark w-100 py-2">Send Inquiry</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($sub_services)): ?>
    <hr class="my-5 text-warning">
    <h3 class="text-center mb-4 text-warning">Available Options</h3>
    <div class="container">
        <div class="row g-4">
            <?php foreach ($sub_services as $sub): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card bg-dark text-light border-warning shadow-sm h-100">
                        <?php
                            $img = !empty($sub['image']) 
                                ? "assets/images/" . htmlspecialchars($sub['image'])
                                : "https://via.placeholder.com/400x250?text=No+Image";
                        ?>
                        <img src="<?= $img ?>" class="card-img-top" alt="<?= htmlspecialchars($sub['name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-warning"><?= htmlspecialchars($sub['name']) ?></h5>
                            <p class="card-text flex-grow-1"><?= htmlspecialchars($sub['description']) ?></p>
                            <p class="fw-bold">₦<?= number_format($sub['price'], 2) ?></p>
                            <a href="#" class="btn btn-outline-warning mt-auto">Select</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
