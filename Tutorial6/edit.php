<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM students WHERE id = :id";
    $stmt = $conn->prepare($sql); 
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        echo "Student not found!";
        exit;
    }
}
?>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
    <label for="name">Name:</label>
    <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br><br>

    <label for="email">Email:</label>
    <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br><br>

    <label for="course">Course:</label>
    <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br><br>

    <input type="submit" value="Update Student">
</form>
