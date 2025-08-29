<?php
session_start();
include 'connect.php';

$alertMessage = '';

if (isset($_POST['signBtn'])) {
    $name = $_POST['UserName'];
    $email = $_POST['Email'];
    $password = base64_encode($_POST['Password']);

    if ($name == "" || $email == "" || $password == "") {
        $alertMessage = '<div class="alert alert-danger mb-3">Please fill in all the fields.</div>';
    } else {
        $insertQuery = "INSERT INTO signup (UserName, Email, Password) VALUES ('$name', '$email', '$password')";
        $query = mysqli_query($connect, $insertQuery);

        if ($query) {
            $_SESSION['UserName'] = $name;  // ✅ SESSION SET
            header("Location: login.php");
            exit;
        } else {
            $alertMessage = '<div class="alert alert-danger mb-3">Something went wrong. Please try again.</div>';
        }
    }
}
?>


<!doctype html>
<html lang="en">
<head>
    <title>Sign Up</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    />
</head>
<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Create an Account</h4>
                </div>
                <div class="card-body">
                    <!-- Alert message -->
                    <?= $alertMessage; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label for="UserName" class="form-label">Username</label>
                            <input type="text" name="UserName" id="UserName" class="form-control" placeholder="Enter your username" required>
                        </div>

                        <div class="mb-3">
                            <label for="Email" class="form-label">Email</label>
                            <input type="text" name="Email" id="Email" class="form-control" placeholder="Enter your email" required>
                        </div>

                        <div class="mb-4">
                            <label for="Password" class="form-label">Password</label>
                            <input type="password" name="Password" id="Password" class="form-control" placeholder="Enter your password" required>
                        </div>

                        <button name="signBtn" class="btn btn-primary w-100">Sign Up</button>
                    </form>
                </div>
                <div class="card-footer text-center text-muted small">
                    Already have an account? <a href="login.php" class="text-decoration-none">Login</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"
    ></script>
</body>
</html>
