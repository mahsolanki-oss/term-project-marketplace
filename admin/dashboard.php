<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/nav.php';

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Admin Dashboard</h2>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-4">
                <h4>Manage Products</h4>
                <p>Add, edit, and delete listings.</p>
                <a href="add_product.php" class="btn btn-primary mb-2">Add Product</a>
                <a href="edit_product.php" class="btn btn-warning mb-2">Edit Products</a>
                <a href="delete_product.php" class="btn btn-danger">Delete Products</a>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-4">
                <h4>View Orders</h4>
                <p>Check all user orders here.</p>
                <a href="orders.php" class="btn btn-success">View Orders</a>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center p-4">
                <h4>Manage Users</h4>
                <p>Optional but useful for extra marks.</p>
                <a href="users.php" class="btn btn-dark">Manage Users</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>