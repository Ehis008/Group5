<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
require __DIR__ . '/config/db-connect.php';

// Log the incoming request
error_log('Booking request received: ' . json_encode($_POST));

try {
    // Read POST data
    $room_id = isset($_POST['room_id']) ? (int)$_POST['room_id'] : null;
    $room_type = isset($_POST['room_type']) ? trim($_POST['room_type']) : '';
    $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $check_in = isset($_POST['check_in']) ? trim($_POST['check_in']) : '';
    $check_out = isset($_POST['check_out']) ? trim($_POST['check_out']) : '';
    $guests = isset($_POST['guests']) ? (int)$_POST['guests'] : 0;
    $special_requests = isset($_POST['special_requests']) ? trim($_POST['special_requests']) : '';

    // Log sanitized data
    error_log('Sanitized booking data: ' . json_encode([
        'room_id' => $room_id,
        'room_type' => $room_type,
        'price' => $price,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'check_in' => $check_in,
        'check_out' => $check_out,
        'guests' => $guests
    ]));

    // Basic validation
    $errors = [];
    if (!$room_id) $errors[] = 'Room ID is required';
    if (empty($room_type)) $errors[] = 'Room type is required';
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
    if (empty($phone)) $errors[] = 'Phone is required';
    if (empty($check_in)) $errors[] = 'Check-in date is required';
    if (empty($check_out)) $errors[] = 'Check-out date is required';
    if (!$guests) $errors[] = 'Number of guests is required';

    if (!empty($errors)) {
        error_log('Validation errors: ' . implode(', ', $errors));
        echo json_encode(['success' => false, 'error' => implode(', ', $errors)]);
        exit;
    }

    // Ensure bookings table exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        room_id INT NOT NULL,
        room_type VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL DEFAULT 0,
        guest_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        check_in_date DATE NOT NULL,
        check_out_date DATE NOT NULL,
        num_guests INT NOT NULL,
        special_requests TEXT,
        booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status VARCHAR(50) DEFAULT 'pending'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Insert booking
    $stmt = $pdo->prepare("INSERT INTO bookings (
        room_id, room_type, price, guest_name, email, phone, 
        check_in_date, check_out_date, num_guests, special_requests
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $result = $stmt->execute([
        $room_id, $room_type, $price, $name, $email, $phone,
        $check_in, $check_out, $guests, $special_requests
    ]);

    if (!$result) {
        $error = $stmt->errorInfo();
        error_log('Database error: ' . json_encode($error));
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $error[2]]);
        exit;
    }

    $bookingId = $pdo->lastInsertId();
    error_log('Booking saved successfully. ID: ' . $bookingId);
    // Send admin notification email (fallback to Formspree)
    $adminEmail = 'muhammedtahirukamil27@gmail.com';
    $subject = "New Booking (#$bookingId) - " . ($room_type ?: 'Room');
    $message = "A new booking has been received:\n\n" .
               "Booking ID: $bookingId\n" .
               "Room: $room_type\n" .
               "Price: $price\n" .
               "Name: $name\n" .
               "Email: $email\n" .
               "Phone: $phone\n" .
               "Check-in: $check_in\n" .
               "Check-out: $check_out\n" .
               "Guests: $guests\n" .
               "Special requests: $special_requests\n";

    $headers = [];
    $headers[] = 'From: no-reply@ggkhotel.local';
    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $email;
    }
    $headers[] = 'Content-Type: text/plain; charset=utf-8';

    $mailSent = false;
    try {
        // Suppress errors; mail may not be configured on local dev
        $mailSent = @mail($adminEmail, $subject, $message, implode("\r\n", $headers));
        error_log('Admin mail sent: ' . ($mailSent ? 'yes' : 'no'));
    } catch (Exception $me) {
        error_log('Mail send error: ' . $me->getMessage());
    }

    // Also forward the booking to FormSubmit (server-side) so you receive the email via FormSubmit
    // FormSubmit expects form-encoded data posted to https://formsubmit.co/<your-email>
    $formsubmitEndpoint = 'https://formsubmit.co/muhammedtahirukamil27@gmail.com';
    $formData = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'check_in' => $check_in,
        'check_out' => $check_out,
        'guests' => $guests,
        'special_requests' => $special_requests,
        'room_id' => $room_id,
        'room_type' => $room_type,
        'price' => $price,
        '_subject' => "New Room Booking - " . ($room_type ?: 'Room'),
        '_replyto' => $email,
        '_captcha' => 'false'
    ];

    $formSubmitSent = false;
    $formSubmitHttpCode = null;
    $formSubmitRespSnippet = '';
    try {
        $payload = http_build_query($formData);
        if (function_exists('curl_version')) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $formsubmitEndpoint);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/x-www-form-urlencoded',
                'User-Agent: GGKBooking/1.0'
            ]);
            $resp = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);
            $formSubmitHttpCode = $httpCode;
            $formSubmitRespSnippet = is_string($resp) ? substr($resp, 0, 500) : '';
            error_log('FormSubmit response code: ' . $httpCode . ' resp len=' . strlen($resp));
            if ($httpCode >= 200 && $httpCode < 400) {
                $formSubmitSent = true;
            } else {
                error_log('FormSubmit POST failed: ' . $curlErr . ' resp:' . $formSubmitRespSnippet);
            }
        } else {
            // fallback to file_get_contents
            $opts = ['http' => [
                'method' => 'POST',
                'header' => "Content-type: application/x-www-form-urlencoded\r\nUser-Agent: GGKBooking/1.0\r\n",
                'content' => $payload,
                'timeout' => 10,
            ]];
            $context = stream_context_create($opts);
            $resp = @file_get_contents($formsubmitEndpoint, false, $context);
            if ($resp !== false) {
                $formSubmitSent = true;
                $formSubmitRespSnippet = substr($resp, 0, 500);
            } else {
                error_log('FormSubmit fallback POST failed');
            }
        }
    } catch (Exception $e) {
        error_log('FormSubmit POST exception: ' . $e->getMessage());
    }

    echo json_encode([
        'success' => true,
        'booking_id' => $bookingId,
        'email_sent' => $mailSent,
        'formsubmit_sent' => $formSubmitSent,
        'formsubmit_http_code' => $formSubmitHttpCode,
        'formsubmit_response_snippet' => $formSubmitRespSnippet
    ]);
    exit;

} catch (Exception $e) {
    error_log('Booking error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
    exit;
}