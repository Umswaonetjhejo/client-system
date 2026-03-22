<?php

require_once '../app/helpers/Auth.php';

// If already logged in, redirect to index
if (Auth::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username and password are required';
    } else {
        if (Auth::login($username, $password)) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid username or password';
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Client Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem;
        }

        .login-container {
            background: white;
            padding: clamp(1.5rem, 8vw, 2.5rem);
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        .login-container h1 {
            text-align: center;
            margin-bottom: 2rem;
            color: #333;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-login {
            background-color: #667eea;
            border: none;
            width: 100%;
            padding: 10px;
            font-size: 16px;
        }

        .btn-login:hover {
            background-color: #764ba2;
        }

        .error-message {
            color: #dc3545;
            text-align: center;
            margin-bottom: 20px;
        }

        .demo-credentials {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
            font-size: 14px;
        }

        .demo-credentials strong {
            display: block;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>

<div class="login-container">
    <h2>Client Management System</h2>

    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-login">Login</button>
    </form>

    <div class="demo-credentials">
        <strong>Test Credentials:</strong>
        <div>Username: <code>admin</code></div>
        <div>Password: <code>password123</code></div>
        <div style="margin-top: 8px;">or<br></div>
        <div>Username: <code>user</code></div>
        <div>Password: <code>user123</code></div>
    </div>
</div>

</body>
</html>