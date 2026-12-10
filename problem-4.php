<?php

$budgetLimit = 120;
$dailyExpenses = [30, 45, 35, 50, 20];

$spent = 0;
$day = 0;

while ($day < count($dailyExpenses)) {

if ($spent + $dailyExpenses[$day] > $budgetLimit) {
        break;
    }

    $spent += $dailyExpenses[$day];
    $day++;
}

echo $spent . "<br />";
echo $day;