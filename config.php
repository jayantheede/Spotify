<?php
// Shared configuration and helpers for Hey Doc PHP port.
session_start();

// --- MongoDB configuration (match your Flask app) ---
// Requires: php-mongodb extension and MongoDB PHP library (MongoDB\Client).
// Connection string copied from app.py:
// client = MongoClient("mongodb+srv://varma:varma1225@varma.f5zdh.mongodb.net/?retryWrites=true&w=majority&appName=varma")
require_once __DIR__ . '/vendor/autoload.php'; // adjust if your autoload path is different

use MongoDB\Client;

$mongoClient = new Client(
    'mongodb+srv://varma:varma1225@varma.f5zdh.mongodb.net/?retryWrites=true&w=majority&appName=varma'
);
$mongoDb = $mongoClient->selectDatabase('hospital_bot');

// Collections (names match Python code)
$doctors_collection       = $mongoDb->selectCollection('doctor');
$appointments_collection  = $mongoDb->selectCollection('appointments');
$prescriptions_collection = $mongoDb->selectCollection('prescriptions');
$blocked_slots_collection = $mongoDb->selectCollection('blocked_slots');
$loc_aval_collection      = $mongoDb->selectCollection('LocAval');
$branches_collection      = $mongoDb->selectCollection('branch');

function require_login(): void
{
    if (empty($_SESSION['doctor_username'])) {
        header('Location: login.php');
        exit;
    }
}

function normalize_indian_phone(string $raw): array
{
    $digits = preg_replace('/\D+/', '', $raw);
    if (str_starts_with($digits, '0')) {
        $digits = substr($digits, 1);
    } elseif (str_starts_with($digits, '91') && strlen($digits) > 10) {
        $digits = substr($digits, 2);
    }
    if (strlen($digits) !== 10) {
        return [null, 'Enter a valid 10-digit phone number.'];
    }
    return ['+91' . $digits, null];
}

function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function flash(?string $key = null): mixed
{
    if ($key === null) {
        $messages = $_SESSION['flash'] ?? [];
        $_SESSION['flash'] = [];
        return $messages;
    }
    if (!empty($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}


