<?php
/*
Simple Pay Calculator

This file makes the form for the user to input the following data
- Name: The user will input their name
- Hourly Pay: the user's hourly pay rate
- Hours Worked: the number of hours the user worked

After the user selects calculate the data is sent to 
results.php to display and process the calculator

Author: Tim Truong
Course: CSCI 3910
Date 2/10/2026
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pay Calculator</title>
</head>
<body>
    <h2>Pay Calculator</h2>
    <form action="results.php" method="post">

        <label for="name">Name:</label>
        <input type="text" id="name" name="name"><br><br>

        <label for="hourly_pay">Hourly Pay ($):</label>
        <input type="text" id="hourly_pay" name="hourly_pay"><br><br>

        <label for="hours_worked">Hours Worked:</label>
        <input type ="text" id="hours_worked" name="hours_worked"><br><br>

        <input type="submit" value="Calculate">
    </form>
</body>
</html>