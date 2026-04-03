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
$user = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email.";
    }

    if (empty($errors)) {
        $sql = "UPDATE users SET name = ?, email = ?, is_admin = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssii", $name, $email, $is_admin, $id);

        if ($stmt->execute()) {
            $success = "User updated successfully!";
        } else {
            $errors[] = "Could not update user.";
        }

        $stmt->close();
    }
}

if (isset($_GET['id']) || isset($_POST['id'])) {
    $user_id = isset($_GET['id']) ? intval($_GET['id']) : intval($_POST['id']);

    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
    }

    $stmt->close();
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Edit User</h2>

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

    <?php if ($user): ?>
        <div class="card shadow p-4">
            <form method="POST" action="">
                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_admin" class="form-check-input" id="is_admin" <?php if ($user['is_admin'] == 1) echo "checked"; ?>>
                    <label class="form-check-label" for="is_admin">Make Admin</label>
                </div>

                <button type="submit" name="update_user" class="btn btn-warning w-100">Update User</button>
            </form>

            <div class="mt-3 text-center">
                <a href="users.php" class="btn btn-outline-secondary">Back to Users</a>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger text-center">User not found.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>