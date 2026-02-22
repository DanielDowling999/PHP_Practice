<?php

function wordFrequency($string) : array{
    $freq = [];
    $wordArray = preg_split("/[^a-zA-Z0-9']+/", strtolower($string),-1, PREG_SPLIT_NO_EMPTY);

    foreach ($wordArray as $word){
        if(!isset($freq[$word])){
            $freq[$word] = 1;
        }
        else{
            $freq[$word] +=1;
        }
    }
    return $freq;
}

print_r(wordFrequency("The number of words in this sentence is uncountable. But, each word is used at least once. Some are used a number of times. Maybe 2. But."));
print_r(wordFrequency("Hello hello hello, hello , hello, hi? hello. Yes hi hello how are you.  Hi you hello."));


?>
