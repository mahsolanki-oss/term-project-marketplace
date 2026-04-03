<?php
include 'config/db.php';
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ADD TO CART */
if (isset($_GET['add'])) {
    $product_id = intval($_GET['add']);

    // Check if product exists
    $check_product = "SELECT id, stock FROM products WHERE id = ?";
    $stmt = $conn->prepare($check_product);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product_result = $stmt->get_result();

    if ($product_result->num_rows == 1) {
        $product = $product_result->fetch_assoc();

        if ($product['stock'] > 0) {
            // Check if already in cart
            $check_cart = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
            $stmt2 = $conn->prepare($check_cart);
            $stmt2->bind_param("ii", $user_id, $product_id);
            $stmt2->execute();
            $cart_result = $stmt2->get_result();

            if ($cart_result->num_rows > 0) {
                $cart_item = $cart_result->fetch_assoc();
                $new_quantity = $cart_item['quantity'] + 1;

                $update_cart = "UPDATE cart SET quantity = ? WHERE id = ?";
                $stmt3 = $conn->prepare($update_cart);
                $stmt3->bind_param("ii", $new_quantity, $cart_item['id']);
                $stmt3->execute();
                $stmt3->close();
            } else {
                $insert_cart = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)";
                $stmt3 = $conn->prepare($insert_cart);
                $stmt3->bind_param("ii", $user_id, $product_id);
                $stmt3->execute();
                $stmt3->close();
            }

            $stmt2->close();
        }
    }

    $stmt->close();
    header("Location: cart.php");
    exit();
}

/* REMOVE FROM CART */
if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);

    $delete_sql = "DELETE FROM cart WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: cart.php");
    exit();
}

/* FETCH CART ITEMS */
$sql = "SELECT cart.id AS cart_id, cart.quantity, products.id AS product_id, products.name, products.price, products.image_url
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Your Cart</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="row">
            <?php while ($item = $result->fetch_assoc()): ?>
                <?php $subtotal = $item['price'] * $item['quantity']; ?>
                <?php $total += $subtotal; ?>

                <div class="col-md-12 mb-4">
                    <div class="card shadow-sm">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-3">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="img-fluid rounded-start" alt="Product Image">
                            </div>
                            <div class="col-md-9">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                    <p class="card-text mb-1"><strong>Price:</strong> $<?php echo number_format($item['price'], 2); ?></p>
                                    <p class="card-text mb-1"><strong>Quantity:</strong> <?php echo $item['quantity']; ?></p>
                                    <p class="card-text mb-3"><strong>Subtotal:</strong> $<?php echo number_format($subtotal, 2); ?></p>

                                    <a href="cart.php?remove=<?php echo $item['cart_id']; ?>" class="btn btn-danger btn-sm">Remove</a>
                                    <a href="product.php?id=<?php echo $item['product_id']; ?>" class="btn btn-outline-secondary btn-sm">View Product</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="text-end">
            <h4>Total: $<?php echo number_format($total, 2); ?></h4>
            <a href="checkout.php" class="btn btn-success mt-2">Proceed to Checkout</a>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">Your cart is empty.</div>
        <div class="text-center">
            <a href="products.php" class="btn btn-primary">Browse Products</a>
        </div>
    <?php endif; ?>
</div>

<?php
$stmt->close();
include 'includes/footer.php';
?>