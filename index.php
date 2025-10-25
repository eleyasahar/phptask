<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h1>Welcome to My Website</h1>
  <p>This is a sample PHP page.</p>

 <?php
$fruits = array("Apple", "Banana", "Mango", "Orange", "Grapes");

foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}
?>
  <hr>
<?php
$colors = array("red", "green", "blue", "yellow", "purple");

// Change 3rd color (index 2) to black
$colors[2] = "black";

print_r($colors);
?>

<?php
$numbers = array(10, 20, 30, 40, 50, 60, 70, 80, 90, 100);

echo "Total elements in array: " . count($numbers);
?>
<?php
$countries = array("India", "Brazil", "Canada", "Australia", "Denmark");

sort($countries);

echo "Sorted Country List:<br>";
foreach ($countries as $country) {
    echo $country . "<br>";
}
?>

<?php
$languages = array("C", "C++", "Java", "Python", "JavaScript");

if (in_array("Python", $languages)) {
    echo "Yes, Python exists in the array.";
} else {
    echo "No, Python does not exist in the array.";
}
?>

<?php
$students = array(
    "Amit" => 85,
    "Riya" => 90,
    "Raj" => 78
);

// Add new student
$students["Neha"] = 88;

// Update existing student's marks
$students["Riya"] = 95;

echo "<pre>";
print_r($students);
echo "</pre>";
?>
 
 <?php
$employees = array(
    array("name" => "John", "age" => 28, "department" => "Sales"),
    array("name" => "Sara", "age" => 25, "department" => "HR"),
    array("name" => "Mike", "age" => 30, "department" => "IT")
);

echo "Department of second employee: " . $employees[1]["department"];
?>

<?php
$numbers = range(1, 20);

$evenNumbers = array_filter($numbers, function($num) {
    return $num % 2 == 0;
});

echo "Even Numbers: <br>";
print_r($evenNumbers);
?>

<?php
$prices = array(100, 200, 300, 400, 500);

$discountedPrices = array_map(function($price) {
    return $price * 0.9; // Apply 10% discount
}, $prices);

echo "Discounted Prices: <br>";
print_r($discountedPrices);
?>

<?php
function sumGreaterThan50($numbers) {
    $sum = 0;
    foreach ($numbers as $num) {
        if ($num > 50) {
            $sum += $num;
        }
    }
    return $sum;
}

$nums = array(10, 55, 70, 40, 95, 30);
echo "Sum of numbers greater than 50: " . sumGreaterThan50($nums);
?>


</body>
</html>