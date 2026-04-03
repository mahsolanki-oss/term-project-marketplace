<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/nav.php';

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}

$errors = [];
$success = "";

/* UPDATE PRODUCT */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $image_url = trim($_POST['image_url']);
    $category = trim($_POST['category']);
    $product_condition = trim($_POST['product_condition']);
    $stock = trim($_POST['stock']);

    if (empty($name)) {
        $errors[] = "Product name is required.";
    }
    if (empty($description)) {
        $errors[] = "Description is required.";
    }
    if (empty($price) || !is_numeric($price) || $price <= 0) {
        $errors[] = "Enter a valid price.";
    }
    if (empty($image_url)) {
        $errors[] = "Image path is required.";
    }
    if (empty($category)) {
        $errors[] = "Category is required.";
    }
    if (empty($product_condition)) {
        $errors[] = "Condition is required.";
    }
    if (empty($stock) || !is_numeric($stock) || $stock < 0) {
        $errors[] = "Enter a valid stock quantity.";
    }

    if (empty($errors)) {
        $sql = "UPDATE products 
                SET name = ?, description = ?, price = ?, image_url = ?, category = ?, product_condition = ?, stock = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdsssii", $name, $description, $price, $image_url, $category, $product_condition, $stock, $id);

        if ($stmt->execute()) {
            $success = "Product updated successfully!";
        } else {
            $errors[] = "Something went wrong while updating.";
        }

        $stmt->close();
    }
}

/* GET PRODUCT FOR EDIT */
$edit_product = null;
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result_edit = $stmt->get_result();

    if ($result_edit->num_rows == 1) {
        $edit_product = $result_edit->fetch_assoc();
    }

    $stmt->close();
}

/* FETCH ALL PRODUCTS */
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Edit Products</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?php echo $error; ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <?php if ($edit_product): ?>
        <div class="card shadow p-4 mb-5">
            <h4 class="mb-3">Edit Product ID #<?php echo $edit_product['id']; ?></h4>

            <form method="POST" action="">
                <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($edit_product['name']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($edit_product['description']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="text" name="price" class="form-control" value="<?php echo htmlspecialchars($edit_product['price']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Image Path</label>
                    <input type="text" name="image_url" class="form-control" value="<?php echo htmlspecialchars($edit_product['image_url']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="Electronics" <?php if ($edit_product['category'] == "Electronics") echo "selected"; ?>>Electronics</option>
                        <option value="Clothing" <?php if ($edit_product['category'] == "Clothing") echo "selected"; ?>>Clothing</option>
                        <option value="Books" <?php if ($edit_product['category'] == "Books") echo "selected"; ?>>Books</option>
                        <option value="Collectibles" <?php if ($edit_product['category'] == "Collectibles") echo "selected"; ?>>Collectibles</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Condition</label>
                    <select name="product_condition" class="form-control">
                        <option value="New" <?php if ($edit_product['product_condition'] == "New") echo "selected"; ?>>New</option>
                        <option value="Like New" <?php if ($edit_product['product_condition'] == "Like New") echo "selected"; ?>>Like New</option>
                        <option value="Good" <?php if ($edit_product['product_condition'] == "Good") echo "selected"; ?>>Good</option>
                        <option value="Used" <?php if ($edit_product['product_condition'] == "Used") echo "selected"; ?>>Used</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo htmlspecialchars($edit_product['stock']); ?>">
                </div>

                <button type="submit" name="update_product" class="btn btn-warning w-100">Update Product</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="card shadow p-4">
        <h4 class="mb-3">All Products</h4>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($product = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td><?php echo $product['stock']; ?></td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>

        <div class="mt-3">
            <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>