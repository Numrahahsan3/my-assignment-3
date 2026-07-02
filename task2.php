<?php
function checkPrime($num){

    if($num < 2){
        return "Not a Prime Number";
    }

    for($i = 2; $i < $num; $i++){
        if($num % $i == 0){
            return "Not a Prime Number";
        }
    }

    return "Prime Number";
}

$number = readline("Enter a number: ");

echo checkPrime($number);
?>