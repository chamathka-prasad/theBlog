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
$error_message = '';

// Fetch categories
$stmt = $conn->prepare("SELECT id, name FROM categories ORDER BY name ASC");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    $stmt->close();
} else {
    $error_message = "Error fetching categories: " . htmlspecialchars($conn->error);
}

// For the modal, we'll keep it simple for now.
// Actual add/edit logic would go into separate processing files.
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Categories</h2>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#categoryModal" onclick="prepareAddCategory()">
            <i class="fas fa-plus-circle mr-1"></i>Add New Category
        </button>
    </div>
    <hr>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Placeholder for submission messages -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?>">
            <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message'], $_SESSION['message_type']); ?>
        </div>
    <?php endif; ?>


    <?php if (empty($categories) && empty($error_message)): ?>
        <div class="alert alert-info">No categories found. <a href="#" data-toggle="modal" data-target="#categoryModal" onclick="prepareAddCategory()">Add one now!</a></div>
    <?php elseif (!empty($categories)): ?>
    <table class="table table-striped mt-4">
        <thead>
            <tr>
                <th scope="col">#ID</th>
                <th scope="col">Name</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
            <tr>
                <th scope="row"><?php echo htmlspecialchars($category['id']); ?></th>
                <td><?php echo htmlspecialchars($category['name']); ?></td>
                <td>
                    <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#categoryModal" 
                            data-id="<?php echo htmlspecialchars($category['id']); ?>" 
                            data-name="<?php echo htmlspecialchars($category['name']); ?>" 
                            onclick="prepareEditCategory(this)">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <!-- Delete functionality not in this subtask, uses a placeholder form -->
                    <form action="delete_category_process.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                        <input type="hidden" name="category_id" value="<?php echo htmlspecialchars($category['id']); ?>">
                        <button type="submit" class="btn btn-sm btn-danger disabled" aria-disabled="true" title="Delete (Not Implemented)">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <!-- Modal for Adding/Editing Category -->
    <div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="categoryModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="categoryForm" action="category_process.php" method="POST"> <!-- Action will be set by JS or be a generic handler -->
                    <div class="modal-header">
                        <h5 class="modal-title" id="categoryModalLabel">Add New Category</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="category_id" id="category_id_modal">
                        <div class="form-group">
                            <label for="category_name_modal">Category Name</label>
                            <input type="text" class="form-control" id="category_name_modal" name="name" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="save_category" class="btn btn-primary">Save Category</button> 
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function prepareAddCategory() {
    document.getElementById('categoryForm').action = 'add_category_process.php'; // Or a general handler
    document.getElementById('categoryModalLabel').textContent = 'Add New Category';
    document.getElementById('category_id_modal').value = '';
    document.getElementById('category_name_modal').value = '';
}

function prepareEditCategory(button) {
    document.getElementById('categoryForm').action = 'edit_category_process.php'; // Or a general handler
    document.getElementById('categoryModalLabel').textContent = 'Edit Category';
    document.getElementById('category_id_modal').value = button.getAttribute('data-id');
    document.getElementById('category_name_modal').value = button.getAttribute('data-name');
}

// Clear modal on hide (optional, good for UX)
$('#categoryModal').on('hidden.bs.modal', function () {
    prepareAddCategory(); // Reset to "add" mode
});
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
// $conn->close(); // Handled by db.php
?>
