<?php include 'header.php'; ?>

<h3>Exercise 3: Variable, Strings & Operators</h3>

<!-- Form to collect Firstname and Lastname -->
<h4>Task 1: Greeting Form</h4>
<form method="POST" class="form-inline">
    <div class="mb-3">
        <label for="firstname" class="form-label">Firstname:</label>
        <input type="text" name="firstname" id="firstname" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="lastname" class="form-label">Lastname:</label>
        <input type="text" name="lastname" id="lastname" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    echo "<h3>Hello $firstname $lastname, You are welcome to my site.</h3>";
}
?>

<!-- Task 2: Table -->
<h4>Task 2: Bootstrap Table</h4>
<table class="table table-striped table-bordered">
    <tr><th>S.n.</th><th>Name</th><th>Grade</th></tr>
    <tr><td>1</td><td>John</td><td>5</td></tr>
    <tr><td>2</td><td>Alice</td><td>4</td></tr>
    <tr><td>3</td><td>Bob</td><td>5</td></tr>
</table>

<!-- Task 3: String Variables -->
<h4>Task 3: String Variables</h4>
<?php
$str1 = "Hello";
$str2 = "World";
$combined = $str1 . " " . $str2;
$length = strlen($combined);
echo "Combined String: $combined<br>";
echo "Length of String: $length";
?>

<!-- Task 4: Number Addition -->
<h4>Task 4: Number Addition</h4>
<?php
$num1 = 298;
$num2 = 234;
$num3 = 46;
$sum = $num1 + $num2 + $num3;
echo "Sum of $num1, $num2, $num3 is: $sum";
?>

<!-- Task 5: Browser Detection -->
<h4>Task 5: Browser Detection</h4>
<?php
$browser = $_SERVER['HTTP_USER_AGENT'];
echo "You are viewing this page using: $browser";
?>

<?php include 'footer.php'; ?>
