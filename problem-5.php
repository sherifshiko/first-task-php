<?php

$targetCategory = "Books";
$totla = 0;
$cart = [
    ["name" => "PHP Guide", "category" => "Books", "price" => 29.99, "qty" => 1],
    ["name" => "Coffee Mug", "category" => "Kitchen", "price" => 12.50, "qty" => 2],
    ["name" => "SQL Pocket Reference", "category" => "Books", "price" => 19.50, "qty" => 2],
    ["name" => "Desk Lamp", "category" => "Office", "price" => 34.00, "qty" => 1],
];

foreach ($cart as $item) {
    if ($item["category"] == $targetCategory) {
        $lineTotal = $item["price"] * $item["qty"];
        echo $item["name"] . " (x" . $item["qty"] . ") : " . $lineTotal . "<br />";
        $totla += $lineTotal;
    }
}

echo "Cart Total: " . $totla; 