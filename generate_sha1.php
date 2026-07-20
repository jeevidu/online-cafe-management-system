<?php
// New password to hash
$password = "eyolpme";
// Generate SHA-1 hash
$hashed_password = sha1($password);
echo $hashed_password;
?>
