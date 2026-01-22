<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Password Checker</title>
</head>
<body>
<?php

// A simple PHP password checker that uses PHP functions to manipulate the values of the password and output the results.

/*
  This script demonstrates basic PHP syntax, including variable declarations,
  outputting data using echo, and manipulating strings with built-in PHP functions.
*/


$password =  "Str0ngP@ssw0rd";
$passwordLength = strlen($password);
$wordCount = str_word_count($password);
$reversedPassword = strrev($password);
$charPosition = strpos($password, "0");
$replacedPassword = str_replace("0", "*", $password);
echo "The length of the password is: $passwordLength <br>";
echo "The word count of the password is: $wordCount <br>";
echo "The reversed password is: $reversedPassword <br>";
echo "The position of '0' in the password is: $charPosition <br>";
echo "The password with '0' replaced by '*' is: $replacedPassword <br>";

/*
// Commenting out the following line to explain the behavior when code is not executed
echo "This line will not be displayed in the browser.";
*/




?>




</body>
</html>