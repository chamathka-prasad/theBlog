<?php
session_start();

// If user is not logged in or not an admin, redirect to login page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Include common files
require_once '../includes/header.php'; // Path to header.php
require_once '../includes/nav.php';   // Using main nav for now, path to nav.php
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Admin Dashboard</h2>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
    <p>This is the admin dashboard. You have administrative privileges.</p>
    <hr>

    <h4>Manage Content & Users</h4>
    <div class="list-group mt-3">
        <a href="add_blog.php" class="list-group-item list-group-item-action">
            <i class="fas fa-plus-square mr-2"></i>Add New Blog Post
        </a>
        <a href="manage_blogs.php" class="list-group-item list-group-item-action">
            <i class="fas fa-newspaper mr-2"></i>Manage Blog Posts
        </a>
        <a href="manage_categories.php" class="list-group-item list-group-item-action">
            <i class="fas fa-sitemap mr-2"></i>Manage Categories
        </a>
        <a href="manage_users.php" class="list-group-item list-group-item-action">
            <i class="fas fa-users-cog mr-2"></i>Manage Users
        </a>
        <a href="manage_comments.php" class="list-group-item list-group-item-action">
            <i class="fas fa-comments mr-2"></i>Manage Comments
        </a>
    </div>

    <!-- More admin-specific content can go here -->

</div>

<?php
require_once '../includes/footer.php'; // Path to footer.php
?>
