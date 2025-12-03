<?php
require 'config.php';
require_login();

$appointment_id = $_GET['id'] ?? '';
$status = $_GET['status'] ?? '';
$valid_statuses = ['confirmed', 'pending', 'cancelled', 'checked_in', 'booked', 'completed'];

if (!$appointment_id || !in_array($status, $valid_statuses, true)) {
    header('Location: dashboard.php');
    exit;
}

// Update in MongoDB, similar to Flask /update_appointment_status
$appointments_collection->updateOne(
    ['appointment_id' => $appointment_id],
    ['$set' => ['status' => $status]]
);

set_flash('success', "Status for {$appointment_id} updated to {$status}.");
header('Location: dashboard.php');
exit;


