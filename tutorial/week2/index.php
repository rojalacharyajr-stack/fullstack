
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php

    // Load functions.php
    require_once "functions.php";


    // Exercise 1: Product Categories
    echo "<h2>Exercise 1: Product Categories</h2>";

    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    foreach ($categories as $category) {
        echo $category . "<br>";
    }


    // Exercise 2: Single Product
    echo "<h2>Exercise 2: Single Product</h2>";

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "Name: " . $product["name"] . "<br>";
    echo "Price: " . formatPrice($product["price"]) . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";


    // Exercise 3: Multidimensional Array
    echo "<h2>Exercise 3: Product Catalogue</h2>";

    $products = [
        [
            "id" => 101,
            "name" => "Wireless Mouse",
            "category" => "Accessories",
            "price" => 850,
            "stock" => 12
        ],
        [
            "id" => 102,
            "name" => "USB-C Cable",
            "category" => "Accessories",
            "price" => 350,
            "stock" => 25
        ],
        [
            "id" => 103,
            "name" => "Laptop",
            "category" => "Laptops",
            "price" => 75000,
            "stock" => 5
        ],
        [
            "id" => 104,
            "name" => "Headphones",
            "category" => "Audio",
            "price" => 2500,
            "stock" => 8
        ],
        [
            "id" => 105,
            "name" => "Smartphone",
            "category" => "Phones",
            "price" => 45000,
            "stock" => 0
        ]
    ];


    // Exercise 4: Display All Products
    echo "<h2>Exercise 4: Product Catalogue</h2>";

    foreach ($products as $item) {
        echo "ID: " . $item["id"] . "<br>";
        echo "Name: " . $item["name"] . "<br>";
        echo "Category: " . $item["category"] . "<br>";
        echo "Price: " . formatPrice($item["price"]) . "<br>";
        echo "Stock: " . $item["stock"] . "<br>";
        echo "<hr>";
    }


    // Exercise 5: Products with Price Greater Than 500
    echo "<h2>Exercise 5: Products Above Rs. 500</h2>";

    $expensiveProducts = array_filter($products, function($item) {
        return $item["price"] > 500;
    });

    foreach ($expensiveProducts as $item) {
        echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
    }


    // Exercise 6: Products with Stock Below 10
    echo "<h2>Exercise 6: Products with Stock Below 10</h2>";

    $lowStockProducts = array_filter($products, function($item) {
        return $item["stock"] < 10;
    });

    foreach ($lowStockProducts as $item) {
        echo $item["name"] . " - Stock: " . $item["stock"] . "<br>";
    }


    // Exercise 7: Product Names Using array_map()
    echo "<h2>Exercise 7: Product Names</h2>";

    $productNames = array_map(function($item) {
        return $item["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo $name . "<br>";
    }


    // Exercise 8: Product Display Strings
    echo "<h2>Exercise 8: Product Display Strings</h2>";

    $productDisplays = array_map(function($item) {
        return $item["name"] . " - " . formatPrice($item["price"]);
    }, $products);

    foreach ($productDisplays as $display) {
        echo $display . "<br>";
    }


    // Exercise 9: Calculate Total Stock Value
    echo "<h2>Exercise 9: Total Stock Value</h2>";

    $totalStockValue = array_reduce($products, function($total, $item) {
        return $total + ($item["price"] * $item["stock"]);
    }, 0);

    echo "Total Stock Value: " . formatPrice($totalStockValue) . "<br>";


    // Exercise 10: Count Products with Stock Greater Than Zero
    echo "<h2>Exercise 10: Available Products</h2>";

    $availableProducts = array_reduce($products, function($count, $item) {
        return $count + ($item["stock"] > 0 ? 1 : 0);
    }, 0);

    echo "Available Products: " . $availableProducts . "<br>";


    // Exercise 11: Reverse Product Catalogue
    echo "<h2>Exercise 11: Reversed Product Catalogue</h2>";

    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $item) {
        echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
    }


    // Exercise 12: Format Price Function
    echo "<h2>Exercise 12: Format Price Function</h2>";

    echo formatPrice(850) . "<br>";


    // Exercise 13: Products Under Rs. 1000
    echo "<h2>Exercise 13: Products Under Rs. 1000</h2>";

    $affordableProducts = getProductsUnderPrice($products, 1000);

    foreach ($affordableProducts as $item) {
        echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
    }


    // Exercise 14: Functions moved to functions.php
    echo "<h2>Exercise 14: Functions Successfully Loaded</h2>";

    echo "functions.php has been included successfully.";

    ?>

</body>
</html>
