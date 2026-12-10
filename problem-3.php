<?php

$inventory = [
    "USB Cable" => 24,
    "Wireless Mouse" => 6,
    "Mechanical Keyboard" => 0,
    "HDMI Adapter" => 15,
    "Webcam" => 3,
];

$restockList = [];

foreach ($inventory as $key => $value) {
    if ($value === 0) {
        echo "$key : $value (Out of Stock) <br />";
        array_push($restockList, $key);
    } elseif ($value < 10) {
        echo "$key : $value (Low Stock) <br />";
        array_push($restockList, $key);
    } else {
        echo "$key : $value (In Stock) <br />";
    }
}

if (count($restockList) == 0) {
    echo "None";
} else {
    for ($i = 0; $i < count($restockList); $i++) { 
        echo "Restock List: $restockList[$i] , ";
    }
}