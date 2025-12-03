<?php
require 'config.php';
require_login();

$id = $_GET['id'] ?? '';

if ($id) {
    $pdo->prepare('DELETE FROM prescription_medicines WHERE prescription_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM prescriptions WHERE prescription_id = ?')->execute([$id]);
    set_flash('success', "Prescription {$id} deleted.");
}

header('Location: prescriptions.php');
exit;


