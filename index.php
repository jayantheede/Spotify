<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en" class="bg-gray-100">
<head>
  <meta charset="UTF-8">
  <title>Hey Doc! - Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
  <div class="bg-white shadow-lg rounded-xl p-10 max-w-md w-full text-center">
    <img src="file.jpeg" alt="Hey Doc" class="mx-auto mb-4 w-20 h-20 object-cover rounded-full">
    <h1 class="text-3xl font-bold mb-2 text-gray-800">Hey Doc!</h1>
    <p class="mb-6 text-gray-600">Appointment & prescription management.</p>

    <?php if (!empty($_SESSION['doctor_username'])): ?>
      <a href="dashboard.php"
         class="block w-full mb-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 rounded-lg">
        Go to Dashboard
      </a>
      <a href="logout.php"
         class="block w-full border border-gray-300 text-gray-700 font-semibold py-2 rounded-lg hover:bg-gray-100">
        Logout
      </a>
    <?php else: ?>
      <a href="login.php"
         class="block w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 rounded-lg">
        Doctor Login
      </a>
    <?php endif; ?>
  </div>
</body>
</html>


