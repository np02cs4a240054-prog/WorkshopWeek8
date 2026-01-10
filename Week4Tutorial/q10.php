<h3>Question 10</h3>
<form method="post">
<input name="a">
<select name="op">
<option>add</option><option>subtract</option>
<option>multiply</option><option>divide</option>
</select>
<input name="b">
<button>=</button>
</form>

<?php
if ($_POST) {
    switch($_POST['op']) {
        case 'add': echo $_POST['a']+$_POST['b']; break;
        case 'subtract': echo $_POST['a']-$_POST['b']; break;
        case 'multiply': echo $_POST['a']*$_POST['b']; break;
        case 'divide': echo $_POST['a']/$_POST['b']; break;
    }
}
?>
