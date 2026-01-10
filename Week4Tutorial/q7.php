<h3>Question 7</h3>
<form method="post">
Name: <input name="name"><br>
Email: <input name="email"><br>
<button>Check</button>
</form>

<?php
if ($_POST) {
    echo (empty($_POST['name'])||empty($_POST['email']))
    ? "<p style='color:red'>Error</p>"
    : "<p style='color:green'>All good!</p>";
}
?>
