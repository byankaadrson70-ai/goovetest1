<?php
// In a real-world scenario, this file would handle secure payment processing,
// including encryption, tokenization, and communication with a payment gateway.
// This is a SIMULATED script for demonstration purposes ONLY.

include 'conniction.php'; // Assuming this file establishes $conn for database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve simulated card information
    $card_number = $_POST['card_number'];
    $card_holder_name = $_POST['card_holder_name'];
    $expiry_month = $_POST['expiry_month'];
    $expiry_year = $_POST['expiry_year'];
    $cvv = $_POST['cvv'];
    $order_id = $_POST['order_id'] ?? null; // Retrieve order_id

    // --- CRITICAL NOTE FOR REAL-WORLD APPLICATIONS ---
    // In a real system, NEVER store raw card details directly in your database.
    // Use a PCI-compliant payment gateway that handles tokenization and secure storage.
    // This direct storage is for SIMULATION ONLY and is highly insecure in production.
    // ---------------------------------------------------

    // Prepare and execute SQL INSERT statement for simulated data
    $sql = "INSERT INTO simulated_payments (card_number, card_holder_name, expiry_month, expiry_year, cvv, order_id, transaction_date) VALUES (?, ?, ?, ?, ?, ?, NOW())";

    if ($stmt = $coon->prepare($sql)) {
        $stmt->bind_param("ssiisi", $card_number, $card_holder_name, $expiry_month, $expiry_year, $cvv, $order_id);

        if ($stmt->execute()) {
            // Simulated payment successful - Redirect to homepage
            header("Location: ../html/index.php?payment_status=success");
            exit();
        } else {
            // Simulated payment failed
            error_log("Simulated payment database error: " . $stmt->error . " | SQL: " . $sql . " | Params: " . implode(", ", [$card_number, $card_holder_name, $expiry_month, $expiry_year, $cvv, $order_id]));
            header("Location: ../html/payment.php?status=error");
            exit();
        }
        $stmt->close();
    } else {
        error_log("Simulated payment SQL prepare error: " . $coon->error . " | SQL: " . $sql);
        header("Location: ../html/payment.php?status=error");
        exit();
    }

    $coon->close();
} else {
    // Redirect if accessed directly without POST request
    header("Location: ../html/payment.php");
    exit();
}
?>