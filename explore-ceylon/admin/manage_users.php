<?php
session_start();

// If user is not logged in or not an admin, redirect to login page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../db.php'; // Correct path to db.php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php'; // Using main nav for now

$users = [];
$error_message = '';

$stmt = $conn->prepare("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt->close();
} else {
    $error_message = "Error fetching users: " . htmlspecialchars($conn->error);
}
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Users</h2>
        <!-- Placeholder for add_user.php - functionality not in this subtask -->
        <a href="#" class="btn btn-primary disabled" aria-disabled="true">Add New User (Not Implemented)</a>
    </div>
    <hr>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <?php if (empty($users) && empty($error_message)): ?>
        <div class="alert alert-info">No users found.</div>
    <?php elseif (!empty($users)): ?>
    <table class="table table-striped mt-4">
        <thead>
            <tr>
                <th scope="col">#ID</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col">Registered At</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <th scope="row"><?php echo htmlspecialchars($user['id']); ?></th>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><span class="badge badge-<?php echo ($user['role'] == 'admin' ? 'danger' : 'info'); ?>"><?php echo htmlspecialchars(ucfirst($user['role'])); ?></span></td>
                <td><?php echo date("M j, Y, g:i a", strtotime($user['created_at'])); ?></td>
                <td>
                    <!-- Placeholder links - functionality not in this subtask -->
                    <a href="#" class="btn btn-sm btn-info disabled" aria-disabled="true">Edit</a>
                    <a href="#" class="btn btn-sm btn-danger disabled" aria-disabled="true">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
// $conn->close(); // Handled by db.php
?>
