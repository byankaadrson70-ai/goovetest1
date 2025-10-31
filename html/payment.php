<?php
    $product_name = $_GET['product_name'] ?? 'Unknown Product';
    $product_price = $_GET['product_price'] ?? '0.00';
    $order_id = $_GET['order_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment Gateway (Simulated)</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef2f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #333;
        }
        .payment-container {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            box-sizing: border-box;
        }
        .payment-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
            font-size: 1.8em;
            font-weight: 600;
        }
        .product-summary {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .product-summary h4 {
            margin-bottom: 5px;
            color: #343a40;
        }
        .product-summary p {
            font-size: 1.2em;
            font-weight: bold;
            color: #007bff;
        }
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 0.95em;
        }
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group select {
            width: calc(100% - 24px);
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 1em;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        .form-group input[type="text"]:focus,
        .form-group input[type="number"]:focus,
        .form-group select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .card-input-group {
            display: flex;
            align-items: center;
            position: relative;
        }
        .card-input-group input {
            flex-grow: 1;
            padding-right: 50px; /* Space for card logo */
        }
        .card-logo-display {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.8em;
            color: #a0a0a0;
            transition: color 0.3s ease;
        }
        .card-logo-display img {
            max-height: 28px;
            width: auto;
        }
        .expiry-cvv-group {
            display: flex;
            gap: 15px;
        }
        .expiry-cvv-group > div {
            flex: 1;
        }
        .btn-pay {
            width: 100%;
            padding: 14px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            margin-top: 25px;
            font-weight: 600;
        }
        .btn-pay:hover {
            background-color: #218838;
            transform: translateY(-1px);
        }
        .message {
            text-align: center;
            margin-top: 20px;
            font-weight: 600;
            padding: 10px;
            border-radius: 5px;
        }
        .message.success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .message.error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        .security-section {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #777;
            font-size: 0.85em;
        }
        .security-section i {
            color: #28a745;
            margin-right: 5px;
        }
        .security-badges {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .security-badge {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8em;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <h2><i class="fas fa-lock"></i> Secure Payment</h2>
        <div class="product-summary">
            <h4>Paying for: <?php echo htmlspecialchars($product_name); ?></h4>
            <p>Total: <?php echo htmlspecialchars($product_price); ?> درهم</p>
        </div>
        <form action="../auth/process_payment.php" method="POST">
            <?php if ($order_id): ?>
                <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="card_number">Card Number</label>
                <div class="card-input-group">
                    <input type="text" id="card_number" name="card_number" placeholder="XXXX XXXX XXXX XXXX" required pattern="[0-9]{13,19}" title="Credit card numbers are 13-19 digits long" maxlength="19">
                    <div id="card-logo-display" class="card-logo-display"></div>
                </div>
            </div>
            <div class="form-group">
                <label for="card_holder_name">Card Holder Name</label>
                <input type="text" id="card_holder_name" name="card_holder_name" placeholder="Full Name" required>
            </div>
            <div class="expiry-cvv-group">
                <div class="form-group">
                    <label for="expiry_month">Expiry Month</label>
                    <select id="expiry_month" name="expiry_month" required>
                        <option value="">Month</option>
                        <?php for ($i = 1; $i <= 12; $i++) echo '<option value="'.sprintf("%02d", $i).'">'.sprintf("%02d", $i).'</option>'; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="expiry_year">Expiry Year</label>
                    <select id="expiry_year" name="expiry_year" required>
                        <option value="">Year</option>
                        <?php for ($i = date("Y"); $i <= date("Y") + 10; $i++) echo '<option value="'.$i.'">'.$i.'</option>'; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="cvv">CVV</label>
                    <input type="text" id="cvv" name="cvv" placeholder="XXX" required pattern="[0-9]{3,4}" title="CVV is 3 or 4 digits" maxlength="4">
                </div>
            </div>
            <button type="submit" class="btn-pay">Pay Now (Simulated)</button>
        </form>
        <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'success') {
                    echo '<p class="message success"><i class="fas fa-check-circle"></i> تمت عملية تاكيد الطلب بنجاح! شكرا..</p>';
                } else if ($_GET['status'] == 'error') {
                    echo '<p class="message error"><i class="fas fa-times-circle"></i> فشلت عملية الدفع . يُرجى المحاولة مرة أخرى..</p>';
                }
            }
        ?>
        <div class="security-section">
            <p><i class="fas fa-shield-alt"></i> Your information is processed securely (in this simulation).</p>
            <div class="security-badges">
                <span class="security-badge">SSL Secured</span>
                <span class="security-badge">PCI Compliant (Simulated)</span>
                <span class="security-badge">256-bit Encryption (Simulated)</span>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cardNumberInput = document.getElementById('card_number');
            const cardLogoDisplay = document.getElementById('card-logo-display');

            const cardPatterns = {
                visa: /^4/,
                mastercard: /^5[1-5]/,
                amex: /^3[47]/,
                discover: /^6(?:011|5[0-9]{2})/,
                dinersclub: /^3(?:0[0-5]|[68][0-9])/,
                jcb: /^(?:2131|1800|35\d{3})/,
                // For PayPal, it's typically a payment method, not a card type.
                // If a user enters a card number that might be associated with PayPal,
                // we can't directly detect 'PayPal' as a card type from the number itself.
                // This would usually be a separate payment option.
                // For demonstration, we'll stick to standard card types.
            };

            const cardLogos = {
                visa: '<i class="fab fa-cc-visa" style="color:#1a1f71;"></i>',
                mastercard: '<i class="fab fa-cc-mastercard" style="color:#eb001b;"></i>',
                amex: '<i class="fab fa-cc-amex" style="color:#007bc1;"></i>',
                discover: '<i class="fab fa-cc-discover" style="color:#e65200;"></i>',
                dinersclub: '<i class="fab fa-cc-diners-club" style="color:#86888a;"></i>',
                jcb: '<i class="fab fa-cc-jcb" style="color:#003399;"></i>',
                unknown: '<i class="fas fa-credit-card"></i>'
            };

            function detectCardType(cardNumber) {
                cardNumber = cardNumber.replace(/\s/g, ''); // Remove spaces
                if (!cardNumber) {
                    return 'unknown';
                }

                for (const type in cardPatterns) {
                    if (cardPatterns[type].test(cardNumber)) {
                        return type;
                    }
                }
                return 'unknown';
            }

            cardNumberInput.addEventListener('input', function() {
                const cardNumber = this.value;
                const detectedType = detectCardType(cardNumber);
                cardLogoDisplay.innerHTML = cardLogos[detectedType];
            });

            // Initial check in case the field is pre-filled
            if (cardNumberInput.value) {
                const detectedType = detectCardType(cardNumberInput.value);
                cardLogoDisplay.innerHTML = cardLogos[detectedType];
            }

            // Clear URL parameters after displaying message to prevent persistence on refresh
            if (window.location.search.includes('status=')) {
                const url = new URL(window.location);
                url.searchParams.delete('status');
                history.replaceState({}, document.title, url.toString());
            }
            // Clear URL parameters after displaying message to prevent persistence on refresh
            if (window.location.search.includes('status=')) {
                const url = new URL(window.location);
                url.searchParams.delete('status');
                history.replaceState({}, document.title, url.toString());
            }
        });
    </script>
</body>
</html>