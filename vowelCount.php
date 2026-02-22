<?php

function vowelCount($str): int{
    $total =0;

    preg_match_all('/[aeiou]/i', $str, $matches);

    $total = count($matches[0]);
    return $total;

}

echo vowelCount("Hello My Name Is");

?>