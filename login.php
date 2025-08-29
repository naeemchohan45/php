<?php
session_start();
include 'connect.php';

$loginError = '';
if (isset($_POST['loginBtn'])) {
    $name = $_POST['UserName'];
    $password = base64_encode($_POST['Password']);

    if ($name === "" || $password === "") {
        $loginError = '<div class="alert alert-danger">Please fill in both fields.</div>';
    } else {
        $login = "SELECT * FROM signup WHERE UserName = '$name' AND Password = '$password'";
        $query = mysqli_query($connect, $login);

        if (mysqli_num_rows($query)) {
            $_SESSION['UserName'] = $name;  // ✅ SESSION SET
            header('Location: welcome.php');
            exit;
        } else {
            $loginError = '<div class="alert alert-danger">Invalid Username or Password.</div>';
        }
    }
}
?>


<!doctype html>
<html lang="en">
<head>
    <title>Login</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
        }
        .login-card {
            max-width: 400px;
            margin: auto;
            margin-top: 10%;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            background-color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="login-card">
        <h4 class="text-center mb-4 text-primary">Welcome Back 👋</h4>

        <!-- Error Message -->
        <?= $loginError ?>

        <form method="post" novalidate>
            <div class="mb-3">
                <label for="UserName" class="form-label">Username</label>
                <input type="text" name="UserName" class="form-control" placeholder="Enter your username" required>
            </div>
            <div class="mb-4">
                <label for="Password" class="form-label">Password</label>
                <input type="password" name="Password" class="form-control" placeholder="Enter your password" required>
            </div>
            <button name="loginBtn" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="mt-3 text-center">
            <small>Don't have an account? <a href="signup.php" class="text-decoration-none">Sign up</a></small>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
