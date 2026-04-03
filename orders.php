<?php
include 'config/db.php';
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">My Orders</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($order = $result->fetch_assoc()): ?>
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Order #<?php echo $order['id']; ?></h5>
                    <p class="mb-1"><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
                    <p class="mb-1"><strong>Total:</strong> $<?php echo number_format($order['total_price'], 2); ?></p>
                    <p class="mb-0"><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info text-center">You have not placed any orders yet.</div>
        <div class="text-center">
            <a href="products.php" class="btn btn-primary">Browse Products</a>
        </div>
    <?php endif; ?>
</div>

<?php
$stmt->close();
include 'includes/footer.php';
?>