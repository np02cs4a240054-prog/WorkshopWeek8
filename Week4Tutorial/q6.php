<h3>Question 6</h3>
<form method="post">
Name: <input name="name"><br>
Age: <input name="age"><br>
Language: <input name="lang"><br>
<button>Submit</button>
</form>

<?php
if ($_POST) {
    if (empty($_POST['name'])||empty($_POST['age'])||empty($_POST['lang']))
        echo "All fields required";
    else
        echo "Preview: {$_POST['name']}, {$_POST['age']}, {$_POST['lang']}";
}
?>
