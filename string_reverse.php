<?php
function stringReverse($string) : string{
    $length = strlen($string);
    $stringR = "";
    for($i = $length-1; $i >= 0; $i--){
        $stringR = $stringR . $string[$i];
    }
    return $stringR;
}

function isPalindrome($string): bool{
    $string = strtolower($string);
    $stringR = stringReverse($string);
    return ($stringR === $string);
}

echo stringReverse("Hello");
echo "\n";
echo isPalindrome("racecar") ? "true" : "false";
echo "\n";
echo isPalindrome("trying") ? "true" : "false";
echo "\n";
echo isPalindrome("MaltatlaM") ? "true" : "false";


?>
