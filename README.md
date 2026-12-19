# Agile Quality Project - Secure Login System

## فكرة المشروع
مشروع يوضح الفرق بين كود تسجيل دخول ضعيف وكود آمن، باستخدام مبادئ الجودة والأجايل.

## الملفات
- `login-before.php` : الكود القديم قبل الإصلاح - فيه ثغرات SQL Injection و XSS وتخزين كلمة السر بدون تشفير
- `login.php` : الكود الجديد بعد الإصلاح - يستخدم Prepared Statement و password_verify و htmlspecialchars
- `tests/LoginTest.php` : اختبارات PHPUnit للتأكد من منع الهجمات
- `.github/workflows/test.yml` : تشغيل الاختبارات تلقائياً عند كل Push

## الثغرات التي تم إصلاحها
1. **SQL Injection:** تم استبدال الاستعلام المباشر بـ Prepared Statement
2. **XSS:** تم استخدام htmlspecialchars لعرض اسم المستخدم
3. **تخزين كلمة السر:** تم استخدام password_verify بدل المقارنة المباشرة
4. **التحقق من المدخلات:** تم رفض كلمة السر الفارغة

## كيف تشغل الاختبارات
```bash
vendor/bin/phpunit tests
