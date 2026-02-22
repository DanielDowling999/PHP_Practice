<?php
function remove_duplicates($array): array{
/*   $rmArray = [];
    for($i = count($array)-1; $i >=0; $i--){
        if(in_array($array[$i], array_slice($array, 0, $i))){
            $rmArray[] = $i;
        }
    }

    foreach ($rmArray as $toRm){
        unset($array[$toRm]);
    }

    $array = array_values($array);
    return $array;*/


    $seen = [];
    $result = [];

    foreach($array as $value){
        if(!in_array($value, $seen, true)){
            $result[] = $value;
            $seen[] = $value;
        }
    }
    return $result;
}

print_r(remove_duplicates([1, 1, 1, 2, 1, 3, 1, 2, 4]));
?>