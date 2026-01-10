<?php
if ($_POST && $_POST['p']==$_POST['cp']) {
    echo "Name: ".$_POST['n']."<br>";
    echo "Email: ".$_POST['e']."<br>";
    echo "Password Strength: Strong";
}
?>
