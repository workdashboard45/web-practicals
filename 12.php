<?php
// Creating an array
$fruits = array("Apple", "Banana", "Mango", "Orange");

// Display entire array using print_r
echo "<h3>All Fruits:</h3>";
print_r($fruits);

echo "<br><br>";

// Display array elements using loop
echo "<h3>Fruits List:</h3>";
foreach($fruits as $fruit) {
    echo $fruit . "<br>";
}

// Adding a new element
$fruits[] = "Grapes";

echo "<br><h3>After Adding Grapes:</h3>";
foreach($fruits as $fruit) {
    echo $fruit . "<br>";
}
?>