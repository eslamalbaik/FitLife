# حل مشكلة تعليق Composer

## المشكلة
Composer يتعطل ولا يكمل التثبيت عند تشغيل `composer install` أو `composer update`.

**مشكلة شائعة:** التعليق عند "Generating optimized autoload files"

## الحلول السريعة

### الحل 1: تثبيت بدون تحسين autoload (الأسرع والأسهل) ⭐
```bash
composer-install-simple.bat
```
هذا الحل يثبت الحزم بدون تحسين autoload، مما يجعل العملية أسرع وأقل استهلاكاً للذاكرة.

### الحل 2: استخدام ملف الباتش الكامل
```bash
fix-composer.bat
```
يحل المشكلة بشكل كامل مع تحسين autoload.

### الحل 3: حل مشكلة autoload فقط (إذا كان التثبيت نجح لكن autoload فشل)
```bash
fix-autoload-only.bat
```
إذا كان Composer توقف عند "Generating optimized autoload files" فقط.

### الحل 2: الأوامر اليدوية

#### 1. تنظيف الكاش
```bash
composer clear-cache
```

#### 2. حذف الملفات القديمة
```bash
# حذف مجلد vendor
rmdir /s /q vendor

# حذف composer.lock
del composer.lock
```

#### 3. تثبيت بدون تحسين autoload (موصى به للمشاكل)
```bash
php -d memory_limit=1024M -d max_execution_time=1800 composer install --prefer-dist --no-interaction --no-optimize-autoloader --no-scripts
```

#### 4. تثبيت مع تحسين autoload (إذا لم تكن هناك مشاكل)
```bash
php -d memory_limit=1024M -d max_execution_time=1800 composer install --prefer-dist --no-interaction --optimize-autoloader --no-scripts
```

#### 5. توليد autoload بشكل منفصل (إذا فشل التثبيت عند autoload)
```bash
# أولاً: تثبيت بدون autoload
php -d memory_limit=1024M composer install --no-optimize-autoloader

# ثانياً: توليد autoload بشكل منفصل
php -d memory_limit=1024M composer dump-autoload --optimize
```

### الحل 3: زيادة الذاكرة والوقت في php.ini

افتح ملف `php.ini` في مجلد XAMPP:
```
C:\xampp\php\php.ini
```

غيّر هذه القيم:
```ini
memory_limit = 1024M
max_execution_time = 1800
```

ثم أعد تشغيل Apache.

### الحل 4: استخدام GitHub Token (إذا كان المشكلة من GitHub API)

1. أنشئ GitHub Personal Access Token:
   - اذهب إلى: https://github.com/settings/tokens
   - أنشئ token جديد (لا يحتاج صلاحيات خاصة)

2. اضبط Token في Composer:
```bash
composer config -g github-oauth.github.com YOUR_TOKEN_HERE
```

### الحل 5: استخدام Mirror محلي (للمستخدمين في بعض المناطق)

```bash
composer config -g repos.packagist composer https://mirrors.aliyun.com/composer/
```

أو:
```bash
composer config -g repos.packagist composer https://packagist.phpcomposer.com
```

## حل مشكلة "Generating optimized autoload files"

إذا كان Composer يتوقف عند هذه الخطوة تحديداً:

1. **استخدم التثبيت بدون تحسين:**
   ```bash
   composer install --no-optimize-autoloader
   ```

2. **حذف ملفات autoload القديمة:**
   ```bash
   del vendor\composer\autoload_*.php
   del vendor\composer\autoload_classmap.php
   del vendor\composer\autoload_static.php
   ```

3. **توليد autoload بشكل منفصل:**
   ```bash
   composer dump-autoload --optimize
   ```

4. **استخدم السكريبت الجاهز:**
   ```bash
   fix-autoload-only.bat
   ```

## نصائح إضافية

### إذا استمر التعليق:

2. **استخدم verbose mode لمعرفة أين يتوقف:**
   ```bash
   composer install -vvv
   ```

3. **تحقق من الاتصال بالإنترنت:**
   ```bash
   ping packagist.org
   ping github.com
   ```

4. **استخدم VPN إذا كان هناك حجب:**
   بعض المناطق تحجب GitHub أو Packagist.

### إعدادات Composer المحسّنة (تم إضافتها في composer.json):
- `preferred-install: dist` - استخدام ملفات مضغوطة بدلاً من Git
- `process-timeout: 900` - زيادة وقت الانتظار إلى 15 دقيقة
- `optimize-autoloader: false` - تعطيل تحسين autoload افتراضياً (لتجنب التعليق)
- `use-github-api: false` - تعطيل GitHub API لتجنب مشاكل Rate Limit
- `cache-files-maxsize: 300MiB` - زيادة حجم الكاش
- `cache-files-ttl: 15552000` - الاحتفاظ بالكاش لمدة 180 يوم

**ملاحظة:** تم تعطيل `optimize-autoloader` افتراضياً لتجنب مشكلة التعليق. يمكنك تحسين autoload لاحقاً باستخدام `composer dump-autoload --optimize` أو `fix-autoload-only.bat`.

## التحقق من الحل

بعد التثبيت، تحقق من:
```bash
composer show
```

يجب أن ترى قائمة بالحزم المثبتة.

## إذا لم يعمل أي حل

1. تحقق من إصدار Composer:
   ```bash
   composer --version
   ```
   يجب أن يكون 2.x أو أحدث.

2. حدّث Composer:
   ```bash
   composer self-update
   ```

3. تحقق من إصدار PHP:
   ```bash
   php -v
   ```
   يجب أن يكون PHP 8.0 أو أحدث.
