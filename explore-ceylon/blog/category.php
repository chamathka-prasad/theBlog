<?php
// This is explore-ceylon/blog/category.php
require_once __DIR__ . '/../db.php'; // Correct path to db.php

// Helper function to create excerpts
if (!function_exists('create_excerpt')) {
    function create_excerpt($content, $length = 150) {
        $content = strip_tags($content);
        if (strlen($content) > $length) {
            $excerpt = substr($content, 0, $length);
            $last_space = strrpos($excerpt, ' ');
            if ($last_space !== false) {
                $excerpt = substr($excerpt, 0, $last_space);
            }
            return $excerpt . '...';
        }
        return $content;
    }
}

$category_name = null;
$blog_posts = [];
$error_message = '';
$category_id = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $category_id = intval($_GET['id']);

    // Fetch category details
    $cat_stmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
    if ($cat_stmt) {
        $cat_stmt->bind_param("i", $category_id);
        $cat_stmt->execute();
        $cat_result = $cat_stmt->get_result();
        if ($cat_result->num_rows == 1) {
            $category = $cat_result->fetch_assoc();
            $category_name = $category['name'];

            // Fetch blog posts for this category
            $posts_stmt = $conn->prepare("
                SELECT id, title, content, image 
                FROM blogs 
                WHERE category_id = ? AND status = 'published' 
                ORDER BY created_at DESC
            ");
            // Add LIMIT and OFFSET here for pagination later if needed

            if ($posts_stmt) {
                $posts_stmt->bind_param("i", $category_id);
                $posts_stmt->execute();
                $posts_result = $posts_stmt->get_result();
                while ($row = $posts_result->fetch_assoc()) {
                    $blog_posts[] = $row;
                }
                $posts_stmt->close();
            } else {
                $error_message .= " Error preparing blog posts query: " . htmlspecialchars($conn->error);
            }
        } else {
            $error_message = "Category not found.";
        }
        $cat_stmt->close();
    } else {
        $error_message = "Error preparing category query: " . htmlspecialchars($conn->error);
    }
} else {
    $error_message = "Invalid category ID specified.";
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<div class="container mt-5">
    <?php if ($category_name): ?>
        <h1 class="mb-4">Category: <?php echo htmlspecialchars($category_name); ?></h1>
        <hr>

        <?php if (!empty($blog_posts)): ?>
        <div class="row mt-4">
            <?php foreach ($blog_posts as $post): 
                $excerpt = create_excerpt($post['content']);
                $image_path = !empty($post['image']) ? htmlspecialchars($post['image']) : 'https://via.placeholder.com/300x200.png?text=No+Image';
                // Adjust path if it's relative (e.g., 'uploads/image.jpg')
                if (!empty($post['image']) && !preg_match('/^(http|https):\/\//', $image_path)) {
                     $image_path = '../' . $image_path; // Assuming image path stored is relative to root like 'uploads/image.jpg'
                }
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?php echo $image_path; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($post['title']); ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars($excerpt); ?></p>
                        <a href="view.php?id=<?php echo $post['id']; ?>" class="btn btn-primary mt-auto">Read More</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div> <!-- /.row -->

        <!-- Pagination Placeholder (Static for now) -->
        <nav aria-label="Page navigation example" class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                </li>
                <li class="page-item active" aria-current="page"><a class="page-link" href="#">1 <span class="sr-only">(current)</span></a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
        <?php elseif (empty($error_message)): // Only show "no posts" if there wasn't a category finding error ?>
            <div class="alert alert-info" role="alert">
                No posts found in this category yet.
            </div>
        <?php endif; ?>

    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
         <a href="../index.php" class="btn btn-primary">Back to Homepage</a>
    <?php endif; ?>

</div> <!-- /.container -->

<?php
require_once __DIR__ . '/../includes/footer.php';
// $conn->close(); // Connection closing handled by db.php shutdown function
?>
