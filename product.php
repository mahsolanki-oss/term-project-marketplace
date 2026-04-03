<?php
include 'config/db.php';
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Product ID is missing.</div></div>";
    include 'includes/footer.php';
    exit();
}

$product_id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Product not found.</div></div>";
    include 'includes/footer.php';
    exit();
}

$product = $result->fetch_assoc();
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="img-fluid rounded shadow-sm" alt="Product Image">
        </div>

        <div class="col-md-6">
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
            <p class="text-muted"><?php echo htmlspecialchars($product['category']); ?></p>

            <h4 class="text-success mb-3">$<?php echo number_format($product['price'], 2); ?></h4>

            <p><strong>Condition:</strong> <?php echo htmlspecialchars($product['product_condition']); ?></p>
            <p><strong>Stock:</strong> <?php echo htmlspecialchars($product['stock']); ?></p>

            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

            <a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-primary me-2">Add to Cart</a>
            <a href="products.php" class="btn btn-outline-secondary">Back to Products</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>