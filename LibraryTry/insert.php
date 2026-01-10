<?php
// ----------------------
// Database Connection
// ----------------------
// Search hint: php mysqli connect w3schools
include 'db.php'; // connect to LibraryDB

// ----------------------
// Check if form submitted
// ----------------------
// Search hint: php check form submit w3schools
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ----------------------
    // Get form data safely
    // ----------------------
    // Search hint: php get form data w3schools
    $title = htmlspecialchars($_POST['title']);
    $author = htmlspecialchars($_POST['author']);
    $year = htmlspecialchars($_POST['year']);

    // ----------------------
    // Validate required fields
    // ----------------------
    // Search hint: php if empty field w3schools
    if (empty($title) || empty($author)) {
        echo "Title and Author are required!";
    } else {
        // ----------------------
        // Insert data into MySQL safely
        // ----------------------
        // Search hint: php insert into mysql prepared statement w3schools
        $stmt = $conn->prepare("INSERT INTO Books (Title, Author, Year) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $author, $year); // s = string, i = integer

        if ($stmt->execute()) {
            echo "Book added successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// ----------------------
// Close database connection
// ----------------------
// Search hint: php mysqli close connection w3schools
$conn->close();
?>

<!-- ----------------------
HTML Form
---------------------- -->
<!-- Search hint: php html form w3schools -->
<form method="POST" action="">
    <label for="title">Title:</label><br>
    <input type="text" id="title" name="title"><br><br>

    <label for="author">Author:</label><br>
    <input type="text" id="author" name="author"><br><br>

    <label for="year">Year:</label><br>
    <input type="number" id="year" name="year"><br><br>

    <input type="submit" value="Add Book">
</form>
