<?php 

$prices = [8000 , 5000, 15000, 3000, 12000];
$result = 0;
$count = 0;
foreach ($prices as $price) {
    $result += $price;
    if($price > 7000){
        $count++;
    };
    };
    echo $result . '<br>' . $count . '<br>';