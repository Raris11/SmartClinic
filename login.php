<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['nama']      = $user['nama'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['pasien_id'] = $user['pasien_id'];
        header('Location: ' . BASE_URL . ($user['role'] === 'admin' ? '/admin/dashboard.php' : '/pasien/dashboard.php'));
        exit;
    }
    $error = 'Email atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
<div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md">
  <div class="text-center mb-8">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-3" style="background:#0f3d35">
      <span class="text-white text-xl font-bold">SC</span>
    </div>
    <h1 class="text-2xl font-bold text-gray-800">SmartClinic</h1>
    <p class="text-gray-500 text-sm">Sistem Informasi Klinik</p>
  </div>

  <?php if ($error): ?>
  <div class="bg-red-50 border border-red-200 text-red-600 rounded-lg p-3 mb-4 text-sm"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
      <input type="email" name="email" required placeholder="email@example.com"
        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
    </div>
    <div class="mb-6">
      <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
      <input type="password" name="password" required placeholder="••••••••"
        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
    </div>
    <button type="submit" class="w-full text-white font-semibold py-2 rounded-lg" style="background:#0f3d35">
      Masuk
    </button>
  </form>

  <div class="mt-5 p-3 bg-gray-50 rounded-lg text-xs text-gray-500 space-y-1">
    <p>🔑 Admin : admin@smartclinic.id / <b>password</b></p>
    <p>🔑 Pasien: budi@mail.com / <b>password</b></p>
  </div>
</div>
</body>
</html>