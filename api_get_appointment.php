<?php
require 'config.php';
require_login();

header('Content-Type: application/json');
$appointment_id = $_GET['id'] ?? '';

if (!$appointment_id) {
    echo json_encode(['error' => 'Missing appointment id']);
    exit;
}

$appointment = $appointments_collection->findOne(['appointment_id' => $appointment_id]);

if (!$appointment) {
    echo json_encode(['error' => 'Appointment not found']);
} else {
    // Convert BSON document to plain array
    $data = iterator_to_array($appointment);
    echo json_encode($data);
}


