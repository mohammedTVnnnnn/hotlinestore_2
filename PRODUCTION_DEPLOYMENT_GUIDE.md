# دليل نشر النظام في الإنتاج

## معلومات الخادم المطلوبة

### 1. متطلبات الخادم
- **PHP**: 8.1 أو أحدث
- **Composer**: 2.0 أو أحدث
- **MySQL/SQLite**: قاعدة البيانات
- **Web Server**: Apache/Nginx
- **SSL Certificate**: شهادة أمان

### 2. متطلبات Laravel
- OpenSSL PHP Extension
- PDO PHP Extension
- Mbstring PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- BCMath PHP Extension

## خطوات النشر

### 1. رفع الملفات
```bash
# رفع جميع ملفات المشروع إلى الخادم
# باستثناء مجلد vendor و node_modules
```

### 2. تثبيت التبعيات
```bash
# في مجلد المشروع على الخادم
composer install --optimize-autoloader --no-dev
```

### 3. إعداد متغيرات البيئة
```bash
# نسخ ملف البيئة
cp .env.example .env

# تعديل ملف .env
nano .env
```

### 4. إعدادات ملف .env للإنتاج
```env
APP_NAME="HotLine Store"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotline_store
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

JWT_SECRET=your_jwt_secret_here
```

### 5. إعداد قاعدة البيانات
```bash
# تشغيل المايجريشن
php artisan migrate --force

# تشغيل السيدرز
php artisan db:seed --force

# إنشاء مستخدم إداري
php artisan admin:create --name="مدير النظام" --email="admin@yourdomain.com" --password="strong_password_here"
```

### 6. تحسين الأداء
```bash
# مسح الكاش
php artisan config:cache
php artisan route:cache
php artisan view:cache

# تحسين التحميل التلقائي
composer dump-autoload --optimize
```

### 7. إعداد الصلاحيات
```bash
# إعداد صلاحيات المجلدات
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache
```

## إعدادات الأمان

### 1. حماية ملفات التكوين
```bash
# منع الوصول لملفات التكوين
chmod 600 .env
chmod 600 config/database.php
```

### 2. إعدادات Apache (.htaccess)
```apache
# منع الوصول للملفات الحساسة
<Files ".env">
    Order allow,deny
    Deny from all
</Files>

<Files "composer.json">
    Order allow,deny
    Deny from all
</Files>
```

### 3. إعدادات Nginx
```nginx
# منع الوصول للملفات الحساسة
location ~ /\.(env|git) {
    deny all;
}

location ~ /(composer\.(json|lock)|package\.json) {
    deny all;
}
```

## مراقبة النظام

### 1. سجلات الأخطاء
```bash
# مراقبة سجلات Laravel
tail -f storage/logs/laravel.log

# مراقبة سجلات الخادم
tail -f /var/log/apache2/error.log
# أو
tail -f /var/log/nginx/error.log
```

### 2. مراقبة الأداء
```bash
# مراقبة استخدام الذاكرة
free -h

# مراقبة استخدام القرص
df -h

# مراقبة العمليات
htop
```

## النسخ الاحتياطي

### 1. نسخ احتياطي لقاعدة البيانات
```bash
# MySQL
mysqldump -u username -p database_name > backup.sql

# SQLite
cp database/database.sqlite backup_$(date +%Y%m%d).sqlite
```

### 2. نسخ احتياطي للملفات
```bash
# نسخ احتياطي كامل
tar -czf backup_$(date +%Y%m%d).tar.gz /path/to/project
```

### 3. أتمتة النسخ الاحتياطي
```bash
# إضافة إلى crontab
0 2 * * * /path/to/backup_script.sh
```

## التحديثات

### 1. تحديث النظام
```bash
# تحديث التبعيات
composer update

# تشغيل المايجريشن الجديدة
php artisan migrate --force

# مسح الكاش
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. اختبار التحديث
```bash
# اختبار النظام
php artisan test

# اختبار الاتصال بقاعدة البيانات
php artisan tinker
>>> DB::connection()->getPdo();
```

## استكشاف الأخطاء

### 1. مشاكل شائعة
- **خطأ 500**: تحقق من سجلات الأخطاء
- **خطأ قاعدة البيانات**: تحقق من إعدادات .env
- **مشاكل الصلاحيات**: تحقق من صلاحيات المجلدات
- **مشاكل الذاكرة**: زيادة memory_limit في php.ini

### 2. أدوات التشخيص
```bash
# فحص صحة النظام
php artisan about

# فحص التكوين
php artisan config:show

# فحص المسارات
php artisan route:list
```

## معلومات تسليم العميل

### 1. بيانات الدخول
- **الرابط**: https://yourdomain.com/login
- **البريد الإلكتروني**: admin@yourdomain.com
- **كلمة المرور**: [كلمة مرور قوية]

### 2. معلومات الخادم
- **نوع الخادم**: [Apache/Nginx]
- **إصدار PHP**: [8.1+]
- **قاعدة البيانات**: [MySQL/SQLite]
- **شهادة SSL**: [نعم/لا]

### 3. معلومات الدعم
- **البريد الإلكتروني**: support@yourdomain.com
- **الهاتف**: [رقم الهاتف]
- **ساعات العمل**: [أوقات الدعم]

---

**ملاحظة**: تأكد من اختبار جميع الوظائف قبل تسليم النظام للعميل!


