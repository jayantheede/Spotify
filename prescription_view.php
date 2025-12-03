<?php
require 'config.php';
require_login();

$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: prescriptions.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM prescriptions WHERE prescription_id = ?');
$stmt->execute([$id]);
$prescription = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$prescription) {
    header('Location: prescriptions.php');
    exit;
}

$stmt_med = $pdo->prepare('SELECT * FROM prescription_medicines WHERE prescription_id = ?');
$stmt_med->execute([$id]);
$medicines = $stmt_med->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Prescription <?= htmlspecialchars($id) ?> - Hey Doc!</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <nav class="bg-teal-600 p-4 text-white flex justify-between">
    <div class="font-bold text-xl">Prescription Details</div>
    <a href="prescriptions.php">Back to List</a>
  </nav>

  <main class="p-6 max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6 space-y-4">
      <div class="flex justify-between">
        <div>
          <h2 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($prescription['patient_name']) ?></h2>
          <p class="text-gray-600"><?= htmlspecialchars($prescription['patient_phone']) ?></p>
        </div>
        <div class="text-right">
          <p class="text-sm text-gray-500">Prescription ID</p>
          <p class="font-semibold"><?= htmlspecialchars($prescription['prescription_id']) ?></p>
          <p class="text-sm text-gray-500"><?= htmlspecialchars($prescription['prescription_date']) ?></p>
        </div>
      </div>

      <div>
        <h3 class="font-semibold text-gray-800 mb-1">Diagnosis</h3>
        <p class="text-gray-700"><?= nl2br(htmlspecialchars($prescription['diagnosis'])) ?></p>
      </div>

      <div>
        <h3 class="font-semibold text-gray-800 mb-1">Medicines</h3>
        <div class="space-y-3">
          <?php foreach ($medicines as $medicine): ?>
          <div class="border rounded p-3">
            <div class="font-semibold text-gray-800"><?= htmlspecialchars($medicine['name']) ?></div>
            <div class="text-sm text-gray-700">
              Potency: <?= htmlspecialchars($medicine['potency']) ?>
              | Dosage: <?= htmlspecialchars($medicine['dosage']) ?>
              | Duration: <?= htmlspecialchars($medicine['duration']) ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <?php if ($prescription['instructions']): ?>
      <div>
        <h3 class="font-semibold text-gray-800 mb-1">Instructions</h3>
        <p class="text-gray-700"><?= nl2br(htmlspecialchars($prescription['instructions'])) ?></p>
      </div>
      <?php endif; ?>

      <?php if ($prescription['notes']): ?>
      <div>
        <h3 class="font-semibold text-gray-800 mb-1">Notes</h3>
        <p class="text-gray-700"><?= nl2br(htmlspecialchars($prescription['notes'])) ?></p>
      </div>
      <?php endif; ?>

      <div class="pt-4 border-t flex gap-3">
        <a href="prescriptions.php" class="bg-gray-500 text-white px-4 py-2 rounded">Back</a>
        <a href="prescription_print.php?id=<?= urlencode($id) ?>" target="_blank"
           class="bg-green-600 text-white px-4 py-2 rounded">Print</a>
      </div>
    </div>
  </main>
</body>
</html>


