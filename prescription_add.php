<?php
require 'config.php';
require_login();

$errors = [];
$success = flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name  = trim($_POST['patient_name'] ?? '');
    $patient_phone = trim($_POST['patient_phone'] ?? '');
    $date          = $_POST['prescription_date'] ?? date('Y-m-d');
    $diagnosis     = trim($_POST['diagnosis'] ?? '');
    $instructions  = trim($_POST['instructions'] ?? '');
    $notes         = trim($_POST['notes'] ?? '');
    $medicine_name     = trim($_POST['medicine_name'] ?? '');
    $medicine_potency  = trim($_POST['medicine_potency'] ?? '');
    $medicine_dosage   = trim($_POST['medicine_dosage'] ?? '');
    $medicine_duration = trim($_POST['medicine_duration'] ?? '');

    [$norm_phone, $phone_err] = normalize_indian_phone($patient_phone);
    if ($phone_err) {
        $errors[] = $phone_err;
    }
    if (!$patient_name || !$diagnosis || !$medicine_name) {
        $errors[] = 'Patient, diagnosis, and at least one medicine are required.';
    }

    if (!$errors) {
        $date_display = date('d-m-Y', strtotime($date));
        $date_str = date('Ymd');
        do {
            $random = str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
            $prescription_id = "PRES-{$date_str}-{$random}";
            $check = $pdo->prepare('SELECT COUNT(*) FROM prescriptions WHERE prescription_id = ?');
            $check->execute([$prescription_id]);
        } while ($check->fetchColumn() > 0);

        $insert = $pdo->prepare(
            'INSERT INTO prescriptions
            (prescription_id, patient_name, patient_phone, prescription_date, diagnosis, instructions, notes, created_at)
            VALUES (?,?,?,?,?,?,?,NOW())'
        );
        $insert->execute([
            $prescription_id,
            $patient_name,
            $norm_phone,
            $date_display,
            $diagnosis,
            $instructions,
            $notes
        ]);

        $insert_med = $pdo->prepare(
            'INSERT INTO prescription_medicines
            (prescription_id, name, potency, dosage, duration)
            VALUES (?,?,?,?,?)'
        );
        $insert_med->execute([
            $prescription_id,
            $medicine_name,
            $medicine_potency,
            $medicine_dosage,
            $medicine_duration
        ]);

        set_flash('success', "Prescription {$prescription_id} created.");
        header('Location: prescriptions.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Prescription - Hey Doc!</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <nav class="bg-teal-600 p-4 text-white flex justify-between">
    <div class="font-bold text-xl">Add Prescription</div>
    <a href="prescriptions.php">Back to Prescriptions</a>
  </nav>

  <main class="p-6 max-w-2xl mx-auto">
    <?php if ($errors): ?>
      <div class="mb-4 text-sm p-3 rounded bg-red-100 text-red-800">
        <?php foreach ($errors as $e): ?>
          <div><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="mb-4 text-sm p-3 rounded bg-green-100 text-green-800">
        <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-6 rounded shadow space-y-4">
      <div>
        <label class="block text-gray-700 mb-1">Patient Name</label>
        <input type="text" name="patient_name" required class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Patient Phone</label>
        <input type="text" name="patient_phone" required class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Prescription Date</label>
        <input type="date" name="prescription_date" value="<?= date('Y-m-d') ?>"
               class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Diagnosis</label>
        <textarea name="diagnosis" rows="2" class="w-full border rounded px-3 py-2"></textarea>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Instructions</label>
        <textarea name="instructions" rows="2" class="w-full border rounded px-3 py-2"></textarea>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Notes</label>
        <textarea name="notes" rows="2" class="w-full border rounded px-3 py-2"></textarea>
      </div>

      <h3 class="font-semibold text-gray-800 mt-4">Medicine</h3>
      <div>
        <label class="block text-gray-700 mb-1">Name</label>
        <input type="text" name="medicine_name" required class="w-full border rounded px-3 py-2">
      </div>
      <div class="grid grid-cols-3 gap-3">
        <div>
          <label class="block text-gray-700 mb-1">Potency</label>
          <input type="text" name="medicine_potency" class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-gray-700 mb-1">Dosage</label>
          <input type="text" name="medicine_dosage" class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-gray-700 mb-1">Duration</label>
          <input type="text" name="medicine_duration" class="w-full border rounded px-3 py-2">
        </div>
      </div>

      <button type="submit"
              class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
        Save Prescription
      </button>
    </form>
  </main>
</body>
</html>


