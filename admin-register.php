<?php
session_start();

// Database Connection
$dbConfigPath = file_exists(__DIR__ . '/../backend/config/db_connection.php')
    ? __DIR__ . '/../backend/config/db_connection.php'
    : (file_exists(__DIR__ . '/../../backend/config/db_connection.php') ? __DIR__ . '/../../backend/config/db_connection.php' : null);
if ($dbConfigPath) {
    require_once $dbConfigPath;
    $pdo = Database::connect();
} else {
    $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
    $dbname = $_ENV['DB_DATABASE'] ?? 'serveasy_v2';
    $username = $_ENV['DB_USERNAME'] ?? 'root';
    $password = $_ENV['DB_PASSWORD'] ?? '';
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';

    // Standard Admin Registration doesn't require questions at this stage

    if ($pass !== $confirmPass) {
        $error = "Passwords do not match!";
    } else {
        $passHash = password_hash($pass, PASSWORD_BCRYPT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO admin_users (
                full_name, email, username, password_hash, role, status
            ) VALUES (
                ?, ?, ?, ?, 'admin', 'pending'
            )");

            $params = [$fullName, $email, $user, $passHash];
            $stmt->execute($params);
            $success = "Registration successful! You can now log in.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "Username or Email already exists!";
            } else {
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}

// User will define their own 10 security questions instead of defaults
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- ServEasy Favicon -->
  <link rel="icon" type="image/svg+xml" href="favicon.svg">
  <link rel="alternate icon" type="image/x-icon" href="favicon.ico">
  <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
  <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration | ServEasy</title>
    <!-- google font link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/super-admin.css?v=21">
</head>
<body>

<div class="container">
    <div class="left-banner">
        <h2>ServEasy</h2>
        <p>Join as an Admin to help manage the freshest organic platform.</p>
    </div>

    <div class="form-section">
        <div class="form-header">
            <h3>Admin Register</h3>
            <p>Create your administrator account. Pending approval.</p>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="" method="POST" id="registerForm">
            <div class="form-step active" id="step1">
                <div class="form-group grid">
                    <div>
                        <label>Full Name</label>
                        <input type="text" name="full_name" required placeholder="John Doe">
                    </div>
                    <div>
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="johndoe_admin">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="admin@ServEasy.com">
                </div>

                <div class="form-group grid">
                    <div>
                        <label>Password</label>
                        <div class="input-icon">
                            <input type="password" name="password" id="password" required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                            <span class="eye-toggle" onclick="togglePassword('password', this)">
                                <ion-icon name="eye-outline"></ion-icon>
                            </span>
                        </div>
                    </div>
                    <div>
                        <label>Confirm Password</label>
                        <div class="input-icon">
                            <input type="password" name="confirm_password" id="confirm_password" required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                            <span class="eye-toggle" onclick="togglePassword('confirm_password', this)">
                                <ion-icon name="eye-outline"></ion-icon>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="btn-panel">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
                </div>
                <div class="text-center" style="margin-top: 20px;">
                    <a href="admin-login.php">Already have an account? Login!</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword(inputId, el) {
        const input = document.getElementById(inputId);
        const icon = el.querySelector('ion-icon');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('name', 'eye-off-outline');
        } else {
            input.type = 'password';
            icon.setAttribute('name', 'eye-outline');
        }
    }
</script>

<!-- Ionicons -->
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>
</html>

