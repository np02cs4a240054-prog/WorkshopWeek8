<?php
// Database connection - searched: "php mysqli connect w3schools"
include 'db.php';

// Select all rows from Persons - searched: "php select all rows mysqli w3schools"
$sql = "SELECT * FROM Persons";
$result = $conn->query($sql);

// Check if rows exist and loop - searched: "php mysqli query() Function"
if ($result->num_rows > 0) {
    // Loop through each row - searched: "php mysqli fetch_assoc w3schools"
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["Personid"]. " - Name: " . $row["FirstName"]. " " . $row["LastName"]. " - Age: " . $row["Age"] . "<br>";
    }
} else {
    echo "No records found!";
}

// Close database connection - searched: "php mysqli close connection w3schools"
$conn->close();
?>
