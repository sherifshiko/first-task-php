<?php

$prices = [25.50, 40.00, 18.00, 22.50];

$subtotal = 0;
for ($i = 0; $i < count($prices); $i++) { 
    $subtotal += $prices[$i];
}

echo "Subtotal : " . $subtotal; 
echo "<br />";

if ($subtotal > 100) {
    $discount = $subtotal * .15;
    echo "Discount : " . $discount;
    echo "<br />";
}
$after_discount = $subtotal - $discount;
echo "After Discount : " . $after_discount;
echo "<br />";

if ($after_discount >= 75) {
    $shipping_cost = 0;
    echo "Shipping : " . $shipping_cost ;
    echo "<br />";

}

$final_total = $after_discount + $shipping_cost;
echo "Final Total : " . $final_total;





