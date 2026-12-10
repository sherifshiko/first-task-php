<?php

$scores = [
    "Ali" => 92,
    "Mona" => 58,
    "Omar" => 74,
    "Sara" => 85,
    "Youssef" => 60,
];

$pass_students = [];
foreach ($scores as $key => $value) {

    if ($value >= 90) {

      echo "$key : $value | Grade : A | Status : pass <br />";

    }elseif ($value >= 80) {

        echo "$key : $value | Grade : B | Status : pass <br />";

    }elseif ($value >= 70) {
        echo "$key : $value | Grade : C | Status : pass <br />";

    }elseif ($value >= 60) {
         echo "$key : $value | Grade : D | Status : pass <br />";

    }elseif ($value < 60) {
                 echo "$key : $value | Grade : F | Status : Fail <br />";

    }

    if ($value >= 60) {
         array_push($pass_students,$key);

    }
}
    $totla = count($pass_students);
    echo "Total Passed : $totla";
