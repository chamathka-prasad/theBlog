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

$categories = [];
$cat_stmt = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
if ($cat_stmt) {
    while ($row = $cat_stmt->fetch_assoc()) {
        $categories[] = $row;
    }
    // $cat_stmt->close(); // Not strictly necessary for $conn->query() if all results fetched
} else {
    // Handle error if needed, e.g., log it
    error_log("Error fetching categories: " . $conn->error);
}
?>

<div class="container mt-4">
    <h2>Add New Blog Post</h2>
    <hr>

    <!-- Placeholder for form submission messages -->
    <!-- e.g., <div class="alert alert-success">Blog post added successfully!</div> -->
    <!-- e.g., <div class="alert alert-danger">Error adding blog post.</div> -->

    <form action="add_blog_process.php" method="post" enctype="multipart/form-data" class="mt-3">
        <!-- add_blog_process.php will handle the actual DB insertion -->
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="slug">Slug (Optional)</label>
            <input type="text" name="slug" id="slug" class="form-control">
            <small class="form-text text-muted">Will be auto-generated from title if left empty.</small>
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" id="content" class="form-control" rows="10" required placeholder="Enter blog content here... (WYSIWYG editor will be integrated later)"></textarea>
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" class="form-control" required>
                <option value="">Select Category</option>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category['id']); ?>">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="" disabled>No categories found</option>
                <?php endif; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="feature_image">Feature Image</label>
            <input type="file" name="feature_image" id="feature_image" class="form-control-file">
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="draft" selected>Draft</option>
                <option value="published">Published</option>
            </select>
        </div>
        
        <!-- Hidden field for author_id (assuming admin is the author) -->
        <input type="hidden" name="author_id" value="<?php echo htmlspecialchars($_SESSION['user_id']); ?>">


        <button type="submit" class="btn btn-primary">Save Blog Post</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>

</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
// $conn->close(); // Handled by db.php
?>
