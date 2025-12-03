<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Authenticate doctor against MongoDB `doctor` collection
    // Expecting stored fields similar to the original app: username, password_hash (bcrypt), name
    $doctor = $doctors_collection->findOne(['username' => $username]);

    if ($doctor && isset($doctor['password_hash']) && password_verify($password, $doctor['password_hash'])) {
        $_SESSION['doctor_username'] = (string) ($doctor['username'] ?? $username);
        $_SESSION['doctor_name'] = (string) ($doctor['name'] ?? $doctor['username'] ?? $username);
        header('Location: dashboard.php');
        exit;
    }
    set_flash('error', 'Invalid username or password.');
}
$error = flash('error');
?>
<!DOCTYPE html>
<html lang="en" class="bg-gray-100">
<head>
  <meta charset="UTF-8">
  <title>Doctor Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">
  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Doctor Login</h2>
    <?php if ($error): ?>
      <div class="mb-4 text-sm p-3 rounded bg-red-100 text-red-800">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>
    <form method="POST" action="login.php">
      <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
        <input type="text" name="username" required
               class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
      </div>
      <div class="mb-6">
        <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
        <input type="password" name="password" required
               class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
      </div>
      <div class="flex items-center justify-between">
        <button type="submit"
                class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">
          Login
        </button>
        <a href="index.php" class="font-bold text-sm text-teal-600 hover:text-teal-800">
          Back to Home
        </a>
      </div>
    </form>
  </div>
</body>
</html>


