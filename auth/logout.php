<?php
session_start();
session_unset();
session_destroy();
header("Location: /malwer/html/index.php");
exit;
?>