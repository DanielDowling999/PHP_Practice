<?php

for($i = 1; $i < 31; $i++){
    $msg = "";
    if($i%3 === 0){
        $msg = $msg . "Fizz";
    }
    if($i%5 === 0 ){
        $msg = $msg ."Buzz";
    }
    if ($msg === ""){
        $msg = $i;
    }
    $msg = $msg . "\n";
    echo $msg;
}


?>