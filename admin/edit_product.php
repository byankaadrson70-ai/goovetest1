<?php
require_once '../auth/conniction.php';

// --- INITIALIZATION ---
$product = [
    'id' => '',
    'name' => '',
    'description' => '',
    'price' => '',
    'discount_percentage' => 0,
    'is_on_sale' => 0
];
$product_images = [];
$page_title = "إضافة منتج جديد";
$is_edit_mode = false;
$error = '';

// --- FETCH DATA FOR EDIT MODE ---
if (isset($_GET['id'])) {
    $is_edit_mode = true;
    $page_title = "تعديل المنتج";
    $product_id = $_GET['id'];

    $stmt = $coon->prepare("SELECT id, name, description, price, discount_percentage, is_on_sale FROM products WHERE id = ?");
    $stmt->bind_param("s", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        $error = "المنتج غير موجود.";
    }
    $stmt->close();

    if (empty($error)) {
        $stmt_img = $coon->prepare("SELECT id, image_url, is_main FROM product_images WHERE product_id = ? ORDER BY is_main DESC, id ASC");
        $stmt_img->bind_param("s", $product_id);
        $stmt_img->execute();
        $img_result = $stmt_img->get_result();
        while ($row = $img_result->fetch_assoc()) {
            $product_images[] = $row;
        }
        $stmt_img->close();
    }
}

// --- FORM SUBMISSION LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $discount_percentage = $_POST['discount_percentage'];
    $is_on_sale = isset($_POST['is_on_sale']) ? 1 : 0;
    $original_id = $_POST['original_id'];
    $main_image_id = isset($_POST['main_image']) ? $_POST['main_image'] : null;
    $images_to_delete = isset($_POST['delete_image']) ? $_POST['delete_image'] : [];

    // --- 1. UPDATE/INSERT PRODUCT DETAILS ---
    if (empty($error)) {
        if ($original_id) { // Update
            $stmt = $coon->prepare("UPDATE products SET id = ?, name = ?, description = ?, price = ?, discount_percentage = ?, is_on_sale = ? WHERE id = ?");
            $stmt->bind_param("ssssdis", $id, $name, $description, $price, $discount_percentage, $is_on_sale, $original_id);
        } else { // Insert
            $stmt = $coon->prepare("INSERT INTO products (id, name, description, price, discount_percentage, is_on_sale) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssdi", $id, $name, $description, $price, $discount_percentage, $is_on_sale);
        }
        if (!$stmt->execute()) {
            $error = "حدث خطأ في قاعدة البيانات (المنتج): " . $stmt->error;
        }
        $stmt->close();
    }

    // --- 2. HANDLE IMAGE DELETIONS ---
    if (!empty($images_to_delete) && empty($error)) {
        $placeholders = implode(',', array_fill(0, count($images_to_delete), '?'));
        $types = str_repeat('i', count($images_to_delete));
        
        // First, get URLs to delete files
        $stmt_get_urls = $coon->prepare("SELECT image_url FROM product_images WHERE id IN ($placeholders)");
        $stmt_get_urls->bind_param($types, ...$images_to_delete);
        $stmt_get_urls->execute();
        $url_result = $stmt_get_urls->get_result();
        while ($url_row = $url_result->fetch_assoc()) {
            $file_path = '../' . ltrim($url_row['image_url'], '/');
            if (file_exists($file_path)) unlink($file_path);
        }
        $stmt_get_urls->close();

        // Then, delete from DB
        $stmt_del = $coon->prepare("DELETE FROM product_images WHERE id IN ($placeholders)");
        $stmt_del->bind_param($types, ...$images_to_delete);
        $stmt_del->execute();
        $stmt_del->close();
    }

    // --- 3. HANDLE NEW IMAGE UPLOADS ---
    $newly_uploaded_ids = [];
    if (isset($_FILES['new_images']) && !empty($_FILES['new_images']['name'][0]) && empty($error)) {
        $upload_dir = '../photo/';
        foreach ($_FILES['new_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['new_images']['error'][$key] == 0) {
                $file_name = uniqid() . '-' . basename($_FILES["new_images"]["name"][$key]);
                $target_file = $upload_dir . $file_name;

                $check = getimagesize($tmp_name);
                if ($check !== false) {
                    if (move_uploaded_file($tmp_name, $target_file)) {
                        $new_image_url = '/photo/' . $file_name;
                        $stmt_insert_img = $coon->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                        $stmt_insert_img->bind_param("ss", $id, $new_image_url);
                        $stmt_insert_img->execute();
                        $newly_uploaded_ids[] = $coon->insert_id; // Get the ID of the newly inserted image
                        $stmt_insert_img->close();
                    } else {
                        $error = "عذراً، حدث خطأ أثناء تحميل أحد الملفات.";
                    }
                } else {
                    $error = "أحد الملفات المرفقة ليس صورة.";
                }
            }
        }
    }

    // --- 4. SET MAIN IMAGE LOGIC ---
    if (empty($error)) {
        // Get current main image ID for this product
        $current_main_image_id = null;
        $stmt_get_current_main = $coon->prepare("SELECT id FROM product_images WHERE product_id = ? AND is_main = 1");
        $stmt_get_current_main->bind_param("s", $id);
        $stmt_get_current_main->execute();
        $current_main_result = $stmt_get_current_main->get_result();
        if ($row = $current_main_result->fetch_assoc()) {
            $current_main_image_id = $row['id'];
        }
        $stmt_get_current_main->close();

        // If a main image was selected by the user
        if ($main_image_id !== null) {
            // Unset all main images for this product first
            $stmt_reset_main = $coon->prepare("UPDATE product_images SET is_main = 0 WHERE product_id = ?");
            $stmt_reset_main->bind_param("s", $id);
            $stmt_reset_main->execute();
            $stmt_reset_main->close();

            // Set the selected image as main
            $stmt_set_main = $coon->prepare("UPDATE product_images SET is_main = 1 WHERE id = ? AND product_id = ?");
            $stmt_set_main->bind_param("is", $main_image_id, $id);
            $stmt_set_main->execute();
            $stmt_set_main->close();
        } else if ($current_main_image_id === null && !empty($newly_uploaded_ids)) {
            // If no main image was selected, and no current main image exists, and new images were uploaded,
            // set the first newly uploaded image as main.
            $first_new_image_id = $newly_uploaded_ids[0];
            $stmt_set_first_new_main = $coon->prepare("UPDATE product_images SET is_main = 1 WHERE id = ? AND product_id = ?");
            $stmt_set_first_new_main->bind_param("is", $first_new_image_id, $id);
            $stmt_set_first_new_main->execute();
            $stmt_set_first_new_main->close();
        } else if ($current_main_image_id === null && empty($newly_uploaded_ids) && !empty($product_images)) {
            // If no main image was selected, and no current main image exists, and no new images were uploaded,
            // but there are existing images, set the first existing image as main.
            $stmt_get_first_existing = $coon->prepare("SELECT id FROM product_images WHERE product_id = ? ORDER BY id ASC LIMIT 1");
            $stmt_get_first_existing->bind_param("s", $id);
            $stmt_get_first_existing->execute();
            $first_existing_result = $stmt_get_first_existing->get_result();
            if ($row = $first_existing_result->fetch_assoc()) {
                $first_existing_image_id = $row['id'];
                $stmt_set_first_existing_main = $coon->prepare("UPDATE product_images SET is_main = 1 WHERE id = ? AND product_id = ?");
                $stmt_set_first_existing_main->bind_param("is", $first_existing_image_id, $id);
                $stmt_set_first_existing_main->execute();
                $stmt_set_first_existing_main->close();
            }
            $stmt_get_first_existing->close();
        }
    }

    if (empty($error)) {
        header("Location: index.php?status=success");
        exit();
    }
}

