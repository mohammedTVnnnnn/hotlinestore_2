# دليل استخدام JWT Authentication

## نظرة عامة
تم تحديث نظام المصادقة والتفويض في التطبيق لاستخدام JWT (JSON Web Tokens) بدلاً من Laravel Sanctum.

## المكونات المحدثة

### 1. User Model
- تم تحديث `User` model لتنفيذ `JWTSubject` interface
- تم إضافة دوال `getJWTIdentifier()` و `getJWTCustomClaims()`

### 2. AuthController
تم تحديث جميع دوال المصادقة:
- `login()` - تسجيل الدخول وإرجاع JWT token
- `register()` - إنشاء حساب جديد وإرجاع JWT token
- `logout()` - تسجيل الخروج وإبطال JWT token
- `refresh()` - تجديد JWT token
- `me()` - الحصول على بيانات المستخدم الحالي
- `updateProfile()` - تحديث بيانات المستخدم
- `changePassword()` - تغيير كلمة المرور

### 3. Middleware
- `JwtMiddleware` - للتحقق من صحة JWT token
- `AdminMiddleware` - للتحقق من صلاحيات الإدارة

### 4. Routes
تم تحديث جميع routes المحمية لاستخدام `jwt.auth` middleware بدلاً من `auth:sanctum`

## كيفية الاستخدام

### تسجيل الدخول
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password123"
}
```

**الاستجابة:**
```json
{
    "success": true,
    "message": "تم تسجيل الدخول بنجاح",
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
        "id": 1,
        "name": "اسم المستخدم",
        "email": "user@example.com",
        "role": "customer",
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### إنشاء حساب جديد
```http
POST /api/auth/register
Content-Type: application/json

{
    "name": "اسم المستخدم",
    "email": "user@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "01234567890",
    "role": "customer"
}
```

### استخدام JWT Token
```http
GET /api/auth/me
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

### تجديد Token
```http
POST /api/auth/refresh
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

### تسجيل الخروج
```http
POST /api/auth/logout
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

## إعدادات JWT

### مدة انتهاء الصلاحية
- الافتراضي: 60 دقيقة
- يمكن تغييرها في `config/jwt.php`

### Custom Claims
يتم إضافة المعلومات التالية في JWT token:
- `role` - دور المستخدم
- `name` - اسم المستخدم
- `email` - البريد الإلكتروني

## الأخطاء المحتملة

### 401 Unauthorized
- `انتهت صلاحية الرمز المميز` - Token منتهي الصلاحية
- `الرمز المميز غير صالح` - Token غير صحيح
- `الرمز المميز مطلوب` - Token مفقود

### 403 Forbidden
- `تم رفض الوصول. مطلوب صلاحيات إدارية` - محاولة الوصول لصفحات إدارية بدون صلاحيات

## ملاحظات مهمة

1. **تخزين Token**: احفظ JWT token في مكان آمن (localStorage, sessionStorage, أو httpOnly cookie)

2. **إرسال Token**: أرسل Token في header `Authorization` مع prefix `Bearer`

3. **تجديد Token**: استخدم `/api/auth/refresh` لتجديد Token قبل انتهاء صلاحيته

4. **الأمان**: JWT tokens تحتوي على معلومات حساسة، تأكد من استخدام HTTPS في الإنتاج

5. **Logout**: عند تسجيل الخروج، يتم إبطال Token من جانب الخادم

## اختبار النظام

يمكنك اختبار النظام باستخدام:
- Postman
- curl
- أي أداة HTTP client أخرى

### مثال باستخدام curl:
```bash
# تسجيل الدخول
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password123"}'

# استخدام Token
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer YOUR_JWT_TOKEN_HERE"
```

