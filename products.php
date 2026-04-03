<?php
include 'config/db.php';
include 'includes/header.php';
include 'includes/nav.php';

$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($category) && !empty($search)) {
    $sql = "SELECT * FROM products WHERE category = ? AND name LIKE ?";
    $stmt = $conn->prepare($sql);
    $search_param = "%" . $search . "%";
    $stmt->bind_param("ss", $category, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif (!empty($category)) {
    $sql = "SELECT * FROM products WHERE category = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif (!empty($search)) {
    $sql = "SELECT * FROM products WHERE name LIKE ?";
    $stmt = $conn->prepare($sql);
    $search_param = "%" . $search . "%";
    $stmt->bind_param("s", $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM products ORDER BY created_at DESC";
    $result = $conn->query($sql);
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Browse Products</h2>

    <form method="GET" class="row mb-4">
        <div class="col-md-8 mb-2">
            <input type="text" name="search" class="form-control" placeholder="Search products by name" value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-4 mb-2">
            <button type="submit" class="btn btn-dark w-100">Search</button>
        </div>
    </form>

    <div class="mb-4 text-center">
        <a href="products.php" class="btn btn-outline-dark btn-sm m-1">All</a>
        <a href="products.php?category=Electronics" class="btn btn-outline-primary btn-sm m-1">Electronics</a>
        <a href="products.php?category=Clothing" class="btn btn-outline-primary btn-sm m-1">Clothing</a>
        <a href="products.php?category=Books" class="btn btn-outline-primary btn-sm m-1">Books</a>
        <a href="products.php?category=Collectibles" class="btn btn-outline-primary btn-sm m-1">Collectibles</a>
    </div>

    <div class="row">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($product = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="Product Image">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...</p>
                            <p class="mb-1"><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
                            <p class="mb-1"><strong>Condition:</strong> <?php echo htmlspecialchars($product['product_condition']); ?></p>
                            <p class="fw-bold">$<?php echo number_format($product['price'], 2); ?></p>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary mt-auto">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No products found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>