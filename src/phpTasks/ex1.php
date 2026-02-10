<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercise 1: Getting Started with PHP - David</title>
</head>
<body>

<h3>Task 1: Hello World Message</h3>

<?php

echo 'Hello world! My name is "Tian Zheng"';
?>

<h3>Task 2: PHP Variable in Heading</h3>

<?php

$title = "PHP is interesting.";
echo "<h4>$title</h4>";
?>

<h3>Task 3: Student Grades Table</h3>

<?php

$g1 = 5;
$g2 = 4;
$g3 = 5;
?>

<table border="1" cellpadding="5">
    <tr>
        <th>S.n.</th>
        <th>Name</th>
        <th>Grade</th>
    </tr>
    <tr>
        <td>1</td>
        <td>John</td>
        <td><?php echo $g1; ?></td>
    </tr>
    <tr>
        <td>2</td>
        <td>Alice</td>
        <td><?php echo $g2; ?></td>
    </tr>
    <tr>
        <td>3</td>
        <td>Bob</td>
        <td><?php echo $g3; ?></td>
    </tr>
</table>

<h3>Task 4: Screenshot of Development Environment</h3>

<img src="屏幕截图 2026-02-10 130807.png" alt="Environment Screenshot" width="600">

</body>
</html>
