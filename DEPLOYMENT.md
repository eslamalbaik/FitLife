# دليل نشر المشروع على السيرفر / Deployment Guide

## 📋 قائمة التحقق قبل النشر / Pre-Deployment Checklist

### 1. ملفات يجب عدم رفعها / Files to Exclude
- ✅ `.env` (يحتوي على معلومات حساسة)
- ✅ `vendor/` (سيتم تثبيته على السيرفر)
- ✅ ملفات `.bat` (خاصة بـ Windows)
- ✅ ملفات التطوير المؤقتة

### 2. ملفات يجب رفعها / Files to Upload
- ✅ جميع ملفات PHP
- ✅ مجلد `public/` (الصور، CSS، JS)
- ✅ مجلد `views/`
- ✅ مجلد `Core/`
- ✅ مجلد `Http/`
- ✅ `composer.json` و `composer.lock`
- ✅ `.htaccess`
- ✅ `routes.php`
- ✅ ملفات SQL (اختياري - للنسخ الاحتياطي)

---

## 🚀 خطوات النشر / Deployment Steps

### الخطوة 1: إعداد قاعدة البيانات / Database Setup

1. **إنشاء قاعدة البيانات على السيرفر:**
   ```sql
   CREATE DATABASE native CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **استيراد قاعدة البيانات:**
   - استخدم phpMyAdmin أو MySQL command line
   - استورد ملف `native.sql`

### الخطوة 2: رفع الملفات / Upload Files

#### طريقة 1: استخدام FTP/SFTP
1. اتصل بالسيرفر عبر FTP
2. ارفع جميع الملفات **عدا**:
   - `.env`
   - `vendor/`
   - ملفات `.bat`
   - مجلد `.idea/` (إذا كان موجود)

#### طريقة 2: استخدام Git (إن كان متوفر)
```bash
git clone your-repository-url
cd native
composer install --no-dev --optimize-autoloader
```

### الخطوة 3: إعداد ملف البيئة / Environment Setup

1. **أنشئ ملف `.env` على السيرفر:**
   ```bash
   cp .env.example .env
   ```

2. **عدّل ملف `.env` بالقيم الصحيحة:**
   ```env
   DB_HOST=localhost
   DB_NAME=native
   DB_USER=your_db_user
   DB_PASSWORD=your_db_password
   DB_CHARSET=utf8mb4
   
   APP_ROOT=/native
   APP_BASE_URL=https://yourdomain.com
   
   GOOGLE_CLIENT_ID=your_google_client_id
   GOOGLE_CLIENT_SECRET=your_google_client_secret
   GOOGLE_REDIRECT_URI=https://yourdomain.com/google-auth/google-callback.php
   ```

### الخطوة 4: تثبيت المكتبات / Install Dependencies

على السيرفر، نفّذ:
```bash
composer install --no-dev --optimize-autoloader
```

### الخطوة 5: إعداد الصلاحيات / Set Permissions

```bash
# إنشاء مجلدات الرفع
mkdir -p uploads/images
mkdir -p uploads/videos

# تعيين الصلاحيات (Linux/Mac)
chmod 755 uploads/
chmod 755 uploads/images/
chmod 755 uploads/videos/
chmod 644 .env
```

### الخطوة 6: تحديث إعدادات Apache / Apache Configuration

1. **تأكد من تفعيل mod_rewrite:**
   ```bash
   sudo a2enmod rewrite
   ```

2. **تحديث `.htaccess` إذا لزم الأمر:**
   - تأكد من أن `RewriteBase` يطابق مسار المشروع على السيرفر
   - إذا كان المشروع في الجذر: `RewriteBase /`
   - إذا كان في مجلد فرعي: `RewriteBase /native/`

### الخطوة 7: اختبار المشروع / Testing

1. افتح المتصفح وانتقل إلى: `https://yourdomain.com`
2. تحقق من:
   - ✅ الصفحة الرئيسية تعمل
   - ✅ تسجيل الدخول يعمل
   - ✅ قاعدة البيانات متصلة
   - ✅ رفع الملفات يعمل
   - ✅ Google OAuth يعمل (إذا كان مستخدماً)

---

## 🔒 الأمان / Security

### نصائح مهمة:
1. ✅ تأكد من أن `.env` غير قابل للوصول من المتصفح
2. ✅ استخدم HTTPS في الإنتاج
3. ✅ غيّر كلمات المرور الافتراضية
4. ✅ راجع صلاحيات الملفات والمجلدات
5. ✅ احذف ملفات التطوير المؤقتة

### حماية ملف `.env`:
أضف في `.htaccess`:
```apache
<Files ".env">
    Order allow,deny
    Deny from all
</Files>
```

---

## 📦 ملفات SQL للاستيراد / SQL Files Reference

- `native.sql` - قاعدة البيانات الأساسية (مطلوب)
- `exercise_migration.sql` - بيانات إضافية للتمارين (اختياري)
- `populate_diet_plans_english.sql` - خطط غذائية (اختياري)

---

## 🐛 حل المشاكل الشائعة / Troubleshooting

### مشكلة: خطأ في الاتصال بقاعدة البيانات
- ✅ تحقق من بيانات `.env`
- ✅ تأكد من أن MySQL يعمل
- ✅ تحقق من اسم قاعدة البيانات

### مشكلة: الصفحات لا تعمل (404)
- ✅ تحقق من تفعيل `mod_rewrite`
- ✅ تحقق من `RewriteBase` في `.htaccess`
- ✅ تأكد من أن `AllowOverride All` في إعدادات Apache

### مشكلة: رفع الملفات لا يعمل
- ✅ تحقق من صلاحيات مجلد `uploads/`
- ✅ تحقق من `upload_max_filesize` في `php.ini`

---

## 📞 الدعم / Support

إذا واجهت مشاكل، تحقق من:
- ملفات السجلات (logs) في السيرفر
- إعدادات PHP (`php.ini`)
- إعدادات Apache/Nginx
