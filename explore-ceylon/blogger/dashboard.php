<?php
session_start();

// If user is not logged in or not a blogger, redirect to admin login page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'blogger') {
    header("Location: ../admin/login.php"); // Path to admin login
    exit;
}

// Include common files
require_once '../includes/header.php'; // Path to header.php
require_once '../includes/nav.php';   // Path to nav.php (using main nav for now)
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Blogger Dashboard</h1>
        <a href="../admin/logout.php" class="btn btn-danger">Logout</a> <!-- Path to admin logout -->
    </div>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
    <p>This is your dashboard. You can manage your blog posts here.</p>
    <hr>

    <h4>Your Blogging Tools</h4>
    <div class="list-group mt-3">
        <a href="new_post.php" class="list-group-item list-group-item-action">
            <i class="fas fa-plus-square mr-2"></i>Create New Post
        </a>
        <a href="my_posts.php" class="list-group-item list-group-item-action">
            <i class="fas fa-list-alt mr-2"></i>My Posts
        </a>
        <!-- Add more blogger-specific links as needed -->
    </div>

    <!-- More blogger-specific content can go here -->

</div>

<?php
require_once '../includes/footer.php'; // Path to footer.php
?>
