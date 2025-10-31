<?php
session_start();
require_once 'conniction.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve personal information
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    
    // Handle city selection (dropdown or other input)
    $city = $_POST['city'] ?? '';
    if ($city === 'Other' && isset($_POST['other_city'])) {
        $city = $_POST['other_city'];
    }

    // Retrieve product ID from GET parameter (passed from 'Buy Now' link)
    $product_id = $_GET['product_id'] ?? null;

    if (!$product_id || empty($first_name) || empty($last_name) || empty($phone_number) || empty($city)) {
        // Handle missing data - redirect back to checkout_info with an error
        header("Location: ../html/checkout_info.php?error=missing_data");
        exit();
    }

    // Fetch product details (name and price) for the payment page
    $product_name = '';
    $product_price = 0;
    $stmt_product = $coon->prepare("SELECT name, price FROM products WHERE id = ?");
    $stmt_product->bind_param("s", $product_id);
    $stmt_product->execute();
    $result_product = $stmt_product->get_result();
    if ($result_product->num_rows > 0) {
        $product_data = $result_product->fetch_assoc();
        $product_name = $product_data['name'];
        $product_price = $product_data['price'];
    } else {
        // Product not found, handle error
        header("Location: ../html/checkout_info.php?error=product_not_found");
        exit();
    }
    $stmt_product->close();

    // Insert order details into the 'orders' table
    $sql = "INSERT INTO orders (product_id, first_name, last_name, phone_number, city) VALUES (?, ?, ?, ?, ?)";
    if ($stmt = $coon->prepare($sql)) {
        $stmt->bind_param("sssss", $product_id, $first_name, $last_name, $phone_number, $city);
        if ($stmt->execute()) {
            $order_id = $coon->insert_id; // Get the ID of the newly inserted order
            $stmt->close();
            $coon->close();

            // Redirect to payment page with product info and order ID
            header("Location: ../html/payment.php?product_name=" . urlencode($product_name) . "&product_price=" . urlencode($product_price) . "&order_id=" . $order_id);
            exit();
        } else {
            error_log("Order insertion failed: " . $stmt->error);
            $stmt->close();
            $coon->close();
            header("Location: ../html/checkout_info.php?error=db_insert_failed");
            exit();
        }
    } else {
        error_log("SQL prepare failed for order insertion: " . $coon->error);
        $coon->close();
        header("Location: ../html/checkout_info.php?error=sql_prepare_failed");
        exit();
    }
} else {
    // Not a POST request, redirect to checkout info page
    header("Location: ../html/checkout_info.php");
    exit();
}
?>