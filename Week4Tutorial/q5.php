<h3>Question 5</h3>
<form method="post">
Sentence: <input name="text">
<button>Count</button>
</form>

<?php
if (isset($_POST['text'])) {
    $c = 0;
    $t = strtolower($_POST['text']);
    for ($i=0;$i<strlen($t);$i++)
        if (in_array($t[$i], ['a','e','i','o','u'])) $c++;
    echo "Vowels: $c";
}
?>

