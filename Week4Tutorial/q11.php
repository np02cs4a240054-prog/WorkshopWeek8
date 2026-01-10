<?php
$users=[
["email"=>"ram@gmail.com"],
["email"=>"sita@gmail.com"],
["email"=>"hari@gmail.com"]
];
$new="ram@gmail.com"; $found=false;
foreach($users as $u) if($u['email']==$new) $found=true;
echo $found?"Email exists":"Email available";
?>
