<?php include 'header.php'; ?>

<h3>Exercise 4: Control Flow and Loops</h3>

<!-- Task 1: If-Else Voting Eligibility -->
<h4>Task 1: Voting Eligibility</h4>
<form method="POST" class="mb-3">
    <input type="hidden" name="form" value="voting">
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" class="form-control" required>
    <label for="age">Age:</label>
    <input type="number" name="age" id="age" class="form-control" required>
    <button type="submit" class="btn btn-primary mt-2">Check</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form']) && $_POST['form'] == "voting") {
    $name = $_POST['name'];
    $age = (int)$_POST['age'];
    if ($age >= 18) {
        echo "<p>$name, you are eligible to vote.</p>";
    } else {
        echo "<p>$name, you are not eligible to vote.</p>";
    }
}
?>

<!-- Task 2: Switch Case Month Check -->
<h4>Task 2: Month Check</h4>
<?php
$month = date("F");
switch ($month) {
    case "August":
        echo "It's August, so it's still holiday.";
        break;
    default:
        echo "Not August, this is $month so I don't have any holidays.";
}
?>

<!-- Task 3: For Loop Multiplication Table -->
<h4>Task 3: Multiplication Table</h4>
<form method="POST" class="mb-3">
    <input type="hidden" name="form" value="multiplication">
    <label for="number">Enter a number:</label>
    <input type="number" name="number" id="number" class="form-control" required>
    <button type="submit" class="btn btn-primary mt-2">Show Table</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form']) && $_POST['form'] == "multiplication") {
    $n = (int)$_POST['number'];
    echo "<p>Multiplication table of $n:</p><ul>";
    for ($i = 1; $i <= 10; $i++) {
        echo "<li>$n x $i = " . ($n * $i) . "</li>";
    }
    echo "</ul>";
}
?>

<!-- Task 4: While Loop from 1 to n -->
<h4>Task 4: While Loop 1 to n</h4>
<form method="POST" class="mb-3">
    <input type="hidden" name="form" value="while_loop">
    <label for="num">Enter a number:</label>
    <input type="number" name="num" id="num" class="form-control" required>
    <button type="submit" class="btn btn-primary mt-2">Print Numbers</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form']) && $_POST['form'] == "while_loop") {
    $num = (int)$_POST['num'];
    echo "<p>Numbers from 1 to $num:</p>";
    $i = 1;
    while ($i <= $num) {
        echo $i . " ";
        $i++;
    }
}
?>

<!-- Task 5: Foreach Loop -->
<h4>Task 5: Foreach Loop Array</h4>
<?php
$myarray = ["HTML", "CSS", "PHP", "JavaScript"];
echo "<ul>";
foreach ($myarray as $item) {
    echo "<li>$item</li>";
}
echo "</ul>";
?>

<?php include 'footer.php'; ?>
