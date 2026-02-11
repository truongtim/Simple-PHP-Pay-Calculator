<?php
/*
Simple Pay Calculator 
Results Page

This file reads the data sent from index.php, calculates net pay,
deduction (10%), and gross pay, then displays the results.

Author: Tim Truong
Course: CSCI 3910
Date: 2/10/2026
*/

//form data
$name = $_POST['name'];
$hourly_pay = floatval($_POST['hourly_pay']);
$hours_worked = intval($_POST['hours_worked']);

//Calculate pays
$net_pay= $hourly_pay * $hours_worked; 
$deduction= $net_pay * .10;
$gross_pay= $net_pay - $deduction;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pay Calculator Results</title>
</head>
<body>
    <h2>Pay Calculator Results</h2>

    <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
    <p><strong>Hourly Pay:</strong> $<?php echo number_format($hourly_pay, 2); ?></p>
    <p><strong>Hours Worked:</strong> <?php echo $hours_worked; ?></p>
    <p><strong>Net Pay:</strong> $<?php echo number_format($net_pay, 2); ?></p>
    <p><strong>Deduction (10%):</strong> $<?php echo number_format($deduction, 2); ?></p>
    <p><strong>Gross Pay:</strong> $<?php echo number_format($gross_pay, 2); ?></p>

    <br>
    <a href="index.php">Go Back</a>
</body>
</html>

