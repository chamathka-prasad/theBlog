<?php
// This is explore-ceylon/blog/view.php
require_once __DIR__ . '/../db.php'; // Correct path to db.php

// Helper function to create excerpts (can be moved to a general helpers.php if used widely)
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

$blog_post = null;
$related_blogs = [];
$error_message = '';
$blog_id = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $blog_id = intval($_GET['id']);

    // Fetch the blog post
    $stmt = $conn->prepare("
        SELECT b.id, b.title, b.content, b.image, b.created_at, 
               u.name AS author_name, c.id AS category_id, c.name AS category_name
        FROM blogs b
        JOIN users u ON b.author_id = u.id
        JOIN categories c ON b.category_id = c.id
        WHERE b.id = ? AND b.status = 'published'
    ");

    if ($stmt) {
        $stmt->bind_param("i", $blog_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $blog_post = $result->fetch_assoc();

            // Fetch related blogs (from the same category, excluding current post)
            $related_stmt = $conn->prepare("
                SELECT id, title, image, content FROM blogs 
                WHERE category_id = ? AND id != ? AND status = 'published' 
                ORDER BY created_at DESC LIMIT 3
            ");
            if ($related_stmt) {
                $related_stmt->bind_param("ii", $blog_post['category_id'], $blog_id);
                $related_stmt->execute();
                $related_result = $related_stmt->get_result();
                while ($row = $related_result->fetch_assoc()) {
                    $related_blogs[] = $row;
                }
                $related_stmt->close();
            } else {
                $error_message .= " Error preparing related blogs query: " . htmlspecialchars($conn->error);
            }

        } else {
            $error_message = "Blog post not found or not published.";
        }
        $stmt->close();
    } else {
        $error_message = "Error preparing main blog post query: " . htmlspecialchars($conn->error);
    }
} else {
    $error_message = "Invalid blog ID specified.";
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-lg-8">
            <?php if ($blog_post): ?>
            <!-- Blog Post Display Area -->
            <article>
                <!-- Blog Title -->
                <h1 class="mb-3"><?php echo htmlspecialchars($blog_post['title']); ?></h1>

                <!-- Post Meta -->
                <p class="text-muted">
                    Posted by <?php echo htmlspecialchars($blog_post['author_name']); ?> on <?php echo date("F j, Y", strtotime($blog_post['created_at'])); ?> 
                    | Category: <a href="category.php?id=<?php echo $blog_post['category_id']; ?>"><?php echo htmlspecialchars($blog_post['category_name']); ?></a>
                </p>
                <hr>

                <!-- Feature Image -->
                <?php 
                $image_path = !empty($blog_post['image']) ? htmlspecialchars($blog_post['image']) : 'https://via.placeholder.com/800x400.png?text=No+Feature+Image';
                // Adjust path if it's relative (e.g., 'uploads/image.jpg')
                if (!empty($blog_post['image']) && !preg_match('/^(http|https):\/\//', $image_path)) {
                    $image_path = '../' . $image_path; // Assuming image path stored is relative to root like 'uploads/image.jpg'
                }
                ?>
                <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($blog_post['title']); ?>" class="img-fluid mb-4 rounded">

                <!-- Blog Content -->
                <div class="post-content mb-4">
                    <?php echo nl2br(htmlspecialchars($blog_post['content'])); // Using htmlspecialchars and nl2br for basic formatting ?>
                    
                    <!-- Dynamic content sections like History, How to Reach, etc., would be part of the main 'content' -->
                    <!-- If they are separate fields in DB, fetch and display them here -->
                </div>
                <hr>
            </article>

            <!-- Related Blogs Section -->
            <?php if (!empty($related_blogs)): ?>
            <section id="related-blogs" class="mt-5 mb-5">
                <h3>Related Blogs</h3>
                <div class="row">
                    <?php foreach ($related_blogs as $related_post): 
                        $related_image_path = !empty($related_post['image']) ? htmlspecialchars($related_post['image']) : 'https://via.placeholder.com/300x200.png?text=No+Image';
                        if (!empty($related_post['image']) && !preg_match('/^(http|https):\/\//', $related_image_path)) {
                            $related_image_path = '../' . $related_image_path;
                        }
                        $related_excerpt = create_excerpt($related_post['content'], 100);
                    ?>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <img src="<?php echo $related_image_path; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($related_post['title']); ?>" style="height: 150px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($related_post['title']); ?></h5>
                                <p class="card-text flex-grow-1"><?php echo htmlspecialchars($related_excerpt); ?></p>
                                <a href="view.php?id=<?php echo $related_post['id']; ?>" class="btn btn-primary btn-sm mt-auto">Read More</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <hr>
            <?php endif; ?>

            <!-- Comments Section (Static for now as per plan) -->
            <section id="comments" class="mt-5">
                <h3>Comments</h3>
                <div class="card my-4">
                    <h5 class="card-header">Leave a Comment:</h5>
                    <div class="card-body">
                        <form>
                            <div class="form-group">
                                <textarea class="form-control" rows="3" placeholder="Write your comment here..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
                <div class="media mb-4">
                    <img class="d-flex mr-3 rounded-circle" src="https://via.placeholder.com/50x50.png?text=User" alt="User Avatar">
                    <div class="media-body">
                        <h5 class="mt-0">Commenter Name</h5>
                        Cras sit amet nibh libero, in gravida nulla. Nulla vel metus scelerisque ante sollicitudin.
                    </div>
                </div>
            </section>

            <?php elseif ($error_message): ?>
                <div class="alert alert-warning" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php else: ?>
                 <div class="alert alert-info" role="alert">
                    Loading post details... If this message persists, the post may not exist or there was an issue.
                </div>
            <?php endif; ?>

        </div> <!-- /.col-lg-8 -->

        <!-- Sidebar Widgets Column -->
        <div class="col-lg-4">
            <div class="card my-4">
                <h5 class="card-header">Search</h5>
                <div class="card-body">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search for...">
                        <span class="input-group-append">
                            <button class="btn btn-secondary" type="button">Go!</button>
                        </span>
                    </div>
                </div>
            </div>
            <div class="card my-4">
                <h5 class="card-header">Categories</h5>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <ul class="list-unstyled mb-0">
                                <?php
                                // Fetch categories for sidebar
                                $sidebar_cat_stmt = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
                                if ($sidebar_cat_stmt && $sidebar_cat_stmt->num_rows > 0) {
                                    while ($cat = $sidebar_cat_stmt->fetch_assoc()) {
                                        echo '<li><a href="category.php?id=' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</a></li>';
                                    }
                                } else {
                                    echo '<li>No categories found.</li>';
                                }
                                // $sidebar_cat_stmt->close(); // Not needed for $conn->query() if result is fetched fully
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- /.col-lg-4 -->

    </div> <!-- /.row -->
</div> <!-- /.container -->

<?php
require_once __DIR__ . '/../includes/footer.php';
// $conn->close(); // Connection closing handled by db.php shutdown function
?>
