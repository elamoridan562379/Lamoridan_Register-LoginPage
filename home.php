<?php
require_once 'Auth.php';
require_once 'Database.php';

$db = new Database();
$auth = new Auth($db);

$user = $auth->user();
if (!$user) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Login System</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </nav>
  <div class="container text-center mt-5">
    <div class="card shadow-lg p-5">
      <h1 class="mb-3">Welcome <span class="text-primary">@<?= htmlspecialchars($user) ?></span></h1>

      <p class="lead">You are successfully logged in 🎉</p>
    </div>
  </div>
</body>
</html>
