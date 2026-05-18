<!DOCTYPE html>
<html>
<head>
    <title>PHP Form POST Example</title>
</head>
<style>
    body{
        background-color:lightgrey;
        font-family:arial;
        font-weight:bold;
        text-align:center;
    }

.container{

    width:300px;
    height:400px;
    margin:auto;
    border:2px solid black;
    padding:20px;
    background-color:white;
    font-family:"Times New Roman";

}

input[type="submit"]{

    padding:10px;
    font-size:16px;
    color:green;

}

</style>
    </style>
<body>
    <div class = "container">

<h2>Registration Form</h2>

<!-- Form -->
<form method="post" action="">

    Name: <input type="text" name="name">
    <br><br>

    Email: <input type="email" name="email">
    <br><br>

    <input type="submit" name="submit" id="button" value="Submit">

</form>


<?php

// check if form is submitted
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    echo "<h3>Submitted Data:</h3>";
    echo "Name: " . $name . "<br>";
    echo "Email: " . $email;

}

?>
</div>
</body>
</html>