<?php
session_start();

header('Content-Type: application/json');

if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    // User is logged in
    // Now, let's get their favorites
    require_once 'conniction.php';
    $user_id = $_SESSION['user_id'];
    $favorites = [];

    $stmt = $coon->prepare("SELECT product_id FROM favorites WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $favorites[] = $row['product_id'];
    }

    echo json_encode([
        'loggedIn' => true,
        'username' => $_SESSION['username'],
        'favorites' => $favorites
    ]);

    $stmt->close();
    $coon->close();
} else {
    // User is not logged in
    echo json_encode(['loggedIn' => false]);
}
?>