<?php 
function arraySum($numArray): int|float{
    $sum = 0;
    foreach($numArray as $num){
        $sum += $num;
    }
    return $sum;
}

echo(arraySum([1, 2, 3, 4, 5]));
echo(arraySum([100, 1000, 10000, 100000, 1, 10, 1000000]));
?>

