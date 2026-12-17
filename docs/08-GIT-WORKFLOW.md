# كيف نشتغل بالريبو

## شو بيدخل الريبو وشو لا
| ✅ بيدخل | ❌ ما بيدخل |
|---|---|
| ثيم MAVE (`theme/`) | ووردبريس نفسه (core) |
| الخطة والتوثيق (`docs/`) | الصور المرفوعة (`uploads`) |
| ملف المنتجات CSV (بدون أسعار سرية) | قاعدة البيانات |
| إضافات صغيرة بنكتبها نحن | `wp-config.php` وأي كلمة سر أو مفتاح |
| | ملفات النسخ الاحتياطي (`.wpress`، `.sql`) |

ملف `.gitignore` بيمنع الأشياء الممنوعة تلقائياً.

## الفروع (Branches)
- `main`: النسخة الجاهزة والمستقرة، **ما نشتغل عليها مباشرة**
- لكل شغلة فرع لحالها: `feature/hero-section`، `fix/mobile-menu`، `docs/testing-plan`
- لما الشغلة تخلص ← **Pull Request** لـ `main` ← المينتور بيراجع ← Merge

## Milestones (مرحلة = Milestone)
`M0 تجهيز` · `M1 المتجر على الجهاز` · `M2 الواجهة` · `M3 المحتوى` · `M4 الاختبار` · `M5 استضافة ودومين` · `M6 النقل` · `M7 الإطلاق`

## Issues
كل مهمة أو مشكلة = Issue، إلها:
- عنوان واضح: "الهيرو مش متجاوب على 360px"
- **Labels:** `feature` · `bug` · `content` · `design` · `priority: critical` · `priority: high`
- Milestone
- للمشاكل: خطوات التكرار + screenshot

## Project Board
لوحة على GitHub Projects بأعمدة: **To do ← In progress ← Review ← Done**

## رسائل الـ Commit
قصيرة وواضحة بالإنجليزي:
```
feat: add hero pattern
fix: mobile menu not closing
docs: update shipping prices
```

## الإصدارات (Tags)
- `v0.1.0` بعد المرحلة 2 (الواجهة)
- `v1.0.0` يوم الإطلاق
- بعدها: `v1.0.1` تصليحات، `v1.1.0` ميزات جديدة

## لاحقاً (اختياري): رفع الثيم أوتوماتيك
لما ندمج بـ `main`، GitHub Actions بيرفع مجلد الثيم للسيرفر عن طريق SSH.
بيحتاج مفاتيح SSH محفوظة كـ **GitHub Secrets** (مش بالكود). بنعمله بعد الإطلاق إذا احتجناه.
