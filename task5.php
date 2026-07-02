<?php
function celsiusToFahrenheit($c){
    return ($c * 9/5) + 32;
}

function fahrenheitToCelsius($f){
    return ($f - 32) * 5/9;
}

echo "1. Celsius to Fahrenheit\n";
echo "2. Fahrenheit to Celsius\n";

$choice = readline("Enter your choice: ");

if($choice == 1){
    $c = readline("Enter Celsius: ");
    echo "Answer = " . celsiusToFahrenheit($c);
}
else{
    $f = readline("Enter Fahrenheit: ");
    echo "Answer = " . fahrenheitToCelsius($f);
}
?>