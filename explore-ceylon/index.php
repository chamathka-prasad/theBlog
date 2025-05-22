<?php
// Main entry point for the Explore Ceylon website
require_once 'db.php'; // Include the database connection

// Helper function to create excerpts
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

// Include the header
require_once 'includes/header.php';

// Include the navigation bar
require_once 'includes/nav.php';

// Include the hero section
require_once 'includes/hero.php';
?>

<main role="main">
    <div class="container">
        <!-- Top Destinations Section -->
        <section id="top-destinations" class="py-5">
            <h2>Top Destinations</h2>
            <div class="row">
                <?php
                // Fetch Top 3 Destinations (most recent published blogs)
                $top_dest_stmt = $conn->prepare("SELECT id, title, content, image FROM blogs WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
                if ($top_dest_stmt) {
                    $top_dest_stmt->execute();
                    $top_dest_result = $top_dest_stmt->get_result();
                    if ($top_dest_result->num_rows > 0) {
                        while ($blog = $top_dest_result->fetch_assoc()) {
                            $excerpt = create_excerpt($blog['content']);
                            $image_path = !empty($blog['image']) ? htmlspecialchars($blog['image']) : 'https://via.placeholder.com/300x200.png?text=No+Image';
                            // Ensure image path starts with 'uploads/' or is a full URL. For now, assume it's relative to root.
                            if (!empty($blog['image']) && !preg_match('/^(http|https):\/\//', $blog['image'])) {
                                 $image_path = '' . $image_path; // Prepend base URL if needed, or assume it's like 'uploads/image.jpg'
                            }
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo $image_path; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($blog['title']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($blog['title']); ?></h5>
                            <p class="card-text flex-grow-1"><?php echo htmlspecialchars($excerpt); ?></p>
                            <a href="blog/view.php?id=<?php echo $blog['id']; ?>" class="btn btn-primary mt-auto">Read More</a>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    } else {
                        echo '<p class="col-12">No destinations found yet.</p>';
                    }
                    $top_dest_stmt->close();
                } else {
                    echo '<p class="col-12">Error fetching destinations: ' . htmlspecialchars($conn->error) . '</p>';
                }
                ?>
            </div>
            <hr>
        </section>
        <!-- End Top Destinations Section -->

        <!-- Explore by Category Section -->
        <section id="explore-by-category" class="py-5 bg-light">
            <h2>Explore by Category</h2>
            <div class="row">
                <?php
                // Fetch all categories
                $cat_stmt = $conn->prepare("SELECT c.id, c.name, COUNT(b.id) as post_count FROM categories c LEFT JOIN blogs b ON c.id = b.category_id AND b.status = 'published' GROUP BY c.id, c.name ORDER BY c.name ASC");
                if ($cat_stmt) {
                    $cat_stmt->execute();
                    $cat_result = $cat_stmt->get_result();
                    if ($cat_result->num_rows > 0) {
                        while ($category = $cat_result->fetch_assoc()) {
                ?>
                <div class="col-md-3 mb-2">
                    <a href="blog/category.php?id=<?php echo $category['id']; ?>" class="btn btn-outline-primary btn-block">
                        <?php echo htmlspecialchars($category['name']); ?> (<?php echo $category['post_count']; ?>)
                    </a>
                </div>
                <?php
                        }
                    } else {
                        echo '<p class="col-12">No categories found.</p>';
                    }
                    $cat_stmt->close();
                } else {
                     echo '<p class="col-12">Error fetching categories: ' . htmlspecialchars($conn->error) . '</p>';
                }
                ?>
            </div>
            <hr>
        </section>
        <!-- End Explore by Category Section -->

        <!-- Recent Blogs Section -->
        <section id="recent-blogs" class="py-5">
            <h2>Recent Blogs</h2>
            <div class="row">
                <?php
                // Fetch 5 most recent published blogs
                $recent_blogs_stmt = $conn->prepare("SELECT id, title, content, image FROM blogs WHERE status = 'published' ORDER BY created_at DESC LIMIT 5");
                if ($recent_blogs_stmt) {
                    $recent_blogs_stmt->execute();
                    $recent_blogs_result = $recent_blogs_stmt->get_result();
                    if ($recent_blogs_result->num_rows > 0) {
                        while ($blog = $recent_blogs_result->fetch_assoc()) {
                            $excerpt = create_excerpt($blog['content'], 100);
                            $image_path = !empty($blog['image']) ? htmlspecialchars($blog['image']) : 'https://via.placeholder.com/300x200.png?text=No+Image';
                             if (!empty($blog['image']) && !preg_match('/^(http|https):\/\//', $blog['image'])) {
                                 $image_path = '' . $image_path; 
                            }
                ?>
                <div class="col-md-4 mb-4"> <!-- Changed from col-md-6 to col-md-4 for potentially more items -->
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo $image_path; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($blog['title']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($blog['title']); ?></h5>
                            <p class="card-text flex-grow-1"><?php echo htmlspecialchars($excerpt); ?></p>
                            <a href="blog/view.php?id=<?php echo $blog['id']; ?>" class="btn btn-info btn-sm mt-auto">Read More</a>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    } else {
                        echo '<p class="col-12">No recent blog posts found.</p>';
                    }
                    $recent_blogs_stmt->close();
                } else {
                     echo '<p class="col-12">Error fetching recent blogs: ' . htmlspecialchars($conn->error) . '</p>';
                }
                ?>
            </div>
            <hr>
        </section>
        <!-- End Recent Blogs Section -->

        <!-- 3D Interactive Map Section -->
        <section id="interactive-map" class="py-5 bg-light">
            <h2>3D Interactive Map</h2>
            <!-- Placeholder for the 3D map -->
            <div id="map-container" style="width:100%; height:450px; background-color:#e0e0e0; display: flex; align-items: center; justify-content: center;">
                 <p class="text-muted">Interactive Map Placeholder</p>
            </div>
            <!-- End placeholder -->
        </section>
        <!-- End 3D Interactive Map Section -->

    </div> <!-- /container -->
</main>

<?php
// Include the footer
require_once 'includes/footer.php';
// $conn->close(); // Connection is closed in db.php via register_shutdown_function if still open
?>
