# DevsJ - Portfolio & User Dashboard Website

یک وب‌سایت مدرن و حرفه‌ای با معماری MVVM برای نمایش Portfolio شخصی و مدیریت کاربران.

## ✨ ویژگی‌ها

- 🎨 طراحی مدرن با افکت‌های نئونی (Neon Pulse Theme)
- 🏗️ معماری MVVM (Model-View-ViewModel)
- 🔐 سیستم احراز هویت امن با CSRF Protection
- 📱 طراحی Responsive برای موبایل و دسکتاپ
- ⚡ استفاده از PDO برای امنیت بیشتر
- 🎭 انیمیشن‌های نرم و جذاب
- 💬 چت روم Real-time با WebSocket (Ratchet)
- 👥 نمایش کاربران آنلاین
- 📊 داشبورد کاربری کامل

## 🚀 نصب و راه‌اندازی

### پیش‌نیازها

- PHP 7.4 یا بالاتر (پیشنهاد: PHP 8.0+)
- MySQL 5.7 یا بالاتر (یا MariaDB 10.3+)
- Apache/Nginx با mod_rewrite
- Composer (برای نصب Dependencies)
- Extension‌های PHP: mysql, mbstring, xml, curl, zip, gd, bcmath, sockets

### مراحل نصب

1. **کلون یا دانلود پروژه**
   ```bash
   git clone https://github.com/samhd913/devsj.git
   cd devsj
   ```

2. **تنظیمات دیتابیس**
   - فایل `config.php` را باز کنید
   - اطلاعات دیتابیس را تنظیم کنید:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'devsj_db');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     ```

3. **ایجاد دیتابیس**
   - فایل `database/schema.sql` را در MySQL اجرا کنید:
     ```bash
     mysql -u root -p < database/schema.sql
     ```
   - یا از phpMyAdmin استفاده کنید

4. **نصب Dependencies با Composer**
   ```bash
   composer install
   ```

5. **تنظیم مسیر سایت**
   - فایل `config.php.example` را کپی کنید و به `config.php` تغییر نام دهید
   - یا فایل `config.php` را ایجاد کنید و تنظیمات را وارد کنید:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'devsj_db');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     define('SITE_URL', 'http://localhost/devsj');
     ```

6. **راه‌اندازی WebSocket Server (اختیاری - برای چت روم)**
   ```bash
   php websocket_server.php
   ```
   یا از طریق systemd service (برای Production)

## 📁 ساختار پروژه

```
devsj/
├── assets/
│   ├── css/
│   │   └── style.css          # استایل‌های نئونی
│   ├── js/
│   │   ├── main.js            # اسکریپت‌های اصلی
│   │   └── auth-validation.js # اعتبارسنجی فرم‌ها
│   └── images/                # تصاویر
├── models/
│   ├── Database.php           # اتصال دیتابیس
│   ├── UserModel.php          # مدل کاربران
│   └── ProjectModel.php       # مدل پروژه‌ها
├── views/
│   ├── header.php             # هدر مشترک
│   └── footer.php             # فوتر مشترک
├── viewmodels/
│   ├── AuthViewModel.php      # ViewModel احراز هویت
│   └── DashboardViewModel.php # ViewModel داشبورد
├── database/
│   ├── schema.sql             # ساختار دیتابیس
│   ├── chat_migration.sql     # جداول چت
│   └── users_online_migration.sql  # جداول کاربران آنلاین
├── config.php                 # تنظیمات (باید ایجاد شود)
├── websocket_server.php       # سرور WebSocket
├── index.php                  # صفحه اصلی
├── login.php                  # صفحه ورود
├── register.php               # صفحه ثبت‌نام
├── dashboard.php              # داشبورد کاربر
└── logout.php                 # خروج از سیستم
```

## 🎨 پالت رنگی

- **Primary**: #6C63FF (بنفش نئونی)
- **Secondary**: #00FFC6 (فیروزه‌ای روشن)
- **Accent**: #FF0080 (صورتی نئونی)
- **Background**: #0B0C10 (مشکی مات)
- **Text**: #E6E6E6 (سفید ملایم)

## 🔒 امنیت

- ✅ استفاده از PDO Prepared Statements
- ✅ CSRF Token Protection
- ✅ Password Hashing با password_hash()
- ✅ Session Security (HttpOnly, Strict Mode)
- ✅ Input Validation (Client & Server Side)
- ✅ XSS Protection با htmlspecialchars()

## 📝 استفاده

### ثبت‌نام کاربر جدید

1. به صفحه `register.php` بروید
2. فرم را با اطلاعات معتبر پر کنید
3. پس از ثبت‌نام، وارد حساب کاربری شوید

### ورود به سیستم

1. به صفحه `login.php` بروید
2. ایمیل و رمز عبور را وارد کنید
3. پس از ورود، به داشبورد منتقل می‌شوید

### مدیریت پروژه‌ها

پروژه‌ها از طریق دیتابیس مدیریت می‌شوند. می‌توانید:
- از طریق phpMyAdmin پروژه جدید اضافه کنید
- یا یک پنل مدیریت برای اضافه کردن پروژه ایجاد کنید

## 🛠️ توسعه و سفارشی‌سازی

### افزودن پروژه جدید

در دیتابیس، جدول `projects` را باز کنید و رکورد جدید اضافه کنید:

```sql
INSERT INTO projects (title, description, technologies, github_url, demo_url, is_featured) 
VALUES ('عنوان پروژه', 'توضیحات', 'PHP, MySQL', 'https://github.com/...', 'https://demo.com', 1);
```

### تغییر رنگ‌ها

در فایل `assets/css/style.css`، متغیرهای CSS را تغییر دهید:

```css
:root {
    --color-primary: #6C63FF;
    --color-secondary: #00FFC6;
    /* ... */
}
```

### افزودن مهارت جدید

در فایل `index.php`، آرایه `$skills` را ویرایش کنید.

## 📄 لایسنس

این پروژه برای استفاده شخصی و آموزشی ایجاد شده است.

## 📚 مستندات

- [راهنمای استقرار روی VPS Debian](DEPLOYMENT_GUIDE.txt)
- [راهنمای استقرار با aaPanel](AAPANEL_DEPLOYMENT_GUIDE.txt)
- [راهنمای WebSocket](README_WEBSOCKET.md)

## 🔗 لینک‌ها

- Repository: https://github.com/samhd913/devsj
- Issues: https://github.com/samhd913/devsj/issues

## 👨‍💻 نویسنده

**DevsJ**
- GitHub: [@samhd913](https://github.com/samhd913)

---

ساخته شده با ❤️ و تکنولوژی‌های مدرن

