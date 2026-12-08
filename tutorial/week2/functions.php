
<?php

// Exercise 12: Format Price Function
function formatPrice($price) {
    return "Rs. " . number_format($price);
}


// Exercise 13: Get Products Under Price Function
function getProductsUnderPrice($products, $maxPrice) {

    return array_filter($products, function($item) use ($maxPrice) {
        return $item["price"] <= $maxPrice;
    });

}

?>
