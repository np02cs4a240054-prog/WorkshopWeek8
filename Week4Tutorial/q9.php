<h3>Question 9</h3>
<form method="post">
Password: <input type="password" name="p">
<button>Check</button>
</form>

<?php
if ($_POST) {
    $p=$_POST['p'];
    if (strlen($p)<8) echo "Min 8 chars<br>";
    if (!preg_match('/\d/',$p)) echo "Add number<br>";
    if (!preg_match('/\W/',$p)) echo "Add special char<br>";
}
?>
