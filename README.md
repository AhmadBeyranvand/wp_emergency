# 🛠️ WordPress Emergency User Manager

[![License](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb3.svg?logo=php)
![WordPress](https://img.shields.io/badge/WordPress-5%2B-21759b.svg?logo=wordpress)
![Security](https://img.shields.io/badge/Security-⚠️_High_Risk-red.svg)

**FA | فارسی** | [EN | English](#en--english)

---

## 🇮🇷 فارسی

این اسکریپت PHP یک ابزار اضطراری برای مدیریت کاربران وردپرس است.  
اگر دسترسی به پنل مدیریت وردپرس (wp-admin) را از دست داده‌اید، با این فایل می‌توانید:

- 👥 مشاهده لیست کاربران سایت  
- 🔑 ریست کردن رمز عبور کاربر به مقدار پیش‌فرض (`123456789`)  
- 🛡️ تغییر نقش کاربر (Subscriber, Author, Editor, Administrator و ...)  

### ⚠️ هشدار امنیتی

- این فایل بسیار حساس است، پس فقط در شرایط اضطراری استفاده کنید.  
- بعد از استفاده **حتماً فایل را از روی سرور حذف کنید**.  
- در صورت امکان، آن را با یک رمز اضافی یا دسترسی IP محدود محافظت کنید.  

### 🚀 نحوه استفاده

1. فایل `wp-emergency.php` را در روت وردپرس (کنار `wp-config.php`) آپلود کنید.  
2. در مرورگر آدرس آن را باز کنید، مثال:  
3. لیست کاربران را مشاهده کنید.  
4. روی دکمه "ریست به 123456789" کلیک کنید تا رمز عبور کاربر تغییر کند.  
5. از فرم تغییر نقش برای تغییر role کاربر استفاده کنید.  
6. پس از اتمام کار، فایل را حذف کنید.  

---

## 📸 اسکرین‌شات

![screenshot](screenshot.png)

---

## EN | English

This PHP script is an **emergency tool for WordPress user management**.  
If you lose access to the WordPress admin panel, you can use this file to:

- 👥 View the list of site users  
- 🔑 Reset any user's password to a default value (`123456789`)  
- 🛡️ Change user roles (Subscriber, Author, Editor, Administrator, etc.)  

### ⚠️ Security Warning

- This file is **very sensitive**, use it only in emergency situations.  
- After use, **delete it immediately from your server**.  
- If possible, protect it with an additional password or restrict access by IP.  

### 🚀 How to Use

1. Upload `wp-emergency.php` to the WordPress root directory (next to `wp-config.php`).  
2. Open it in your browser, for example:  
[https://example.com/wp-emergency.php][https://example.com/wp-emergency.php]
3. View the list of users.  
4. Click "Reset to 123456789" to reset a user's password.  
5. Use the role change form to assign a new role.  
6. Delete the file once you are done.  

---

## 📸 Screenshot

(Replace this with your screenshot)

![screenshot](screenshot.png)

---

## 📜 License

This project is licensed under the **MIT License** – see the [LICENSE](LICENSE) file for details.


[https://example.com/wp-emergency.php]: https://example.com/wp-emergency.php