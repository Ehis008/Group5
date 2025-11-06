<?php
header('Content-Type: application/json');
require __DIR__ . '/config/db-connect.php';

$service_id = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;
if ($service_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid service id']);
    exit;
}

try {
    // Ensure items table exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS service_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        service_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) DEFAULT 0,
        
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $stmt = $pdo->prepare("SELECT id, title, description, price FROM service_items WHERE service_id = ? ORDER BY id ASC");
    $stmt->execute([$service_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // If no items found, return a sensible default list based on service name
    if (empty($items)) {
        $s = $pdo->prepare("SELECT service_name FROM services WHERE id = ?");
        $s->execute([$service_id]);
        $service = $s->fetch(PDO::FETCH_ASSOC);
        $name = strtolower($service['service_name'] ?? '');
        $defaults = [];
        if (strpos($name, 'rest') !== false || strpos($name, 'food') !== false) {
            $defaults = [
                ['title' => 'Catering Service', 'description' => 'Full catering for events and meetings.', 'price' => '50000.00'],
                ['title' => 'A la Carte Food Service', 'description' => 'Order from our chef selection.', 'price' => '0.00'],
                ['title' => 'Buffet Service', 'description' => 'Buffet for groups and conferences.', 'price' => '25000.00'],
            ];
        } elseif (strpos($name, 'gym') !== false || strpos($name, 'fitness') !== false) {
            $defaults = [
                ['title' => 'Personal Training', 'description' => 'One-on-one training sessions.', 'price' => '8000.00'],
                ['title' => 'Group Class', 'description' => 'Yoga, HIIT and strength classes.', 'price' => '2000.00'],
                ['title' => 'Nutrition Plan', 'description' => 'Personalized diet plan.', 'price' => '5000.00'],
            ];
        } else {
            $defaults = [
                ['title' => 'Standard Service', 'description' => 'General service for this category.', 'price' => '0.00']
            ];
        }
        echo json_encode(['success' => true, 'items' => $defaults, 'from_defaults' => true]);
        exit;
    }

    echo json_encode(['success' => true, 'items' => $items, 'from_defaults' => false]);
    exit;
} catch (Exception $e) {
    error_log('service-items error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Server error']);
    exit;
}
