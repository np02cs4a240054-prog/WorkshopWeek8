<h3>Question 3</h3>
<form method="post">
Number: <input type="number" name="num" required>
<button>Generate</button>
</form>

<?php
if (isset($_POST['num'])) {
    for ($i = 1; $i <= 10; $i++) {
        echo $_POST['num'] . " x $i = " . ($_POST['num'] * $i) . "<br>";
    }
}
?>
