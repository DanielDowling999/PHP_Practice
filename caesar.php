<?php
function caesar(string $string, int $num): string{
    $result = "";
    for($i = 0; $i < strlen($string); $i++){
        $char = $string[$i];
        if(ctype_upper($char)){
            $char = chr(65+(ord($char)-65 + $num) %26);
        }
        elseif(ctype_lower($char)){
            $char = chr(97 +(ord($char) - 97 + $num) % 26);
        }
        $result .= $char;
    }
    return $result;
}

echo caesar("If he had anything confidential to say, he wrote it in cipher, that is, by so changing the order of the letters of the alphabet, that not a word could be made out.", 200);

?>