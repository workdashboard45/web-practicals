<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") //how page is accessed this condition checks: “Has the user submitted the form?”

 {
   // Collect form data
   $name = $_POST['name']; // array used to collect data sent via POST.
   $email = $_POST['email'];
   $age = $_POST['age'];

   // Display the data
   echo "<h2>Form Data Received:</h2>";
   echo "Name: " . htmlspecialchars($name) . "<br>"; //It converts special characters (like <, >) into safe HTML.

   echo "Email: " . htmlspecialchars($email) . "<br>";
   echo "Age: " . htmlspecialchars($age) . "<br>";
} else {
   echo "No data submitted.";
}
?>
