<?php
function render_product_card($product, $is_favorited = false) {
    $favorited_class = $is_favorited ? 'favorited' : '';
    $is_on_sale = isset($product['is_on_sale']) && $product['is_on_sale'] == 1 && $product['discount_percentage'] > 0;
    ob_start();
?>
    <div class="col-lg-4 col-md-6 mb-4">
        <a href="/malwer/html/product-detail.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="text-decoration-none text-dark">
            <div class="card product-card h-100">
                <?php if ($is_on_sale): ?>
                    <span class="position-absolute top-0 start-0 m-2 badge rounded-pill bg-danger">
                        <?php echo htmlspecialchars($product['discount_percentage']); ?>%-
                    </span>
                <?php endif; ?>
                <img src="/malwer<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                    <p class="card-text text-secondary"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center">
                            <?php if ($is_on_sale): 
                                $new_price = $product['price'] * (1 - ($product['discount_percentage'] / 100));
                            ?>
                                <div>
                                    <span class="text-muted text-decoration-line-through"><?php echo htmlspecialchars($product['price']); ?> درهم</span>
                                    <h6 class="card-subtitle my-1 text-primary fs-5"><?php echo number_format($new_price, 2); ?> درهم</h6>
                                </div>
                            <?php else: ?>
                                <h6 class="card-subtitle my-2 text-primary fs-5"><?php echo htmlspecialchars($product['price']); ?> درهم</h6>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <a href="/malwer/html/checkout_info.php?product_id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-success w-75">اشتري الآن</a>
                            <button class="btn btn-outline-danger btn-favorite <?php echo $favorited_class; ?>" id="fav-<?php echo htmlspecialchars($product['id']); ?>" onclick="event.stopPropagation(); toggleFavorite('<?php echo htmlspecialchars($product['id']); ?>', this)">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
<?php
    return ob_get_clean();
}
?>