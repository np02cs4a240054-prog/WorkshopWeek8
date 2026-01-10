<form method="post">
User: <input name="u">
Pass: <input type="password" name="p">
<button>Login</button>
</form>

<?php
if ($_POST)
echo ($_POST['u']=="admin" && $_POST['p']=="1234@admin")
? "Welcome Admin" : "Invalid credentials";
?>
