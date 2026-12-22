
<?php
require __DIR__ . '/connect.php';

// Get product ID
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Find product
$stmt = $pdo->prepare(
    'SELECT ProductID, ProductName, ProductImage
     FROM Products
     WHERE ProductID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Product not found.');
}

$error = '';

// Delete product after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $stmt = $pdo->prepare(
            'DELETE FROM Products WHERE ProductID = :id'
        );

        $stmt->execute(['id' => $id]);

        // Delete associated image
        if (!empty($record['ProductImage'])) {

            $path = __DIR__ . '/uploads/'
                . basename($record['ProductImage']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This product could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Delete Product</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add Product</a>
    </nav>
</header>

<main>

    <h2>Confirm Deletion</h2>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($record['ProductName']) ?></strong>?
    </p>

    <form method="post">

        <button type="submit">Yes, Delete</button>

        <a href="index.php">Cancel</a>

    </form>

</main>

<footer>
    <p>&copy; 2026 My Products</p>
</footer>

</body>
</html>
