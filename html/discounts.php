<?php
session_start();
require_once '../auth/conniction.php';
require_once '../templates/product_card.php';

// Fetch all products that are on sale
$products_result = $coon->query("SELECT p.*, pi.image_url FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE p.is_on_sale = 1 AND p.discount_percentage > 0 ORDER BY p.name");

// Fetch user's favorites if logged in
$user_favorites = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $coon->prepare("SELECT product_id FROM favorites WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $fav_result = $stmt->get_result();
    while ($row = $fav_result->fetch_assoc()) {
        $user_favorites[] = $row['product_id'];
    }
    $stmt->close();
}

$coon->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>QOOVE/ma - التخفيضات</title>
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

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top"> 
        <div class="container">
            <a class="navbar-brand" href="#">QOOVE/ma</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0" id="main-nav-links">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/malwer/html/index.php">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/malwer/html/products.php">المنتجات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/malwer/html/discounts.php">التخفيضات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/malwer/html/contact.html">اتصل بنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/malwer/html/about.html">حولنا</a>
                    </li>
                </ul>
                <div class="d-flex me-3 position-relative" id="search-container">
                    <!-- Search form can be added back here if needed -->
                </div>
                <ul class="navbar-nav mb-2 mb-lg-0" id="auth-links">
                    <!-- Auth links will be injected here by JavaScript -->
                </ul>
                <button class="btn btn-outline-secondary me-2" id="dark-mode-toggle">
                    <i class="bi bi-moon-fill"></i>
                </button>
                <button class="btn btn-primary position-relative" type="button" data-bs-toggle="modal" data-bs-target="#cartModal">
                    <i class="bi bi-cart-fill"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-badge">0</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-4" id="products">
        <h2 class="text-center mb-5">منتجات التخفيضات</h2>
        <div class="row">
            <?php if ($products_result->num_rows === 0): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center" role="alert">
                        لا توجد منتجات في التخفيضات حالياً.
                    </div>
                </div>
            <?php else: ?>
                <?php while($product = $products_result->fetch_assoc()): ?>
                    <?php 
                    $is_favorited = in_array($product['id'], $user_favorites);
                    echo render_product_card($product, $is_favorited);
                    ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-5 py-4">
        <div class="container">
            <div class="social-icons mb-3">
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-twitter-x"></i></a>
                <a href="https://www.instagram.com/goveeofficial/?hl=ar"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-linkedin"></i></a>
            </div>
            <p>&copy; 2025 QOOVE/ma. كل الحقوق محفوظة.</p>
        </div>
    </footer>
    
    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <!-- ... Cart modal content ... -->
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
                    <a href="/malwer/auth/index.php" class="btn btn-primary">تسجيل الدخول</a>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="products.js"></script>
    <script>
        // --- Global State ---
        let userState = {
            loggedIn: false,
            username: null,
            favorites: []
        };
        const loginModal = new bootstrap.Modal(document.getElementById('loginRequiredModal'));

        // --- Favorite Logic ---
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

        function updateFavoriteButtonsUI() {
            if (!userState.loggedIn) return;
            
            userState.favorites.forEach(productId => {
                const favButton = document.getElementById(`fav-${productId}`);
                if (favButton) {
                    favButton.classList.add('favorited');
                    favButton.querySelector('i').classList.replace('bi-heart', 'bi-heart-fill');
                }
            });
        }

        // --- Auth & UI Update Logic ---
        const authLinksContainer = document.getElementById('auth-links');
        const mainNavContainer = document.getElementById('main-nav-links');

        async function updateAuthUI() {
            try {
                const response = await fetch('http://localhost/malwer/auth/session_status.php');
                const data = await response.json();
                userState = data; // Update global state

                authLinksContainer.innerHTML = ''; // Clear existing links

                if (data.loggedIn) {
                    const welcomeItem = document.createElement('li');
                    welcomeItem.className = 'nav-item';
                    welcomeItem.innerHTML = `<span class="navbar-text me-3">مرحباً, ${data.username}</span>`;
                    authLinksContainer.appendChild(welcomeItem);

                    const logoutItem = document.createElement('li');
                    logoutItem.className = 'nav-item';
                    logoutItem.innerHTML = '<a class="nav-link" href="/malwer/auth/logout.php">تسجيل الخروج</a>';
                    authLinksContainer.appendChild(logoutItem);

                    const favoritesLink = document.createElement('li');
                    favoritesLink.className = 'nav-item';
                    favoritesLink.innerHTML = '<a class="nav-link" href="/malwer/auth/favorites.php">المفضلة</a>';
                    mainNavContainer.appendChild(favoritesLink);

                    updateFavoriteButtonsUI();

                } else {
                    const loginItem = document.createElement('li');
                    loginItem.className = 'nav-item';
                    loginItem.innerHTML = '<a class="nav-link" href="/malwer/auth/index.php">تسجيل الدخول</a>';
                    authLinksContainer.appendChild(loginItem);

                    const registerItem = document.createElement('li');
                    registerItem.className = 'nav-item';
                    registerItem.innerHTML = '<a class="nav-link" href="/malwer/auth/register.php">إنشاء حساب</a>';
                    authLinksContainer.appendChild(registerItem);
                }
            } catch (error) {
                console.error('Failed to fetch session status:', error);
            }
        }
        
        // Dummy functions for cart, search etc. to avoid errors
        function addToCart(id, name, price) { console.log(`Adding ${name} to cart.`); }
        function handleSearchInput(event) {}

        document.addEventListener('DOMContentLoaded', () => {
            updateAuthUI();
        });
    </script>
</body>
</html>