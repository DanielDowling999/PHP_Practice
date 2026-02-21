<?php
function stringReverse($string){
    $length = strlen($string);
    $stringR = "";
    for($i = $length-1; $i >= 0; $i--){
        $stringR = $stringR . $string[$i];
    }
    return $stringR;
}

echo stringReverse("Hello");
?>
