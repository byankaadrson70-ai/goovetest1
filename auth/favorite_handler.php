<?php
session_start();
require_once 'conniction.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

// Check if product_id is sent
if (!isset($_POST['product_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Product ID not provided']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];

// Check if the favorite already exists
$stmt_check = $coon->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
$stmt_check->bind_param("is", $user_id, $product_id);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    // Favorite exists, so remove it
    $stmt_delete = $coon->prepare("DELETE FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt_delete->bind_param("is", $user_id, $product_id);
    if ($stmt_delete->execute()) {
        echo json_encode(['status' => 'success', 'action' => 'removed']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to remove favorite']);
    }
    $stmt_delete->close();
} else {
    // Favorite does not exist, so add it
    $stmt_insert = $coon->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
    $stmt_insert->bind_param("is", $user_id, $product_id);
    if ($stmt_insert->execute()) {
        echo json_encode(['status' => 'success', 'action' => 'added']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add favorite']);
    }
    $stmt_insert->close();
}

$stmt_check->close();
$coon->close();
?>
