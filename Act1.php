<?php

$productNames = ["Laptop", "Smartphone", "Headphones", "Powerbank", "Tablet"];
$productPrices = [30000, 25000, 3500, 1000, 15000];


echo "Available Products: " . implode(", ", $productNames) . "<br>";
echo "First product price: ₱" . $productPrices[0] . "<br>";
echo "Last product price: ₱" . $productPrices[count($productPrices) - 1] . "<br><br>";




$laptop = [
    "name" => "Laptop",
    "price" => 30000,
    "brand" => "APPLE",
    "inStock" => true,
    "description" => "Highly recommend for gaming and working."
];


$laptop["warranty"] = "2 years";

echo "Name: " . $laptop["name"] . "<br>";
echo "Price: ₱" . $laptop["price"] . "<br>";
echo "Brand: " . $laptop["brand"] . "<br>";
echo "In stock: " . ($laptop["inStock"] ? "Yes" : "No") . "<br>";
echo "Description: " . $laptop["description"] . "<br>";
echo "Warranty: " . $laptop["warranty"] . "<br><br>";





$catalog = [
    [
        "id" => 1,
        "name" => "Laptop",
        "price" => 30000,
        "inStock" => true
    ],
    [
        "id" => 2,
        "name" => "Powerbank",
        "price" => 1000,
        "inStock" => false
    ],
    [
        "id" => 3,
        "name" => "Headphones",
        "price" => 3500,
        "inStock" => true
    ],
    [
        "id" => 4,
        "name" => "Tablet",
        "price" => 15000,
        "inStock" => true
    ]
];

foreach ($catalog as $product) {
    echo $product["name"] . " - ₱" . number_format($product["price"], 2) . " ";
    echo "In Stock: " . ($product["inStock"] ? "Yes" : "No");
    echo "<br>";
}
?>