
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
    'SELECT ProductID, ProductName, Price, ProductImage
     FROM Products
     WHERE ProductID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Product not found.');
}

$productName = $record['ProductName'];
$price = $record['Price'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $productName = trim($_POST['ProductName'] ?? '');
    $price = trim($_POST['Price'] ?? '');

    // Validate product name
    if ($productName === '' || mb_strlen($productName) > 100) {
        $errors[] = 'Product name is required and must not exceed 100 characters.';
    }

    // Validate price
    if ($price === '' || !is_numeric($price) || $price < 0) {
        $errors[] = 'Please enter a valid price.';
    }

    // Image upload settings
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    // Validate uploaded image
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Save new image
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // Update database
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Products
                 SET ProductName = :name,
                     Price = :price,
                     ProductImage = COALESCE(:image, ProductImage)
                 WHERE ProductID = :id'
            );

            $stmt->execute([
                'name' => $productName,
                'price' => $price,
                'image' => $imageFile,
                'id' => $id
            ]);

            // Remove old image after successful update
            if ($imageFile !== null && !empty($record['ProductImage'])) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['ProductImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The product could not be updated. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Edit Product</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add Product</a>
    </nav>
</header>

<main>

    <h2>Update Product Details</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="ProductName">Product Name</label>

        <input
            type="text"
            id="ProductName"
            name="ProductName"
            value="<?= htmlspecialchars($productName) ?>"
            required
        >

        <label for="Price">Price (Rs.)</label>

        <input
            type="number"
            id="Price"
            name="Price"
            step="0.01"
            min="0"
            value="<?= htmlspecialchars($price) ?>"
            required
        >

        <?php if (!empty($record['ProductImage'])): ?>
            <p>Current image:</p>

            <img
                src="uploads/<?= rawurlencode($record['ProductImage']) ?>"
                alt="Current product image"
                width="150"
            >
        <?php endif; ?>

        <label for="file">
            New Image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input
            type="file"
            id="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <button type="submit">Save Changes</button>

    </form>

</main>

<footer>
    <p>&copy; 2026 My Products</p>
</footer>

</body>
</html>
