<?php
include 'config/db.php';
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$errors = [];

/* FETCH CART ITEMS */
$sql = "SELECT cart.id AS cart_id, cart.product_id, cart.quantity, products.name, products.price, products.stock
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

$stmt->close();

/* PLACE ORDER */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($cart_items)) {
        $errors[] = "Your cart is empty.";
    }

    foreach ($cart_items as $item) {
        if ($item['quantity'] > $item['stock']) {
            $errors[] = "Not enough stock available for " . htmlspecialchars($item['name']) . ".";
        }
    }

    if (empty($errors)) {
        $conn->begin_transaction();

        try {
            // Create order
            $insert_order = "INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'Pending')";
            $stmt1 = $conn->prepare($insert_order);
            $stmt1->bind_param("id", $user_id, $total);
            $stmt1->execute();

            $order_id = $conn->insert_id;
            $stmt1->close();

            // Insert order items and reduce stock
            foreach ($cart_items as $item) {
                $insert_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmt2 = $conn->prepare($insert_item);
                $stmt2->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
                $stmt2->execute();
                $stmt2->close();

                $update_stock = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stmt3 = $conn->prepare($update_stock);
                $stmt3->bind_param("ii", $item['quantity'], $item['product_id']);
                $stmt3->execute();
                $stmt3->close();
            }

            // Clear cart
            $delete_cart = "DELETE FROM cart WHERE user_id = ?";
            $stmt4 = $conn->prepare($delete_cart);
            $stmt4->bind_param("i", $user_id);
            $stmt4->execute();
            $stmt4->close();

            $conn->commit();

            echo "<script>alert('Order placed successfully!'); window.location='orders.php';</script>";
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "Something went wrong while placing the order.";
        }
    }
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Checkout</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?php echo $error; ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($cart_items)): ?>
        <div class="card shadow p-4">
            <h4 class="mb-3">Order Summary</h4>

            <?php foreach ($cart_items as $item): ?>
                <div class="border-bottom pb-2 mb-2">
                    <p class="mb-1"><strong>Product:</strong> <?php echo htmlspecialchars($item['name']); ?></p>
                    <p class="mb-1"><strong>Price:</strong> $<?php echo number_format($item['price'], 2); ?></p>
                    <p class="mb-1"><strong>Quantity:</strong> <?php echo $item['quantity']; ?></p>
                    <p class="mb-0"><strong>Subtotal:</strong> $<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                </div>
            <?php endforeach; ?>

            <h4 class="text-end mt-3">Total: $<?php echo number_format($total, 2); ?></h4>

            <form method="POST" action="">
                <button type="submit" class="btn btn-success w-100 mt-3">Place Order</button>
            </form>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">Your cart is empty.</div>
        <div class="text-center">
            <a href="products.php" class="btn btn-primary">Browse Products</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>