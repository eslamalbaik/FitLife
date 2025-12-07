# Routes المتاحة بعد تسجيل الدخول (Authenticated Routes)

هذا الملف يوضح جميع الـ routes التي تتطلب تسجيل الدخول للوصول إليها.

## 🔐 Routes المحمية بـ Authentication

### 📊 الصفحة الرئيسية
- **GET** `/` - الصفحة الرئيسية (متاحة للجميع)

---

### 👤 Profile (الملف الشخصي)
- **POST** `/edit_profile` - تعديل الملف الشخصي

---

### 🥗 Diet Plans (الأنظمة الغذائية)
- **GET** `/vegan-plans` - نظام غذائي نباتي
- **GET** `/keto-plans` - نظام كيتو الغذائي
- **GET** `/mediterranean-plans` - النظام الغذائي المتوسطي
- **GET** `/low-carb-plans` - نظام غذائي منخفض الكربوهيدرات

**API Endpoints:**
- **GET** `/api/diet-plan` - الحصول على بيانات النظام الغذائي

---

### 🏃 Exercises (التمارين)
- **GET** `/exercises` - صفحة التمارين
- **GET** `/exercise-detail` - تفاصيل تمرين معين

**API Endpoints:**
- **GET** `/api/exercises` - الحصول على قائمة التمارين
- **GET** `/api/exercise/detail` - الحصول على تفاصيل تمرين

---

### 🧮 Calculators (الحاسبات)
- **GET** `/calculators` - صفحة الحاسبات
- **GET** `/bmi-calculator` - حاسبة مؤشر كتلة الجسم
- **GET** `/calorie-calculator` - حاسبة السعرات الحرارية

---

### 👨‍💼 Admin Panel (لوحة التحكم - للمدراء فقط)
- **GET** `/admin-control` - لوحة التحكم الرئيسية
- **GET** `/admin/diet-management` - إدارة الأنظمة الغذائية
- **GET** `/admin/exercise-management` - إدارة التمارين
- **GET** `/admin/user-management` - إدارة المستخدمين

**Admin API Endpoints:**
- **GET** `/api/admin/diet` - الحصول على بيانات النظام الغذائي
- **POST** `/api/admin/diet/update` - تحديث بيانات النظام الغذائي
- **GET** `/api/admin/exercise` - الحصول على بيانات التمرين
- **GET** `/api/admin/exercises` - الحصول على جميع التمارين
- **POST** `/api/admin/exercise/update` - تحديث بيانات التمرين
- **GET** `/api/admin/users` - الحصول على قائمة المستخدمين
- **POST** `/api/admin/users/save` - حفظ/تحديث مستخدم
- **DELETE** `/api/admin/users` - حذف مستخدم

---

### 🚪 Logout
- **GET** `/logout` - تسجيل الخروج

---

## 📝 ملاحظات

1. **جميع الـ routes المذكورة أعلاه** تتطلب تسجيل الدخول (`->only("auth")`)
2. **Admin routes** تتطلب أيضاً أن يكون المستخدم لديه دور `admin`
3. **الصفحة الرئيسية** (`/`) متاحة للجميع بدون تسجيل دخول
4. **صفحات Login و Register** متاحة فقط للزوار (`->only("guest-only")`)

---

## 🔗 استخدام Routes في الكود

يمكنك استخدام دالة `route()` للحصول على رابط route:

```php
// في PHP
<a href="<?= route("exercises"); ?>">التمارين</a>
<a href="<?= route("vegan-plans"); ?>">النظام النباتي</a>
<a href="<?= route("bmi-calculator"); ?>">حاسبة BMI</a>
```

---

## ✅ التحقق من تسجيل الدخول

في الكود PHP، يمكنك التحقق من تسجيل الدخول:

```php
<?php if(\Core\Session::has('user')): ?>
    <!-- محتوى للمستخدمين المسجلين -->
<?php endif; ?>
```

---

**آخر تحديث:** 2025

