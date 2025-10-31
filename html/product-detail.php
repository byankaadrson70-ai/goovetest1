<?php
session_start();
require_once '../auth/conniction.php';

$product_id = $_GET['id'] ?? null;
$product = null;
$product_images = [];
$main_image_url = '';
$user_favorites = [];

if ($product_id) {
    // Fetch product details
    $stmt = $coon->prepare("SELECT id, name, description, price FROM products WHERE id = ?");
    $stmt->bind_param("s", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        // Product not found
        header("Location: index.php"); // Redirect to main page
        exit;
    }
    $stmt->close();

    // Fetch product images
    $stmt_img = $coon->prepare("SELECT image_url, is_main FROM product_images WHERE product_id = ? ORDER BY is_main DESC, id ASC");
    $stmt_img->bind_param("s", $product_id);
    $stmt_img->execute();
    $img_result = $stmt_img->get_result();
    while ($row = $img_result->fetch_assoc()) {
        $product_images[] = $row;
        if ($row['is_main'] == 1) {
            $main_image_url = $row['image_url'];
        }
    }
    $stmt_img->close();

    // If no main image is set, use the first available image
    if (empty($main_image_url) && !empty($product_images)) {
        $main_image_url = $product_images[0]['image_url'];
    }

    // Fetch user's favorites if logged in
    if (isset($_SESSION['user_id'])) {
        $stmt_fav = $coon->prepare("SELECT product_id FROM favorites WHERE user_id = ? AND product_id = ?");
        $stmt_fav->bind_param("is", $_SESSION['user_id'], $product_id);
        $stmt_fav->execute();
        $fav_result = $stmt_fav->get_result();
        if ($fav_result->num_rows > 0) {
            $is_favorited = true;
        } else {
            $is_favorited = false;
        }
        $stmt_fav->close();
    } else {
        $is_favorited = false;
    }

} else {
    // No product ID provided
    header("Location: index.php"); // Redirect to main page
    exit;
}

$coon->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المنتج: <?php echo htmlspecialchars($product['name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .product-gallery img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid transparent;
            margin: 5px;
        }
        .product-gallery img.active {
            border-color: #007bff;
        }
        .main-product-image {
            max-width: 100%;
            height: auto;
        }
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
    <!-- Header (similar to index.php) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="http://localhost/malwer/html/index.php">QOOVE/ma</a>
            <div class="navbar-nav">
                <a class="nav-link" href="http://localhost/malwer/html/index.php">العودة للرئيسية</a>
                <a class="nav-link" href="http://localhost/malwer/auth/logout.php">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <img src="..<?php echo htmlspecialchars($main_image_url); ?>" class="img-fluid main-product-image" id="mainProductImage" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <div class="product-gallery mt-3 d-flex flex-wrap">
                    <?php foreach ($product_images as $img): ?>
                        <img src="..<?php echo htmlspecialchars($img['image_url']); ?>" class="img-thumbnail <?php echo ($img['image_url'] == $main_image_url) ? 'active' : ''; ?>" onclick="changeMainImage(this)" alt="Product Thumbnail">
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-6">
                <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="lead"><?php echo htmlspecialchars($product['description']); ?></p>
                <h3 class="text-primary mb-4"><?php echo htmlspecialchars($product['price']); ?> درهم</h3>
                
                <div class="d-flex align-items-center mb-4">
                    <a href="/malwer/html/checkout_info.php?product_id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-success me-3">اشتري الآن</a>
                    <button class="btn btn-outline-danger btn-favorite <?php echo $is_favorited ? 'favorited' : ''; ?>" id="fav-<?php echo htmlspecialchars($product['id']); ?>" onclick="toggleFavorite('<?php echo htmlspecialchars($product['id']); ?>', this)">
                        <i class="bi <?php echo $is_favorited ? 'bi-heart-fill' : 'bi-heart'; ?>"></i>
                    </button>
                </div>

                <!-- Add more product details here if needed -->

            </div>
        </div>
    </div>

    <!-- Login Required Modal -->
    <div class="modal fade" id="loginRequiredModal" tabindex="-1" aria-labelledby="loginRequiredModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginRequiredModalLabel">مطلوب تسجيل الدخول</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    يجب عليك تسجيل الدخول أولاً لتتمكن من إضافة منتجات إلى المفضلة.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <a href="http://localhost/malwer/auth/index.php" class="btn btn-primary">تسجيل الدخول</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // --- Global State (needed for toggleFavorite function) ---
        let userState = {
            loggedIn: <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>,
            username: "<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>",
            favorites: [] // Not strictly needed here
        };
        const loginModal = new bootstrap.Modal(document.getElementById('loginRequiredModal'));

        function changeMainImage(thumbnail) {
            const mainImage = document.getElementById('mainProductImage');
            mainImage.src = thumbnail.src;
            document.querySelectorAll('.product-gallery img').forEach(img => img.classList.remove('active'));
            thumbnail.classList.add('active');
        }

        // --- Favorite Logic (copied from index.php for standalone functionality) ---
        async function toggleFavorite(productId, buttonElement) {
            if (!userState.loggedIn) {
                loginModal.show();
                return;
            }

            const formData = new FormData();
            formData.append('product_id', productId);

            try {
                const response = await fetch('http://localhost/malwer/auth/favorite_handler.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.status === 'success') {
                    const icon = buttonElement.querySelector('i');
                    if (result.action === 'added') {
                        buttonElement.classList.add('favorited');
                        icon.classList.replace('bi-heart', 'bi-heart-fill');
                    } else {
                        buttonElement.classList.remove('favorited');
                        icon.classList.replace('bi-heart-fill', 'bi-heart');
                    }
                } else {
                    alert(result.message || 'حدث خطأ ما.');
                }
            } catch (error) {
                console.error('Error toggling favorite:', error);
                alert('فشل الاتصال بالخادم.');
            }
        }

        // Dummy function for cart to avoid errors
        function addToCart(id, name, price) { console.log(`Adding ${name} to cart.`); }
    </script>
</body>
</html>