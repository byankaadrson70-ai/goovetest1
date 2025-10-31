<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Personal Information</title>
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
        .checkout-container {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            box-sizing: border-box;
        }
        .checkout-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
            font-size: 1.8em;
            font-weight: 600;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 0.95em;
        }
        .form-group input[type="text"],
        .form-group input[type="tel"] {
            width: calc(100% - 24px);
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 1em;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        .form-group input[type="text"]:focus,
        .form-group input[type="tel"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .btn-continue {
            width: 100%;
            padding: 14px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            margin-top: 25px;
            font-weight: 600;
        }
        .btn-continue:hover {
            background-color: #0056b3;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <h2><i class="fas fa-user-circle"></i> معلومات اتمام الطلب</h2>
        <form action="../auth/process_checkout_info.php?product_id=<?php echo htmlspecialchars($_GET['product_id'] ?? ''); ?>" method="POST">
            <div class="form-group">
                <label for="first_name">الاسم</label>
                <input type="text" id="first_name" name="first_name" placeholder="Enter your first name" required>
            </div>
            <div class="form-group">
                <label for="last_name">النسب</label>
                <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" required>
            </div>
            <div class="form-group">
                <label for="phone_number">رقم الهاتف</label>
                <input type="tel" id="phone_number" name="phone_number" placeholder="0........." pattern="^\+?[0-9]{10,15}$" title="Enter a valid phone number" required>
            </div>
            <div class="form-group">
                <label for="city_select"><i class="fas fa-map-marker-alt"></i> المدينة</label>
                <select id="city_select" name="city" class="form-control" required>
                    <option value="">اختر مدينتك</option>
                    <option value="Agadir">أكادير</option>
                    <option value="Al Hoceima">الحسيمة</option>
                    <option value="Assilah">أصيلة</option>
                    <option value="Azemmour">أزمور</option>
                    <option value="Beni Mellal">بني ملال</option>
                    <option value="Berkane">بركان</option>
                    <option value="Casablanca">الدار البيضاء</option>
                    <option value="Chefchaouen">شفشاون</option>
                    <option value="Dakhla">الداخلة</option>
                    <option value="El Jadida">الجديدة</option>
                    <option value="Errachidia">الرشيدية</option>
                    <option value="Essaouira">الصويرة</option>
                    <option value="Fes">فاس</option>
                    <option value="Guelmim">كلميم</option>
                    <option value="Ifrane">إفران</option>
                    <option value="Kénitra">القنيطرة</option>
                    <option value="Khemisset">الخميسات</option>
                    <option value="Khouribga">خريبكة</option>
                    <option value="Laâyoune">العيون</option>
                    <option value="Larache">العرائش</option>
                    <option value="Marrakech">مراكش</option>
                    <option value="Meknes">مكناس</option>
                    <option value="Mohammedia">المحمدية</option>
                    <option value="Nador">الناظور</option>
                    <option value="Ouarzazate">ورزازات</option>
                    <option value="Oujda">وجدة</option>
                    <option value="Rabat">الرباط</option>
                    <option value="Safi">آسفي</option>
                    <option value="Salé">سلا</option>
                    <option value="Sefrou">صفرو</option>
                    <option value="Settat">سطات</option>
                    <option value="Sidi Ifni">سيدي إفني</option>
                    <option value="Sidi Kacem">سيدي قاسم</option>
                    <option value="Tangier">طنجة</option>
                    <option value="Tan-Tan">طانطان</option>
                    <option value="Taza">تازة</option>
                    <option value="Tétouan">تطوان</option>
                    <option value="Tiznit">تيزنيت</option>
                    <option value="Youssoufia">اليوسفية</option>
                    <option value="Zagora">زاكورة</option>
                    <option value="Other">أخرى</option>
                </select>
            </div>
            <div class="form-group" id="other_city_group" style="display: none;">
                <label for="other_city_input">المدينة الأخرى</label>
                <input type="text" id="other_city_input" name="other_city" placeholder="أدخل اسم مدينتك" class="form-control">
            </div>
            <button type="submit" class="btn-continue">الانتقال الى الدفع</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const citySelect = document.getElementById('city_select');
            const otherCityGroup = document.getElementById('other_city_group');
            const otherCityInput = document.getElementById('other_city_input');

            citySelect.addEventListener('change', function() {
                if (this.value === 'Other') {
                    otherCityGroup.style.display = 'block';
                    otherCityInput.setAttribute('required', 'required');
                    otherCityInput.setAttribute('name', 'city'); // Set name for submission
                    citySelect.removeAttribute('name'); // Remove name from select to avoid duplicate submission
                } else {
                    otherCityGroup.style.display = 'none';
                    otherCityInput.removeAttribute('required');
                    otherCityInput.removeAttribute('name'); // Remove name from input
                    citySelect.setAttribute('name', 'city'); // Set name back to select
                }
            });

            // Initial check in case of browser autofill or back button
            if (citySelect.value === 'Other') {
                otherCityGroup.style.display = 'block';
                otherCityInput.setAttribute('required', 'required');
                otherCityInput.setAttribute('name', 'city');
                citySelect.removeAttribute('name');
            }
        });
    </script>
</body>
</html>