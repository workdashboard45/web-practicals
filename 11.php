<?php
// Original string
$str = "Hello, World!";

// 1. Find length of the string
$length = strlen($str);

// 2. Reverse the string
$reversed = strrev($str);

// 3. Extract substring (start index 7, length 5)
$substring = substr($str, 7, 5);

// Display results
echo "Original String: " . $str . "<br>";
echo "Length of String: " . $length . "<br>";
echo "Reversed String: " . $reversed . "<br>";
echo "Substring (from index 7, length 5): " . $substring . "<br>";
?>