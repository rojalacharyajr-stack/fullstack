
<?php
require __DIR__ . '/connect.php';

$errors = [];
$productName = '';
$price = '';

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

    if (!$errors) {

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

        // Save uploaded image
        if (!$errors && $mime !== null) {

            $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

            $imagePath = __DIR__ . '/uploads/' . $imageFile;

            if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
                $errors[] = 'The image could not be saved.';
                $imageFile = null;
                $imagePath = null;
            }
        }

        // Insert product into database
        if (!$errors) {

            try {

                $stmt = $pdo->prepare(
                    'INSERT INTO Products (ProductName, Price, ProductImage)
                     VALUES (:name, :price, :image)'
                );

                $stmt->execute([
                    'name' => $productName,
                    'price' => $price,
                    'image' => $imageFile
                ]);

                header('Location: index.php');
                exit;

            } catch (PDOException $e) {

                if ($imagePath !== null && is_file($imagePath)) {
                    unlink($imagePath);
                }

                error_log($e->getMessage());

                $errors[] = 'The product could not be saved. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Add New Product</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add Product</a>
    </nav>
</header>

<main>

    <h2>Product Details</h2>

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

        <label for="file">
            Image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input
            type="file"
            id="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <button type="submit">Add Product</button>

    </form>

</main>

<footer>
    <p>&copy; 2026 My Products</p>
</footer>

</body>
</html>
