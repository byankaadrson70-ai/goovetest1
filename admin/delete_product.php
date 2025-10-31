<?php
require_once '../auth/conniction.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$stmt = $coon->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("s", $id);

if ($stmt->execute()) {
    header("Location: index.php?status=success");
    exit();
} else {
    die("Error deleting record: " . $coon->error);
}

$stmt->close();
$coon->close();
?>