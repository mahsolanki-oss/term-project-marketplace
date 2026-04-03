<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/term_project/index.php">Marketplace</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/term_project/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/term_project/products.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/term_project/cart.php">Cart</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/term_project/orders.php">Orders</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/term_project/sell_item.php">Sell Item</a>
                </li>
            </ul>

            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/term_project/admin/dashboard.php">Admin</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <span class="nav-link text-light">
                            Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/term_project/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/term_project/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/term_project/register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>