$coon->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .image-thumbnail-container {
            border: 1px solid #ddd;
            padding: 10px;
            margin: 5px;
            border-radius: 5px;
            text-align: center;
        }
        .image-thumbnail {
            max-width: 100px;
            max-height: 100px;
            object-fit: cover;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1><?php echo $page_title; ?></h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="edit_product.php<?php echo $is_edit_mode ? '?id=' . htmlspecialchars($product['id']) : ''; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="original_id" value="<?php echo htmlspecialchars($product['id']); ?>">
            
            <!-- Product Details -->
            <div class="card mb-4">
                <div class="card-header">تفاصيل المنتج</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="id" class="form-label">المعرّف (ID)</label>
                        <input type="text" class="form-control" id="id" name="id" value="<?php echo htmlspecialchars($product['id']); ?>" <?php echo $is_edit_mode ? 'readonly' : ''; ?> required>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">اسم المنتج</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">الوصف</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">السعر</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="discount_percentage" class="form-label">نسبة التخفيض (%)</label>
                            <input type="number" step="0.01" class="form-control" id="discount_percentage" name="discount_percentage" value="<?php echo htmlspecialchars($product['discount_percentage']); ?>">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_on_sale" name="is_on_sale" <?php echo $product['is_on_sale'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_on_sale">عرض في التخفيضات</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image Management -->
            <div class="card mb-4">
                <div class="card-header">إدارة الصور</div>
                <div class="card-body">
                    <?php if ($is_edit_mode): ?>
                        <div class="mb-3">
                            <label class="form-label">الصور الحالية</label>
                            <p class="form-text">اختر صورة واحدة لتكون الرئيسية. الصور المحددة للحذف سيتم إزالتها نهائياً.</p>
                            <div class="d-flex flex-wrap align-items-start">
                                <?php if (empty($product_images)): ?>
                                    <p>لا توجد صور حالية.</p>
                                <?php else: ?>
                                    <?php foreach ($product_images as $img): ?>
                                        <div class="image-thumbnail-container">
                                            <img src="../<?php echo htmlspecialchars(ltrim($img['image_url'], '/')); ?>" alt="Product Image" class="image-thumbnail">
                                            <div>
                                                <input class="form-check-input" type="radio" name="main_image" id="main_<?php echo $img['id']; ?>" value="<?php echo $img['id']; ?>" <?php echo $img['is_main'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="main_<?php echo $img['id']; ?>">رئيسية</label>
                                            </div>
                                            <div>
                                                <input class="form-check-input" type="checkbox" name="delete_image[]" id="delete_<?php echo $img['id']; ?>" value="<?php echo $img['id']; ?>">
                                                <label class="form-check-label" for="delete_<?php echo $img['id']; ?>">حذف</label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="new_images" class="form-label">إضافة صور جديدة</label>
                        <input type="file" class="form-control" id="new_images" name="new_images[]" multiple accept="image/*">
                        <div class="form-text">للمنتجات الجديدة، سيتم تعيين أول صورة كصورة رئيسية تلقائياً.</div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
            <a href="index.php" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
</body>
</html>