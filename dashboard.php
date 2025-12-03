<?php
require 'config.php';
require_login();

// --- Fetch appointments from MongoDB (similar to Flask dashboard) ---
$search   = trim($_GET['search_query'] ?? '');
$sort_by  = $_GET['sort_by'] ?? '';

$query = [];
if ($search !== '') {
    $regex = new MongoDB\BSON\Regex($search, 'i');
    $query = [
        '$or' => [
            ['name'           => $regex],
            ['appointment_id' => $regex],
            ['phone'          => $regex],
        ],
    ];
}

// Sort options (fallback to created_at_str desc like Python)
$sort = [];
switch ($sort_by) {
    case 'name_asc':
        $sort = ['name' => 1];
        break;
    case 'name_desc':
        $sort = ['name' => -1];
        break;
    case 'date_asc':
        $sort = ['date' => 1, 'time' => 1];
        break;
    case 'date_desc':
        $sort = ['date' => -1, 'time' => -1];
        break;
    default:
        $sort = ['created_at_str' => -1];
}

$cursor = $appointments_collection->find($query, ['sort' => $sort]);
$appointments = iterator_to_array($cursor, false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Hey Doc!</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <nav class="bg-teal-600 p-4 text-white flex justify-between">
    <div class="font-bold text-xl">Hey Doc! Dashboard</div>
    <div>
      <a href="calendar.php" class="mr-3">Calendar</a>
      <a href="prescriptions.php" class="mr-3">Prescriptions</a>
      <a href="logout.php">Logout</a>
    </div>
  </nav>

  <main class="p-6">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-2xl font-bold text-gray-800">Appointments</h2>
      <a href="appointment_add.php"
         class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
        Add Appointment
      </a>
    </div>

    <form class="mb-4 flex gap-2" method="get" action="dashboard.php">
      <input type="text" name="search_query" placeholder="Search by name, ID, phone"
             value="<?= htmlspecialchars($search) ?>"
             class="flex-1 px-3 py-2 border rounded">
      <select name="sort_by" class="px-3 py-2 border rounded">
        <option value="">Newest first</option>
        <option value="name_asc" <?= $sort_by === 'name_asc' ? 'selected' : '' ?>>Name A–Z</option>
        <option value="name_desc" <?= $sort_by === 'name_desc' ? 'selected' : '' ?>>Name Z–A</option>
        <option value="date_asc" <?= $sort_by === 'date_asc' ? 'selected' : '' ?>>Oldest date</option>
        <option value="date_desc" <?= $sort_by === 'date_desc' ? 'selected' : '' ?>>Newest date</option>
      </select>
      <button class="bg-gray-800 text-white px-4 py-2 rounded">Search</button>
    </form>

    <div class="bg-white shadow rounded overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-3 py-2 text-left">ID</th>
            <th class="px-3 py-2 text-left">Name</th>
            <th class="px-3 py-2 text-left">Phone</th>
            <th class="px-3 py-2 text-left">Date</th>
            <th class="px-3 py-2 text-left">Time</th>
            <th class="px-3 py-2 text-left">Location</th>
            <th class="px-3 py-2 text-left">Status</th>
            <th class="px-3 py-2 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$appointments): ?>
            <tr><td colspan="8" class="px-3 py-4 text-center text-gray-500">No appointments found.</td></tr>
          <?php else: ?>
            <?php foreach ($appointments as $a): ?>
            <tr class="border-t">
              <td class="px-3 py-2"><?= htmlspecialchars($a['appointment_id']) ?></td>
              <td class="px-3 py-2"><?= htmlspecialchars($a['name']) ?></td>
              <td class="px-3 py-2"><?= htmlspecialchars($a['phone']) ?></td>
              <td class="px-3 py-2"><?= htmlspecialchars($a['date']) ?></td>
              <td class="px-3 py-2"><?= htmlspecialchars($a['time']) ?></td>
              <td class="px-3 py-2"><?= htmlspecialchars($a['location']) ?></td>
              <td class="px-3 py-2"><?= htmlspecialchars($a['status']) ?></td>
              <td class="px-3 py-2 space-x-2">
                <a href="appointment_edit.php?id=<?= urlencode($a['appointment_id']) ?>"
                   class="text-blue-600">Edit</a>
                <a href="appointment_status.php?id=<?= urlencode($a['appointment_id']) ?>&status=cancelled"
                   class="text-red-600"
                   onclick="return confirm('Cancel this appointment?');">Cancel</a>
                <a href="prescriptions.php?patient_phone=<?= urlencode($a['phone']) ?>"
                   class="text-purple-600">Prescriptions</a>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>


