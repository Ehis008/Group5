<?php
require __DIR__ . '/config/db-connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $room_type = $_POST['room_type'];

    try {
        // Save booking to database
        $stmt = $pdo->prepare("INSERT INTO bookings (name, email, phone, checkin, checkout, room_type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $checkin, $checkout, $room_type]);

        // Send admin notification email (optional)
        $subject = "New Room Booking - $room_type";
        $message = "A new booking was made:\n\nName: $name\nEmail: $email\nPhone: $phone\nCheck-in: $checkin\nCheck-out: $checkout\nRoom Type: $room_type";
        $headers = "From: noreply@yourhotel.com";

        @mail("yourhotel@gmail.com", $subject, $message, $headers);

        // Redirect to success page
        header("Location: booking-success.php");
        exit;

    } catch (PDOException $e) {
        die("Error saving booking: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}
?>
