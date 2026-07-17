# تطبيق المهام (To-Do List) — Laravel 12

تطبيق **فل-ستاك** بسيط لإدارة المهام، فيه تسجيل حساب وتسجيل دخول، وكل مستخدم بيشوف مهامه هو بس.

مبني بـ: **Laravel 12 · PHP 8.2+ · SQLite · Tailwind CSS v4 · Vite · Blade**

---

## المميزات

- تسجيل حساب جديد (Register)
- تسجيل دخول / خروج (Login / Logout) بجلسات آمنة
- كل مستخدم يشوف مهامه فقط (محمية بـ auth middleware)
- إضافة / تعديل / حذف المهام
- تعليم المهمة كـ "تمّت" وإرجاعها
- عدّاد للمهام المتبقية والمكتملة
- واجهة عربية (RTL) نضيفة
- اختبارات جاهزة (Feature + Unit)

---

## التشغيل خطوة بخطوة

### المتطلبات
- PHP نسخة 8.2 أو أحدث
- Composer
- Node.js و npm

### الخطوات

```bash
# 1) تثبيت مكتبات PHP
composer install

# 2) عمل ملف البيئة وتوليد المفتاح
cp .env.example .env
php artisan key:generate

# 3) تجهيز قاعدة بيانات SQLite
#    (لو الملف مش موجود اعمله)
touch database/database.sqlite
php artisan migrate

# 4) تثبيت مكتبات الواجهة وبناء الـ CSS/JS
npm install
npm run build

# 5) تشغيل السيرفر
php artisan serve
```

بعد كده افتح المتصفح على: **http://127.0.0.1:8000**

> نصيحة: أثناء التطوير شغّل `npm run dev` في تيرمينال منفصل عشان تشوف تعديلات الـ Tailwind فوراً.

### أسرع طريقة (سكربت جاهز)

في `composer.json` فيه سكربت `setup` بيعمل كل الخطوات مرة واحدة:

```bash
composer install
composer setup
```

---

## بيانات دخول تجريبية

لو شغّلت الـ seeder:

```bash
php artisan db:seed
```

هيتعمل يوزر تجريبي جاهز:

- **البريد:** `test@example.com`
- **كلمة المرور:** `password`

---

## تشغيل الاختبارات

```bash
php artisan test
```

الاختبارات بتغطي: تحميل صفحات الدخول/التسجيل، إنشاء حساب، تسجيل الدخول (صح وغلط)،
حماية الصفحات من الزوار، وإضافة/تعديل/حذف المهام، والتأكد إن كل يوزر مبيوصلش لمهام غيره.

---

## هيكل المشروع (أهم الملفات)

```
app/
├── Http/Controllers/
│   ├── Auth/RegisteredUserController.php     ← تسجيل حساب
│   ├── Auth/AuthenticatedSessionController.php ← دخول/خروج
│   └── TaskController.php                    ← إدارة المهام (CRUD)
├── Models/
│   ├── User.php                             ← موديل المستخدم
│   └── Task.php                             ← موديل المهمة
database/migrations/                          ← جداول قاعدة البيانات
routes/web.php                                ← كل الروابط
resources/views/
├── components/app-layout.blade.php          ← قالب الصفحات الداخلية
├── components/guest-layout.blade.php        ← قالب صفحات الدخول
├── auth/login.blade.php                     ← صفحة الدخول
├── auth/register.blade.php                  ← صفحة التسجيل
└── tasks/index.blade.php                    ← صفحة المهام
resources/css/app.css                         ← تنسيقات Tailwind
tests/                                        ← الاختبارات
```

---

## إزاي التطبيق شغّال (باختصار)

1. اليوزر بيسجّل → `RegisteredUserController` بيحفظه ويعمله hash للباسورد ويسجّل دخوله.
2. عند الدخول → `AuthenticatedSessionController` بيتأكد من البيانات ويفتح جلسة.
3. صفحات المهام محمية بـ `auth` middleware — الزائر بيتحوّل لصفحة الدخول.
4. `TaskController` بيتعامل مع المهام، وكل عملية بتتأكد إن المهمة تخص اليوزر الحالي.
5. الواجهة كلها Blade + Tailwind، والبيانات في SQLite.

بالهنا والشفا 🎉
