<?php
require 'config.php';
require_login();

$errors = [];
$success = flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $location = trim($_POST['location'] ?? 'Hyderabad');
    $date_iso = $_POST['date'] ?? '';  // HTML date input (YYYY-MM-DD)
    $time     = $_POST['time'] ?? '';
    $address  = trim($_POST['address'] ?? '');
    $symptoms = trim($_POST['symptoms'] ?? '');

    [$norm_phone, $phone_err] = normalize_indian_phone($phone);
    if ($phone_err) {
        $errors[] = $phone_err;
    }
    if (!$name || !$date_iso || !$time) {
        $errors[] = 'Name, date and time are required.';
    }

    // Convert date to DD-MM-YYYY for storage (to match Flask)
    $date_display = $date_iso;
    if ($date_iso) {
        try {
            $dt = new DateTime($date_iso);
            $date_display = $dt->format('d-m-Y');
        } catch (Exception $e) {
            // leave as-is
        }
    }

    // Prevent booking in the past (compare DD-MM-YYYY as in Flask)
    $today_display = (new DateTime())->format('d-m-Y');
    $d1 = DateTime::createFromFormat('d-m-Y', $date_display);
    $d2 = DateTime::createFromFormat('d-m-Y', $today_display);
    if ($d1 && $d2 && $d1 < $d2) {
        $errors[] = 'Cannot book an appointment for a past date.';
    }

    if (!$errors) {
        // Check for existing appointment or blocked slot with same date/time/location
        $existing = $appointments_collection->findOne([
            'date'     => $date_display,
            'time'     => $time,
            'location' => $location,
        ]) ?? $blocked_slots_collection->findOne([
            'date'     => $date_display,
            'time'     => $time,
            'location' => $location,
        ]);

        if ($existing) {
            $errors[] = "The slot {$date_display} {$time} is unavailable (booked/blocked). Please choose a different time.";
        } else {
            // Generate appointment_id similar to Flask: HeyDoc_{location}_{ddmmyy}_{0001}
            $location_id = str_replace([' ', ',', '.'], ['_', '', ''], $location);
            $date_str = (new DateTime())->format('dmy');

            do {
                $random = str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
                $potential_id = "HeyDoc_{$location_id}_{$date_str}_{$random}";
                $exists = $appointments_collection->findOne(['appointment_id' => $potential_id]);
            } while ($exists);

            $appointment_id = $potential_id;

            $appointments_collection->insertOne([
                'appointment_id'  => $appointment_id,
                'name'            => $name,
                'phone'           => $norm_phone,
                'email'           => $email,
                'address'         => $address,
                'symptoms'        => $symptoms,
                'date'            => $date_display, // DD-MM-YYYY
                'time'            => $time,
                'location'        => $location,
                'status'          => 'pending',
                'created_at_str'  => (new DateTime())->format('d-m-Y h:i A') . ' IST',
            ]);

            set_flash('success', "Appointment {$appointment_id} created successfully.");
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
  <title>Add Appointment - Hey Doc!</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <nav class="bg-teal-600 p-4 text-white flex justify-between">
    <div class="font-bold text-xl">Add Appointment</div>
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
        <input type="text" name="name" required class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Phone</label>
        <input type="text" name="phone" required class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Email</label>
        <input type="email" name="email" class="w-full border rounded px-3 py-2">
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-gray-700 mb-1">Date</label>
          <input type="date" name="date" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-gray-700 mb-1">Time</label>
          <input type="time" name="time" required class="w-full border rounded px-3 py-2">
        </div>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Location</label>
        <input type="text" name="location" value="Hyderabad" class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Address</label>
        <textarea name="address" rows="2" class="w-full border rounded px-3 py-2"></textarea>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Symptoms</label>
        <textarea name="symptoms" rows="3" class="w-full border rounded px-3 py-2"></textarea>
      </div>
      <button type="submit"
              class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
        Save Appointment
      </button>
    </form>
  </main>
</body>
</html>


