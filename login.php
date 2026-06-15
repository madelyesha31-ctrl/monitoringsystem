<?php
session_start();
include 'connect.php';

$message = "";

/* CSRF TOKEN */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* IF ALREADY LOGGED IN */
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === "Admin") {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit();
}

/* LOGIN PROCESS */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = "Invalid request!";
    } else {

        $username = trim($_POST['username']);
        $password = $_POST['password'];

        /* ADMIN LOGIN */
        if ($username === "admin" && $password === "clcisulan") {

            $_SESSION['user_id'] = 1;
            $_SESSION['username'] = "admin";
            $_SESSION['role'] = "Admin";

            header("Location: admin/dashboard.php");
            exit();
        }

        /* USER LOGIN */
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // ✅ YOUR DATABASE USES PLAIN PASSWORD (12345)
            if ($password === $user['password']) {

                $_SESSION['user_id'] = $user['id']; // ✅ FIXED COLUMN
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header("Location: user/dashboard.php");
                exit();

            } else {
                $message = "Incorrect password!";
            }

        } else {
            $message = "User not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #2f3e2f, #4f6f52, #ffffff);
            background-size: 300% 300%;
            animation: gradientMove 10s ease infinite;
            font-family: 'Segoe UI', sans-serif;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            color: #fff;
            padding: 30px;
        }

        .login-title {
            color: #e8f5e9;
            font-weight: 600;
        }

        .form-control {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.15);
            border-color: #a5d6a7;
            box-shadow: 0 0 8px #a5d6a7;
            color: white;
        }

        .btn-login {
            background: linear-gradient(135deg, #4f6f52, #a5d6a7);
            font-weight: bold;
            border: none;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #3e5c3e, #81c784);
        }

        .login-logo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid #a5d6a7;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="col-md-4">

        <div class="login-card">

            <div class="text-center mb-4">
                <img src="logo.jpg" class="login-logo">
                <h4 class="login-title mt-3">Christian Life Center</h4>
            </div>

            <?php if($message != ""): ?>
                <div class="alert alert-danger"><?= $message ?></div>
            <?php endif; ?>

            <form method="POST">

                <!-- ✅ CSRF -->
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Login
                </button>

            </form>

        </div>

    </div>
</div>

</body>
</html>