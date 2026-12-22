
<?php
require __DIR__ . '/connect.php';

// Search
$search = trim($_GET['q'] ?? '');

// Price filter
$filter = trim($_GET['filter'] ?? '');

// Allow only predefined filter values
$allowedFilters = ['', 'low', 'medium', 'high'];

if (!in_array($filter, $allowedFilters, true)) {
    $filter = '';
}

// Pagination
$page = filter_var(
    $_GET['page'] ?? 1,
    FILTER_VALIDATE_INT
);

if ($page === false || $page < 1) {
    $page = 1;
}

$perPage = 10;

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'ProductName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

// Price filters
if ($filter === 'low') {
    $where[] = 'Price < 500';
}

if ($filter === 'medium') {
    $where[] = 'Price >= 500 AND Price <= 2000';
}

if ($filter === 'high') {
    $where[] = 'Price > 2000';
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

// Count matching products
$count = $pdo->prepare(
    'SELECT COUNT(*) FROM Products' . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

// Calculate pages
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Get products for current page
$sql = 'SELECT ProductID, ProductName, Price, ProductImage
        FROM Products'
        . $whereSql .
        ' ORDER BY ProductID DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

// Bind search parameters
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

// Bind pagination parameters
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$products = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Products</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>

    <h1>My Products</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add Product</a>
    </nav>

</header>

<main>

    <h2>Our Products</h2>

    <!-- Search and Filter Form -->

    <form method="get" action="index.php">

        <input
            type="search"
            name="q"
            placeholder="Search products..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <select name="filter">

            <option value=""
                <?= $filter === '' ? 'selected' : '' ?>>
                All Prices
            </option>

            <option value="low"
                <?= $filter === 'low' ? 'selected' : '' ?>>
                Under Rs. 500
            </option>

            <option value="medium"
                <?= $filter === 'medium' ? 'selected' : '' ?>>
                Rs. 500 - 2000
            </option>

            <option value="high"
                <?= $filter === 'high' ? 'selected' : '' ?>>
                Above Rs. 2000
            </option>

        </select>

        <button type="submit">Search</button>

        <a href="index.php">Reset</a>

    </form>

    <p>
        Total products found: <?= $totalRecords ?>
    </p>

    <!-- Product Cards -->

    <section class="resource-grid">

        <?php if (!$products): ?>

            <p>No records found.</p>

        <?php endif; ?>

        <?php foreach ($products as $product): ?>

            <article class="card">

                <?php if (!empty($product['ProductImage'])): ?>

                    <img
                        src="uploads/<?= rawurlencode($product['ProductImage']) ?>"
                        alt="<?= htmlspecialchars($product['ProductName']) ?>"
                    >

                <?php endif; ?>

                <h3>
                    <?= htmlspecialchars($product['ProductName']) ?>
                </h3>

                <p>
                    Price: Rs.
                    <?= htmlspecialchars($product['Price']) ?>
                </p>

                <a href="edit.php?id=<?= (int) $product['ProductID'] ?>">
                    Edit
                </a>

                <a href="delete.php?id=<?= (int) $product['ProductID'] ?>">
                    Delete
                </a>

            </article>

        <?php endforeach; ?>

    </section>

    <!-- Pagination -->

    <div class="pagination">

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <?php
            $linkParams = [
                'page' => $i
            ];

            if ($search !== '') {
                $linkParams['q'] = $search;
            }

            if ($filter !== '') {
                $linkParams['filter'] = $filter;
            }

            $url = 'index.php?' . http_build_query($linkParams);
            ?>

            <a
                href="<?= htmlspecialchars($url) ?>"
                <?= $i === $page ? 'aria-current="page"' : '' ?>
            >
                <?= $i ?>
            </a>

        <?php endfor; ?>

    </div>

</main>

<footer>

    <p>&copy; 2026 My Products</p>

</footer>

</body>
</html>
