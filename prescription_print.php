<?php
require 'config.php';
require_login();

$id = $_GET['id'] ?? '';
if (!$id) {
    exit('Missing prescription id');
}

$stmt = $pdo->prepare('SELECT * FROM prescriptions WHERE prescription_id = ?');
$stmt->execute([$id]);
$prescription = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$prescription) {
    exit('Prescription not found');
}

$stmt_med = $pdo->prepare('SELECT * FROM prescription_medicines WHERE prescription_id = ?');
$stmt_med->execute([$id]);
$medicines = $stmt_med->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Prescription - <?= htmlspecialchars($prescription['patient_name']) ?></title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
    .medicine { border: 1px solid #ddd; padding: 10px; margin-bottom: 10px; border-radius: 4px; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body>
  <div class="header">
    <h1>Hey Doc!</h1>
    <div>Prescription</div>
  </div>

  <p><strong>Patient:</strong> <?= htmlspecialchars($prescription['patient_name']) ?></p>
  <p><strong>Phone:</strong> <?= htmlspecialchars($prescription['patient_phone']) ?></p>
  <p><strong>Date:</strong> <?= htmlspecialchars($prescription['prescription_date']) ?></p>
  <p><strong>ID:</strong> <?= htmlspecialchars($prescription['prescription_id']) ?></p>

  <h3>Diagnosis</h3>
  <p><?= nl2br(htmlspecialchars($prescription['diagnosis'])) ?></p>

  <h3>Medicines</h3>
  <?php foreach ($medicines as $medicine): ?>
  <div class="medicine">
    <strong><?= htmlspecialchars($medicine['name']) ?></strong><br>
    Potency: <?= htmlspecialchars($medicine['potency']) ?> |
    Dosage: <?= htmlspecialchars($medicine['dosage']) ?> |
    Duration: <?= htmlspecialchars($medicine['duration']) ?>
  </div>
  <?php endforeach; ?>

  <?php if ($prescription['instructions']): ?>
  <h3>Instructions</h3>
  <p><?= nl2br(htmlspecialchars($prescription['instructions'])) ?></p>
  <?php endif; ?>

  <?php if ($prescription['notes']): ?>
  <h3>Notes</h3>
  <p><?= nl2br(htmlspecialchars($prescription['notes'])) ?></p>
  <?php endif; ?>

  <div class="no-print" style="margin-top: 20px;">
    <button onclick="window.print()">Print</button>
  </div>
</body>
</html>


