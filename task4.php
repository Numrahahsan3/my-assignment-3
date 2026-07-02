<?php
function reverseString($text){
    return strrev($text);
}

$string = readline("Enter a string: ");

echo "Original String: " . $string . "\n";
echo "Reversed String: " . reverseString($string);
?>