<?php
include 'config/db.php';
include 'includes/header.php';
include 'includes/nav.php';

$featured_sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 3";
$featured_result = $conn->query($featured_sql);
?>

<div class="container">
    <div class="hero-section text-center">
        <h1 class="mb-3">Welcome to the Online Second-Hand Marketplace</h1>
        <p class="lead">
            Buy and sell electronics, clothing, books, collectibles, vinyl records, CDs, and more.
        </p>
        <a href="products.php" class="btn btn-primary btn-lg mt-3">Browse Products</a>
    </div>

    <div class="mt-5">
        <h2 class="text-center mb-4">Latest Products</h2>
        <div class="row">
            <?php if ($featured_result && $featured_result->num_rows > 0): ?>
                <?php while ($product = $featured_result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="Product Image">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...</p>
                                <p class="fw-bold">$<?php echo number_format($product['price'], 2); ?></p>
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary mt-auto">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">No featured products available yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>