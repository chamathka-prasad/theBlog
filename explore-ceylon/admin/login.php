<?php
session_start();

// If user is already logged in, redirect based on role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: dashboard.php");
        exit;
    } elseif ($_SESSION['user_role'] === 'blogger') {
        header("Location: ../blogger/dashboard.php");
        exit;
    }
}

require_once '../db.php'; // Correct path to db.php

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error_message = "Email and password are required.";
    } else {
        // Prepare and execute statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        if ($stmt === false) {
            // Handle prepare error, e.g., log it
            error_log("Prepare failed: (" . $conn->errno . ") " . $conn->error);
            $error_message = "An unexpected error occurred. Please try again later.";
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();

                // TODO: Implement password hashing and verification (e.g., password_hash() and password_verify())
                if ($password == $user['password']) { // Direct string comparison (temporary)
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];

                    if ($user['role'] == 'admin') {
                        header("Location: dashboard.php");
                        exit;
                    } elseif ($user['role'] == 'blogger') {
                        header("Location: ../blogger/dashboard.php");
                        exit;
                    }
                } else {
                    $error_message = "Invalid email or password.";
                }
            } else {
                $error_message = "Invalid email or password.";
            }
            $stmt->close();
        }
        $conn->close();
    }
}

// Include header after all PHP logic, especially redirects
require_once '../includes/header.php'; // Correct path to header.php
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Login
                </div>
                <div class="card-body">
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    <form action="login.php" method="POST">
                        <div class="form-group">
                            <label for="email">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php'; // Correct path to footer.php
?>
