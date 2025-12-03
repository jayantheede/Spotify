<?php
require 'config.php';
require_login();

$search = trim($_GET['search_query'] ?? '');
$patient_phone = trim($_GET['patient_phone'] ?? '');
$sort_by = $_GET['sort_by'] ?? '';

$sql = 'SELECT * FROM prescriptions';
$params = [];

if ($patient_phone !== '') {
    $sql .= ' WHERE patient_phone = ?';
    $params[] = $patient_phone;
} elseif ($search !== '') {
    $sql .= ' WHERE patient_name LIKE ? OR patient_phone LIKE ? OR prescription_id LIKE ?';
    $like = '%' . $search . '%';
    $params = [$like, $like, $like];
}

switch ($sort_by) {
    case 'patient_name_asc':
        $sql .= ' ORDER BY patient_name ASC';
        break;
    case 'patient_name_desc':
        $sql .= ' ORDER BY patient_name DESC';
        break;
    case 'date_asc':
        $sql .= ' ORDER BY prescription_date ASC';
        break;
    case 'date_desc':
        $sql .= ' ORDER BY prescription_date DESC';
        break;
    default:
        $sql .= ' ORDER BY created_at DESC';
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$prescriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Prescriptions - Hey Doc!</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <nav class="bg-teal-600 p-4 text-white flex justify-between">
    <div class="font-bold text-xl">Prescriptions</div>
    <div>
      <a href="dashboard.php" class="mr-3">Dashboard</a>
      <a href="logout.php">Logout</a>
    </div>
  </nav>

  <main class="p-6">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-2xl font-bold text-gray-800">Prescriptions</h2>
      <a href="prescription_add.php"
         class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
        Add Prescription
      </a>
    </div>

    <form class="mb-4 flex gap-2" method="get" action="prescriptions.php">
      <input type="text" name="search_query" placeholder="Search by name, phone, ID"
             value="<?= htmlspecialchars($search) ?>"
             class="flex-1 px-3 py-2 border rounded">
      <button class="bg-gray-800 text-white px-4 py-2 rounded">Search</button>
    </form>

    <div class="bg-white shadow rounded overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-3 py-2 text-left">ID</th>
            <th class="px-3 py-2 text-left">Patient</th>
            <th class="px-3 py-2 text-left">Phone</th>
            <th class="px-3 py-2 text-left">Date</th>
            <th class="px-3 py-2 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$prescriptions): ?>
            <tr><td colspan="5" class="px-3 py-4 text-center text-gray-500">No prescriptions found.</td></tr>
          <?php else: ?>
            <?php foreach ($prescriptions as $p): ?>
            <tr class="border-t">
              <td class="px-3 py-2"><?= htmlspecialchars($p['prescription_id']) ?></td>
              <td class="px-3 py-2"><?= htmlspecialchars($p['patient_name']) ?></td>
              <td class="px-3 py-2"><?= htmlspecialchars($p['patient_phone']) ?></td>
              <td class="px-3 py-2"><?= htmlspecialchars($p['prescription_date']) ?></td>
              <td class="px-3 py-2 space-x-2">
                <a href="prescription_view.php?id=<?= urlencode($p['prescription_id']) ?>"
                   class="text-blue-600">View</a>
                <a href="prescription_print.php?id=<?= urlencode($p['prescription_id']) ?>"
                   class="text-green-600" target="_blank">Print</a>
                <a href="prescription_delete.php?id=<?= urlencode($p['prescription_id']) ?>"
                   class="text-red-600"
                   onclick="return confirm('Delete this prescription?');">Delete</a>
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


