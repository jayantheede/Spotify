<?php
require 'config.php';
require_login();

$year = (int) ($_GET['year'] ?? date('Y'));
$month = (int) ($_GET['month'] ?? date('m'));

$start = sprintf('%04d-%02d-01', $year, $month);
$end = date('Y-m-d', strtotime($start . ' +1 month'));

$stmt = $pdo->prepare('SELECT * FROM appointments WHERE date >= ? AND date < ?');
$stmt->execute([$start, $end]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$appointments_by_date = [];
foreach ($appointments as $appointment) {
    $appointments_by_date[$appointment['date']][] = $appointment;
}

$first_day = new DateTime($start);
$last_day = new DateTime($end . ' -1 day');
$days_in_month = (int) $last_day->format('j');
$first_weekday = (int) $first_day->format('N'); // 1 = Monday
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Calendar - Hey Doc!</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <nav class="bg-teal-600 p-4 text-white flex justify-between">
    <div class="font-bold text-xl">Calendar</div>
    <div>
      <a href="dashboard.php" class="mr-3">Dashboard</a>
      <a href="logout.php">Logout</a>
    </div>
  </nav>

  <main class="p-6 max-w-4xl mx-auto">
    <div class="flex justify-between mb-4">
      <a href="calendar.php?year=<?= $year ?>&month=<?= max(1, $month - 1) ?>"
         class="bg-gray-200 px-3 py-1 rounded">Prev</a>
      <h2 class="text-2xl font-bold text-gray-800">
        <?= date('F Y', strtotime($start)) ?>
      </h2>
      <a href="calendar.php?year=<?= $year ?>&month=<?= min(12, $month + 1) ?>"
         class="bg-gray-200 px-3 py-1 rounded">Next</a>
    </div>

    <table class="w-full bg-white rounded shadow text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="p-2 text-left">Mon</th>
          <th class="p-2 text-left">Tue</th>
          <th class="p-2 text-left">Wed</th>
          <th class="p-2 text-left">Thu</th>
          <th class="p-2 text-left">Fri</th>
          <th class="p-2 text-left">Sat</th>
          <th class="p-2 text-left">Sun</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <?php for ($i = 1; $i < $first_weekday; $i++): ?>
            <td class="border p-2 bg-gray-50"></td>
          <?php endfor; ?>

          <?php
          $dow = $first_weekday;
          for ($day = 1; $day <= $days_in_month; $day++, $dow++) {
              if ($dow > 7) {
                  echo '</tr><tr>';
                  $dow = 1;
              }
              $date_key = sprintf('%04d-%02d-%02d', $year, $month, $day);
          ?>
          <td class="border p-2 align-top">
            <div class="font-semibold mb-1"><?= $day ?></div>
            <?php if (!empty($appointments_by_date[$date_key])): ?>
              <?php foreach ($appointments_by_date[$date_key] as $appt): ?>
              <div class="bg-teal-100 text-teal-800 rounded px-1 py-0.5 mb-1 text-xs">
                <?= htmlspecialchars($appt['time']) ?> -
                <?= htmlspecialchars($appt['name']) ?>
              </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </td>
          <?php } ?>

          <?php while ($dow <= 7) { echo '<td class="border p-2 bg-gray-50"></td>'; $dow++; } ?>
        </tr>
      </tbody>
    </table>
  </main>
</body>
</html>


