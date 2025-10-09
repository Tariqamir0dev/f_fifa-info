# معلومات قاعدة البيانات - عطارة فيفا

## نوع قاعدة البيانات

المشروع حالياً يستخدم **SQLite** كقاعدة بيانات.

---

## 📍 موقع قاعدة البيانات

```
المسار الكامل:
C:\xampp\htdocs\fifa-v2-main\fifa-v2-main\database\database.sqlite

المسار النسبي:
database/database.sqlite
```

---

## 🔑 بيانات الاتصال

### SQLite (الحالي)
```env
DB_CONNECTION=sqlite
DB_DATABASE=C:\xampp\htdocs\fifa-v2-main\fifa-v2-main\database\database.sqlite
```

**ملاحظة:** SQLite هي قاعدة بيانات ملف واحد، **لا تحتاج اسم مستخدم أو كلمة مرور**.

---

## 🔄 التحويل إلى MySQL (إذا أردت)

### 1. إنشاء قاعدة بيانات في phpMyAdmin

```sql
CREATE DATABASE fifa_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. تحديث ملف `.env`

قم بإنشاء ملف `.env` في المجلد الرئيسي:

```env
APP_NAME="عطارة فيفا"
APP_ENV=local
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fifa_db
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

### بيانات MySQL الافتراضية في XAMPP:

```
المضيف (Host): 127.0.0.1 أو localhost
المنفذ (Port): 3306
اسم المستخدم (Username): root
كلمة المرور (Password): (فارغة - لا كلمة مرور)
اسم القاعدة (Database): fifa_db (أو أي اسم تختاره)
```

### 3. تشغيل Migrations

```bash
php artisan migrate:fresh --seed
```

---

## 🗄️ الوضع الحالي (SQLite)

### المميزات:
- ✅ سهل الاستخدام (ملف واحد)
- ✅ لا يحتاج إعدادات
- ✅ سريع للتطوير
- ✅ لا يحتاج خادم منفصل

### العيوب:
- ❌ غير مناسب للمواقع الكبيرة جداً
- ❌ لا concurrent writes كثيرة
- ❌ أقل مرونة من MySQL

### متى تستخدم MySQL:
- إذا كانت الزيارات > 10,000/يوم
- إذا كانت هناك عمليات كتابة متزامنة كثيرة
- إذا كنت تريد إدارة أسهل عبر phpMyAdmin
- للإنتاج (Production)

---

## 🔐 بيانات تسجيل الدخول للنظام

### لوحة التحكم (Admin Panel):
```
الإيميل: tariqhasanamir@gmail.com
كلمة المرور: Aa112233
```

### قاعدة البيانات (SQLite الحالي):
```
لا يوجد - SQLite لا يحتاج بيانات دخول
الملف مباشرة: database/database.sqlite
```

### قاعدة البيانات (MySQL - إذا تم التحويل):
```
Username: root
Password: (فارغة)
Host: localhost أو 127.0.0.1
Port: 3306
Database: fifa_db (أو اسمك المختار)
```

---

## 📊 إدارة قاعدة البيانات

### SQLite (الحالي):

#### عبر DB Browser for SQLite:
1. تحميل البرنامج: https://sqlitebrowser.org/
2. فتح الملف: `database/database.sqlite`
3. تصفح الجداول والبيانات

#### عبر Terminal:
```bash
sqlite3 database/database.sqlite
sqlite> SELECT * FROM users;
sqlite> .exit
```

### MySQL (إذا تم التحويل):

#### عبر phpMyAdmin:
```
URL: http://localhost/phpmyadmin
Username: root
Password: (فارغة)
```

#### عبر Terminal:
```bash
mysql -u root -p
# اضغط Enter (لا كلمة مرور)
mysql> USE fifa_db;
mysql> SELECT * FROM users;
mysql> EXIT;
```

---

## 🔧 أوامر مفيدة

### التحقق من الاتصال:
```bash
php artisan db:show
```

### عرض الجداول:
```bash
php artisan db:table visits
```

### Backup قاعدة البيانات (SQLite):
```bash
# نسخ الملف ببساطة
copy database\database.sqlite database\backup_database.sqlite
```

### Backup قاعدة البيانات (MySQL):
```bash
mysqldump -u root fifa_db > backup.sql
```

---

## 📝 الخلاصة

### الوضع الحالي:
- **النوع:** SQLite
- **الموقع:** `database/database.sqlite`
- **Username:** غير مطلوب
- **Password:** غير مطلوب

### للوصول إلى البيانات:
1. استخدم DB Browser for SQLite
2. أو phpMyAdmin إذا حولت إلى MySQL
3. أو Laravel Tinker: `php artisan tinker`

### بيانات تسجيل الدخول للوحة التحكم:
```
الإيميل: tariqhasanamir@gmail.com
كلمة المرور: Aa112233
```

هذه هي جميع المعلومات المتعلقة بقاعدة البيانات! 🎯

