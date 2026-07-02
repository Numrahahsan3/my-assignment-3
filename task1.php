<?php
function add($a, $b){
    return $a + $b;
}

function subtract($a, $b){
    return $a - $b;
}

function multiply($a, $b){
    return $a * $b;
}

function divide($a, $b){
    return $a / $b;
}

$num1 = readline("Enter first number: ");
$num2 = readline("Enter second number: ");

echo "Addition: " . add($num1, $num2) . "\n";
echo "Subtraction: " . subtract($num1, $num2) . "\n";
echo "Multiplication: " . multiply($num1, $num2) . "\n";
echo "Division: " . divide($num1, $num2);
?>