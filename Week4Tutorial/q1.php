<?php
// Question 1
// Basic Output & Conditional Logic

echo "<h3>Question 1</h3>";

echo "Name: Swastika Karki <br>";
echo "Today's Date: " . date("Y-m-d") . "<br>";

$hour = date("H");

if ($hour < 12) {
    echo "It is Morning";
} elseif ($hour < 18) {
    echo "It is Afternoon";
} else {
    echo "It is Evening";
}
?>
