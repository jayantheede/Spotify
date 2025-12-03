<?php
// One-time script to ensure a default doctor account exists.
// Usage: php seed_default_doctor.php

require __DIR__ . '/config.php';

// Default credentials
$username = 'admin';
$plainPassword = 'admin123';
$name = 'Admin Doctor';

$existing = $doctors_collection->findOne(['username' => $username]);

if ($existing) {
    echo "Doctor '{$username}' already exists.\n";
    exit(0);
}

$passwordHash = password_hash($plainPassword, PASSWORD_BCRYPT);

$insertResult = $doctors_collection->insertOne([
    'username'       => $username,
    'password_hash'  => $passwordHash,
    'name'           => $name,
    'created_at'     => new MongoDB\BSON\UTCDateTime(),
]);

echo "Created default doctor '{$username}' with id: " . (string) $insertResult->getInsertedId() . "\n";


