<?php
session_start();

// If user is not logged in or not an admin, redirect to login page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once '../includes/header.php';
require_once '../includes/nav.php'; // Using main nav for now
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Comments</h2>
    </div>
    <hr>

    <p class="mt-3">Comment listing, approval, and deletion options will be displayed here.</p>

    <!-- Placeholder for comments table -->
    <table class="table table-striped mt-4">
        <thead>
            <tr>
                <th scope="col">Comment</th>
                <th scope="col">Blog Post</th>
                <th scope="col">User</th>
                <th scope="col">Status</th>
                <th scope="col">Submitted On</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>This is a great post!</td>
                <td>Sample Blog Post 1</td>
                <td>Visitor Name</td>
                <td>Pending</td>
                <td>2023-10-02</td>
                <td>
                    <a href="#" class="btn btn-sm btn-success">Approve</a>
                    <a href="#" class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
            <!-- More comments will be listed here dynamically -->
        </tbody>
    </table>

</div>

<?php
require_once '../includes/footer.php';
?>
