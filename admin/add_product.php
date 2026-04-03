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

$name = "";
$description = "";
$price = "";
$image_url = "";
$category = "";
$product_condition = "";
$stock = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $image_url = trim($_POST['image_url']);
    $category = trim($_POST['category']);
    $product_condition = trim($_POST['product_condition']);
    $stock = trim($_POST['stock']);
    $seller_id = $_SESSION['user_id'];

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

    if (empty($stock) || !is_numeric($stock) || $stock < 1) {
        $errors[] = "Enter a valid stock quantity.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO products (name, description, price, image_url, category, product_condition, stock, seller_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdsssii", $name, $description, $price, $image_url, $category, $product_condition, $stock, $seller_id);

        if ($stmt->execute()) {
            $success = "Product added successfully!";
            $name = $description = $price = $image_url = $category = $product_condition = $stock = "";
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow p-4">
                <h2 class="text-center mb-4">Admin Add Product</h2>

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

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($description); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="text" name="price" class="form-control" value="<?php echo htmlspecialchars($price); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image Path</label>
                        <input type="text" name="image_url" class="form-control" placeholder="assets/images/product.jpg" value="<?php echo htmlspecialchars($image_url); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-control">
                            <option value="">Select Category</option>
                            <option value="Electronics" <?php if ($category == "Electronics") echo "selected"; ?>>Electronics</option>
                            <option value="Clothing" <?php if ($category == "Clothing") echo "selected"; ?>>Clothing</option>
                            <option value="Books" <?php if ($category == "Books") echo "selected"; ?>>Books</option>
                            <option value="Collectibles" <?php if ($category == "Collectibles") echo "selected"; ?>>Collectibles</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Condition</label>
                        <select name="product_condition" class="form-control">
                            <option value="">Select Condition</option>
                            <option value="New" <?php if ($product_condition == "New") echo "selected"; ?>>New</option>
                            <option value="Like New" <?php if ($product_condition == "Like New") echo "selected"; ?>>Like New</option>
                            <option value="Good" <?php if ($product_condition == "Good") echo "selected"; ?>>Good</option>
                            <option value="Used" <?php if ($product_condition == "Used") echo "selected"; ?>>Used</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" value="<?php echo htmlspecialchars($stock); ?>">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Add Product</button>
                </form>

                <div class="text-center mt-3">
                    <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>