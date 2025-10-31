<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: http://localhost/malwer/auth/index.php");
    exit;
}

require_once 'conniction.php';
require_once '../templates/product_card.php';

// Fetch user's favorite products with their main image
$user_id = $_SESSION['user_id'];
$favorite_products = [];

$stmt = $coon->prepare("
    SELECT p.id, p.name, p.description, p.price, pi.image_url
    FROM favorites f
    JOIN products p ON f.product_id = p.id
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1
    WHERE f.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $favorite_products[] = $row;
}
$stmt->close();
$coon->close();

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفضلة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .btn-favorite.favorited .bi-heart-fill {
            display: inline-block;
            color: red;
        }
        .btn-favorite .bi-heart {
            display: inline-block;
        }
        .btn-favorite.favorited .bi-heart {
            display: none;
        }
        .btn-favorite .bi-heart-fill {
            display: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="http://localhost/malwer/html/index.php">QOOVE/ma</a>
            <div class="navbar-nav">
                <a class="nav-link" href="http://localhost/malwer/html/index.php">العودة للرئيسية</a>
                <a class="nav-link" href="logout.php">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="text-center mb-5">المنتجات المفضلة</h1>
        <div class="row">
            <?php if (empty($favorite_products)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center" role="alert">
                        قائمة المفضلة فارغة.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($favorite_products as $product): ?>
                    <?php 
                    // All products on this page are favorited by definition
                    echo render_product_card($product, true);
                    ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // --- Global State (needed for toggleFavorite function) ---
        let userState = {
            loggedIn: true, // Assumed true as user is redirected if not logged in
            username: "<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>",
            favorites: [] // Not strictly needed here as we fetch all favorites
        };

        // --- Favorite Logic (copied from index.php for standalone functionality) ---
        async function toggleFavorite(productId, buttonElement) {
            // No login check needed here as user is already logged in

            const formData = new FormData();
            formData.append('product_id', productId);

            try {
                const response = await fetch('http://localhost/malwer/auth/favorite_handler.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.status === 'success') {
                    // If removed from favorites, remove the card from the UI
                    if (result.action === 'removed') {
                        buttonElement.closest('.col-lg-4').remove();
                        // Optionally, update a message if all favorites are removed
                        if (document.querySelectorAll('.col-lg-4').length === 0) {
                            document.querySelector('.row').innerHTML = '<div class="col-12"><div class="alert alert-info text-center" role="alert">قائمة المفضلة فارغة.</div></div>';
                        }
                    } else {
                        // This case should not happen on the favorites page (adding a favorite)
                        buttonElement.classList.add('favorited');
                        buttonElement.querySelector('i').classList.replace('bi-heart', 'bi-heart-fill');
                    }
                } else {
                    alert(result.message || 'حدث خطأ ما.');
                }
            } catch (error) {
                console.error('Error toggling favorite:', error);
                alert('فشل الاتصال بالخادم.');
            }
        }
    </script>
</body>
</html>