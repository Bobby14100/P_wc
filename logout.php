<?php
session_start();
// Saare session variables ko clear karna
session_unset();
// Session ko destroy karna
session_destroy();
// Wapas login page par bhej dena
header("Location: login.php");
exit();
?>