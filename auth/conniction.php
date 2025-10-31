<?php
$coon = mysqli_connect('localhost', 'root', '', 'malwer_db');

if (!$coon) {
    die("Connection failed: " . mysqli_connect_error());
}
?>