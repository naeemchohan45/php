<?php
session_start();
if (!isset($_SESSION['UserName'])) {
    header("Location: login.php");  // 🚫 Redirect if not logged in
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Welcome</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="text-center">
        <h1 class="text-success">Welcome, <?= htmlspecialchars($_SESSION['UserName']) ?> 👋</h1>
        <p class="lead">You have successfully logged in.</p>
        <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
    </div>
</div>

</body>
</html>
