<?php
function findMax($numArray){
    $max = $numArray[0];
    foreach ($numArray as $number){
        if($max < $number){
            $max = $number;
        }
    }
    return $max;
}

echo findMax([1, 2, 3, 2, 49, 21]);
echo findMax([-1, -100, -12, -11, -2, -1, -1200]);

?>