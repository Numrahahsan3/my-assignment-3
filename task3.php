<?php
function rectangleArea($length, $width){
    return $length * $width;
}

function triangleArea($base, $height){
    return 0.5 * $base * $height;
}

function circleArea($radius){
    return 3.14 * $radius * $radius;
}

echo "1. Rectangle\n";
echo "2. Triangle\n";
echo "3. Circle\n";

$choice = readline("Enter your choice: ");

if($choice == 1){
    $l = readline("Length: ");
    $w = readline("Width: ");
    echo "Area = " . rectangleArea($l, $w);
}
elseif($choice == 2){
    $b = readline("Base: ");
    $h = readline("Height: ");
    echo "Area = " . triangleArea($b, $h);
}
elseif($choice == 3){
    $r = readline("Radius: ");
    echo "Area = " . circleArea($r);
}
?>