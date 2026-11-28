<?php 
$price =99.50;
$active  = true;
$name = "Alamin";

var_dump($price);
echo "<br>";
var_dump($active);
echo "<br>";
$fruits = array("apple" ,  "banana" ,  "stawberry");

print_r($fruits);
echo "<br>";

if(print "price : $price" )echo "Yes It is price";
echo "<br>";

var_export($name);
echo "<br>";
var_export($active);
echo "<br>";


$num1 = "30";
$num2 ="20alamin";
echo $num1 / $num2;

$person =["name"=> "Alamin" , "age"=>25];
foreach($person as $key => $value){
    echo "$key : $value <br>";
}


function add($a , $b){
    return $a+$b;
};

echo add(10 , 20);






?>