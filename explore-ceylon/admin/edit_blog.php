<?php
session_start();

// If user is not logged in or not an admin, redirect to login page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../db.php'; // Correct path to db.php

$blog_post = null;
$categories = [];
$error_message = '';
$blog_id_to_edit = null;

// Fetch categories for the dropdown
$cat_stmt = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
if ($cat_stmt) {
    while ($row = $cat_stmt->fetch_assoc()) {
        $categories[] = $row;
    }
} else {
    $error_message .= " Error fetching categories: " . htmlspecialchars($conn->error);
}

// Check if an ID is provided for editing
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $blog_id_to_edit = intval($_GET['id']);
    
    $stmt = $conn->prepare("SELECT title, slug, content, category_id, image, status FROM blogs WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $blog_id_to_edit);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $blog_post = $result->fetch_assoc();
        } else {
            $error_message .= " Blog post with ID " . $blog_id_to_edit . " not found.";
            $blog_post = null; // Ensure form is not populated if post not found
        }
        $stmt->close();
    } else {
        $error_message .= " Error preparing blog post query: " . htmlspecialchars($conn->error);
    }
} else {
    // This page is intended for editing, if no ID, it's an issue or redirect.
    // For now, we'll allow the page to load but the form won't be pre-filled.
    // A more robust solution might redirect to manage_blogs.php if no ID.
    $error_message .= " No blog ID specified for editing. Please select a blog to edit from the manage blogs page.";
}


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php'; // Using main nav for now
?>

<div class="container mt-4">
    <h2>Edit Blog Post</h2>
    <hr>

    <?php if (!empty($error_message) && !$blog_post && $blog_id_to_edit): // Show critical error if ID was given but post not found ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
        <a href="manage_blogs.php" class="btn btn-secondary">Back to Manage Blogs</a>
    <?php elseif (!empty($error_message) && !$blog_id_to_edit): // Show info if no ID was provided at all ?>
         <div class="alert alert-info"><?php echo htmlspecialchars($error_message); ?></div>
         <a href="manage_blogs.php" class="btn btn-secondary">Back to Manage Blogs</a>
    <?php else: // Display form if blog_post data is available (or if it's a fresh load without an ID yet, though ideally ID should be present) ?>

    <form action="edit_blog_process.php" method="post" enctype="multipart/form-data" class="mt-3">
        <!-- edit_blog_process.php will handle the actual DB update -->
        <input type="hidden" name="blog_id" value="<?php echo $blog_id_to_edit ? htmlspecialchars($blog_id_to_edit) : ''; ?>">

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="<?php echo $blog_post ? htmlspecialchars($blog_post['title']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="slug">Slug (Optional)</label>
            <input type="text" name="slug" id="slug" class="form-control" value="<?php echo $blog_post ? htmlspecialchars($blog_post['slug']) : ''; ?>">
            <small class="form-text text-muted">Will be auto-generated from title if left empty and not provided.</small>
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" id="content" class="form-control" rows="10" required placeholder="Enter blog content here..."><?php echo $blog_post ? htmlspecialchars($blog_post['content']) : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" class="form-control" required>
                <option value="">Select Category</option>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category['id']); ?>" 
                                <?php echo ($blog_post && $blog_post['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="" disabled>No categories found</option>
                <?php endif; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="current_feature_image">Current Feature Image</label>
            <div>
                <?php 
                $current_image_path = '';
                if ($blog_post && !empty($blog_post['image'])) {
                    $current_image_path = htmlspecialchars($blog_post['image']);
                     if (!preg_match('/^(http|https):\/\//', $current_image_path)) {
                        $current_image_path = '../' . $current_image_path; 
                    }
                }
                ?>
                <?php if ($current_image_path): ?>
                    <img src="<?php echo $current_image_path; ?>" alt="Current Feature Image" style="max-width: 200px; margin-bottom: 10px;" id="current_image_preview">
                <?php else: ?>
                    <p id="no_current_image">No current image.</p>
                <?php endif; ?>
            </div>
            <label for="feature_image">Change Feature Image (Optional)</label>
            <input type="file" name="feature_image" id="feature_image" class="form-control-file">
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="draft" <?php echo ($blog_post && $blog_post['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                <option value="published" <?php echo ($blog_post && $blog_post['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                <option value="pending" <?php echo ($blog_post && $blog_post['status'] == 'pending') ? 'selected' : ''; ?>>Pending Approval</option>
            </select>
        </div>
        
        <input type="hidden" name="author_id" value="<?php echo htmlspecialchars($_SESSION['user_id']); ?>">


        <button type="submit" class="btn btn-primary" <?php echo !$blog_id_to_edit ? 'disabled' : '';?>>Update Blog Post</button>
        <a href="manage_blogs.php" class="btn btn-secondary">Cancel</a>
    </form>
    <?php endif; ?>

</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
// $conn->close(); // Handled by db.php
?>
