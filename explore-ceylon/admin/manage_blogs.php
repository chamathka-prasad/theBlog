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

$blog_posts = [];
$error_message = '';

$stmt = $conn->prepare("
    SELECT b.id, b.title, b.status, b.created_at, 
           u.name AS author_name, c.name AS category_name
    FROM blogs b
    LEFT JOIN users u ON b.author_id = u.id
    LEFT JOIN categories c ON b.category_id = c.id
    ORDER BY b.created_at DESC
");

if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $blog_posts[] = $row;
    }
    $stmt->close();
} else {
    $error_message = "Error fetching blog posts: " . htmlspecialchars($conn->error);
}
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Blog Posts</h2>
        <a href="add_blog.php" class="btn btn-primary">
            <i class="fas fa-plus-square mr-1"></i>Add New Blog Post
        </a>
    </div>
    <hr>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <?php if (empty($blog_posts) && empty($error_message)): ?>
        <div class="alert alert-info">No blog posts found. <a href="add_blog.php">Add one now!</a></div>
    <?php elseif (!empty($blog_posts)): ?>
    <table class="table table-striped mt-4">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Category</th>
                <th scope="col">Author</th>
                <th scope="col">Status</th>
                <th scope="col">Created At</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($blog_posts as $post): ?>
            <tr>
                <td><?php echo htmlspecialchars($post['title']); ?></td>
                <td><?php echo htmlspecialchars($post['category_name'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($post['author_name'] ?? 'N/A'); ?></td>
                <td>
                    <?php 
                    $status_badge = 'secondary';
                    if ($post['status'] == 'published') $status_badge = 'success';
                    if ($post['status'] == 'pending') $status_badge = 'warning';
                    if ($post['status'] == 'draft') $status_badge = 'dark';
                    ?>
                    <span class="badge badge-<?php echo $status_badge; ?>"><?php echo htmlspecialchars(ucfirst($post['status'])); ?></span>
                </td>
                <td><?php echo date("M j, Y, g:i a", strtotime($post['created_at'])); ?></td>
                <td>
                    <a href="../blog/view.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-success" target="_blank" title="View Post"><i class="fas fa-eye"></i></a>
                    <a href="edit_blog.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-info" title="Edit Post"><i class="fas fa-edit"></i></a>
                    <!-- Delete functionality not in this subtask -->
                    <a href="#" class="btn btn-sm btn-danger disabled" aria-disabled="true" title="Delete Post (Not Implemented)"><i class="fas fa-trash-alt"></i></a>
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
