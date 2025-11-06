# راه‌اندازی WebSocket Server برای چت روم

## نصب Dependencies

برای استفاده از WebSocket، باید Ratchet را نصب کنید:

### روش 1: استفاده از Composer (پیشنهادی)

```bash
cd C:\xampp\htdocs\devsj
composer install
```

اگر Composer نصب نیست، از [این لینک](https://getcomposer.org/download/) نصب کنید.

### روش 2: نصب دستی Ratchet

1. پوشه `vendor` را در روت پروژه ایجاد کنید
2. Ratchet را از [GitHub](https://github.com/ratchetphp/Ratchet) دانلود کنید
3. در پوشه `vendor` قرار دهید

## راه‌اندازی WebSocket Server

### روش 1: استفاده از Command Prompt

```bash
cd C:\xampp\htdocs\devsj
php websocket_server.php
```

### روش 2: استفاده از XAMPP (Windows)

1. فایل `start_websocket.bat` را ایجاد کنید (در روت پروژه)
2. محتوای زیر را در آن قرار دهید:

```batch
@echo off
cd C:\xampp\htdocs\devsj
php websocket_server.php
pause
```

3. روی فایل دوبار کلیک کنید

### روش 3: اجرا به صورت Background Service

برای اجرای دائمی، می‌توانید از `nssm` (Non-Sucking Service Manager) استفاده کنید یا از Task Scheduler Windows.

## تست WebSocket

بعد از راه‌اندازی سرور، باید پیام زیر را ببینید:
```
WebSocket server started on port 8080
Press Ctrl+C to stop the server
```

## نکات مهم

1. **Port 8080**: مطمئن شوید که پورت 8080 آزاد است
2. **Firewall**: اگر فایروال فعال است، پورت 8080 را باز کنید
3. **Background Running**: سرور باید همیشه در حال اجرا باشد
4. **Fallback**: اگر WebSocket در دسترس نباشد، سیستم به صورت خودکار به polling سقوط می‌کند

## عیب‌یابی

### مشکل: "Connection refused"
- مطمئن شوید WebSocket server در حال اجرا است
- پورت 8080 را بررسی کنید

### مشکل: "Composer not found"
- Composer را نصب کنید یا از نصب دستی استفاده کنید

### مشکل: "Class not found"
- مطمئن شوید `composer install` را اجرا کرده‌اید

