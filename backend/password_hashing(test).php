<?php
$hashedPassword = password_hash("hashedpassword123", PASSWORD_BCRYPT);
echo $hashedPassword;
?>
