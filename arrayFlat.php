<?php
function arrayFlatten($array): array{
    $result = [];
    foreach ($array as $item){
        if (is_array($item)){
            $result = array_merge($result, arrayFlatten($item));
        }
        else{
            $result[] = $item;
        }
    }
    return $result;
}

print_r(arrayFlatten([1, 2, [3, 4, [5,6]], [7, 8]]));

?>