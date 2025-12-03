<?php
require 'config.php';
require_login();

$appointment_id = $_GET['id'] ?? '';
if (!$appointment_id) {
    header('Location: dashboard.php');
    exit;
}

$appointment = $appointments_collection->findOne(['appointment_id' => $appointment_id]);
if (!$appointment) {
    set_flash('error', 'Appointment not found.');
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$success = flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $location = trim($_POST['location'] ?? ($appointment['location'] ?? 'Hyderabad'));
    $date_iso = $_POST['date'] ?? ''; // HTML date
    $time     = $_POST['time'] ?? ($appointment['time'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $symptoms = trim($_POST['symptoms'] ?? '');

    [$norm_phone, $phone_err] = normalize_indian_phone($phone);
    if ($phone_err) {
        $errors[] = $phone_err;
    }
    if (!$name || !$date_iso || !$time) {
        $errors[] = 'Name, date and time are required.';
    }

    // Convert HTML date to DD-MM-YYYY for storage
    $date_display = $date_iso;
    if ($date_iso) {
        try {
            $dt = new DateTime($date_iso);
            $date_display = $dt->format('d-m-Y');
        } catch (Exception $e) {
        }
    }

    // Slot conflict check excluding current appointment
    if (!$errors) {
        $conflict = $appointments_collection->findOne([
            'date'           => $date_display,
            'time'           => $time,
            'location'       => $location,
            'appointment_id' => ['$ne' => $appointment_id],
        ]) ?? $blocked_slots_collection->findOne([
            'date'     => $date_display,
            'time'     => $time,
            'location' => $location,
        ]);

        if ($conflict) {
            $errors[] = "The slot {$date_display} {$time} is unavailable (booked/blocked). Please choose a different time.";
        } else {
            $appointments_collection->updateOne(
                ['appointment_id' => $appointment_id],
                ['$set' => [
                    'name'     => $name,
                    'phone'    => $norm_phone,
                    'email'    => $email,
                    'location' => $location,
                    'date'     => $date_display,
                    'time'     => $time,
                    'address'  => $address,
                    'symptoms' => $symptoms,
                ]]
            );
            set_flash('success', 'Appointment updated.');
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Appointment - Hey Doc!</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <nav class="bg-teal-600 p-4 text-white flex justify-between">
    <div class="font-bold text-xl">Edit Appointment</div>
    <a href="dashboard.php">Back to Dashboard</a>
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
        <label class="block text-gray-700 mb-1">Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($appointment['name']) ?>"
               class="w-full border rounded px-3 py-2" required>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Phone</label>
        <input type="text" name="phone"
               value="<?= htmlspecialchars(preg_replace('/^\+91/', '', $appointment['phone'])) ?>"
               class="w-full border rounded px-3 py-2" required>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($appointment['email']) ?>"
               class="w-full border rounded px-3 py-2">
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-gray-700 mb-1">Date</label>
          <input type="date" name="date" value="<?= htmlspecialchars($appointment['date']) ?>"
                 class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
          <label class="block text-gray-700 mb-1">Time</label>
          <input type="time" name="time" value="<?= htmlspecialchars($appointment['time']) ?>"
                 class="w-full border rounded px-3 py-2" required>
        </div>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Location</label>
        <input type="text" name="location" value="<?= htmlspecialchars($appointment['location']) ?>"
               class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Address</label>
        <textarea name="address" rows="2" class="w-full border rounded px-3 py-2"><?= htmlspecialchars($appointment['address']) ?></textarea>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Symptoms</label>
        <textarea name="symptoms" rows="3" class="w-full border rounded px-3 py-2"><?= htmlspecialchars($appointment['symptoms']) ?></textarea>
      </div>
      <button type="submit"
              class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
        Update Appointment
      </button>
    </form>
  </main>
</body>
</html>


