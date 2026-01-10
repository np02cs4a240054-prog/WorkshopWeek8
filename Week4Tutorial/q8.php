<h3>Question 8</h3>
<form method="post">
Email: <input name="email">
<button>Check</button>
</form>

<?php
if ($_POST) {
    echo (strpos($_POST['email'], "@") > 0 && strpos($_POST['email'], "."))
    ? "Valid"
    : "Invalid email";
}
?>
