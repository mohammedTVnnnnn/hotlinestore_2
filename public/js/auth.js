// وظائف التوثيق (Authentication functionality)
// عند تحميل الصفحة، يتم تفعيل مستمعي الأحداث للنماذج
document.addEventListener('DOMContentLoaded', function() {
    setupAuthEventListeners();
});

// هذه الدالة تضيف مستمعي الأحداث لنموذج تسجيل الدخول ونموذج التسجيل إذا وُجدوا في الصفحة
function setupAuthEventListeners() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    // إذا كان نموذج تسجيل الدخول موجود، أضف مستمع حدث الإرسال
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    // إذا كان نموذج التسجيل موجود، أضف مستمع حدث الإرسال
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }
}

// هذه الدالة تتعامل مع عملية تسجيل الدخول عند إرسال النموذج
async function handleLogin(e) {
    e.preventDefault(); // منع السلوك الافتراضي للنموذج (إعادة تحميل الصفحة)
    
    // جمع بيانات النموذج
    const formData = new FormData(e.target);
    const loginData = {
        email: formData.get('email'),
        password: formData.get('password'),
        // التحقق إذا كان المستخدم اختار "تذكرني"
        remember: document.getElementById('rememberMe')?.checked || false
    };
    
    // تعطيل زر الإرسال وتغيير نصه أثناء المعالجة
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري تسجيل الدخول...';
    
    try {
        // إرسال بيانات الدخول إلى API
        const response = await API.login(loginData.email, loginData.password);
        
        if (response.success) {
            // إذا نجح الدخول، خزّن التوكن ومعلومات المستخدم في localStorage
            localStorage.setItem('auth_token', response.token);
            localStorage.setItem('user_info', JSON.stringify(response.user));
            
            // إعادة التوجيه للصفحة المناسبة حسب الدور أو الرابط المطلوب
            const redirectUrl = getRedirectUrl();
            window.location.href = redirectUrl;
        } else {
            // في حال فشل الدخول، عرض رسالة خطأ
            showError(response.message || 'حدث خطأ في تسجيل الدخول');
        }
    } catch (error) {
        // في حال وجود خطأ في الاتصال بالخادم
        console.error('Login error:', error);
        showError('حدث خطأ في الاتصال بالخادم');
    } finally {
        // إعادة تفعيل زر الإرسال وإرجاع النص الأصلي
        submitBtn.disabled = false;
        submitBtn.textContent = 'تسجيل الدخول';
    }
}

// هذه الدالة تتعامل مع عملية إنشاء حساب جديد عند إرسال نموذج التسجيل
async function handleRegister(e) {
    e.preventDefault(); // منع السلوك الافتراضي للنموذج
    
    // جمع بيانات النموذج
    const formData = new FormData(e.target);
    const registerData = {
        name: formData.get('name'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        company: formData.get('company'),
        password: formData.get('password'),
        confirmPassword: formData.get('confirmPassword')
    };
    
    // التحقق من تطابق كلمتي المرور
    if (registerData.password !== registerData.confirmPassword) {
        showError('كلمات المرور غير متطابقة');
        return;
    }
    
    // تعطيل زر الإرسال وتغيير نصه أثناء المعالجة
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري إنشاء الحساب...';
    
    try {
        // إرسال بيانات التسجيل إلى API
        const response = await API.register(registerData);
        
        if (response.success) {
            // إذا نجح التسجيل، عرض رسالة نجاح ثم إعادة التوجيه لصفحة الدخول بعد ثانيتين
            showSuccess('تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول');
            setTimeout(() => {
                window.location.href = 'login.html';
            }, 2000);
        } else {
            // في حال فشل التسجيل، عرض رسالة خطأ
            showError(response.message || 'حدث خطأ في إنشاء الحساب');
        }
    } catch (error) {
        // في حال وجود خطأ في الاتصال بالخادم
        console.error('Register error:', error);
        showError('حدث خطأ في الاتصال بالخادم');
    } finally {
        // إعادة تفعيل زر الإرسال وإرجاع النص الأصلي
        submitBtn.disabled = false;
        submitBtn.textContent = 'إنشاء الحساب';
    }
}

// هذه الدالة تحدد رابط إعادة التوجيه بعد تسجيل الدخول حسب الدور أو باراميتر redirect في الرابط
function getRedirectUrl() {
    const urlParams = new URLSearchParams(window.location.search);
    const redirect = urlParams.get('redirect');
    
    if (redirect) {
        return decodeURIComponent(redirect);
    }
    
    // إذا كان المستخدم أدمن، يوجهه للوحة التحكم
    const userInfo = JSON.parse(localStorage.getItem('user_info') || '{}');
    if (userInfo.role === 'admin') {
        return 'admin/dashboard.html';
    }
    
    // إذا لم يكن هناك توجيه خاص، يوجه للصفحة الرئيسية
    return 'index.html';
}

// هذه الدالة تعرض رسالة خطأ أعلى النموذج وتزيلها تلقائياً بعد 5 ثواني
function showError(message) {
    // إزالة أي رسالة خطأ سابقة
    const existingError = document.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }
    
    // إنشاء عنصر رسالة الخطأ وتنسيقه
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.cssText = `
        background: #e74c3c;
        color: white;
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 1rem;
        text-align: center;
    `;
    errorDiv.textContent = message;
    
    // إدراج رسالة الخطأ أعلى النموذج
    const form = document.querySelector('form');
    if (form) {
        form.insertBefore(errorDiv, form.firstChild);
    }
    
    // إزالة الرسالة تلقائياً بعد 5 ثواني
    setTimeout(() => {
        if (errorDiv.parentNode) {
            errorDiv.remove();
        }
    }, 5000);
}

// هذه الدالة تعرض رسالة نجاح أعلى النموذج وتزيلها تلقائياً بعد 5 ثواني
function showSuccess(message) {
    // إزالة أي رسالة نجاح سابقة
    const existingSuccess = document.querySelector('.success-message');
    if (existingSuccess) {
        existingSuccess.remove();
    }
    
    // إنشاء عنصر رسالة النجاح وتنسيقه
    const successDiv = document.createElement('div');
    successDiv.className = 'success-message';
    successDiv.style.cssText = `
        background: #27ae60;
        color: white;
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 1rem;
        text-align: center;
    `;
    successDiv.textContent = message;
    
    // إدراج رسالة النجاح أعلى النموذج
    const form = document.querySelector('form');
    if (form) {
        form.insertBefore(successDiv, form.firstChild);
    }
    
    // إزالة الرسالة تلقائياً بعد 5 ثواني
    setTimeout(() => {
        if (successDiv.parentNode) {
            successDiv.remove();
        }
    }, 5000);
}

// دالة تسجيل الخروج: تزيل بيانات المستخدم من localStorage وتعيد التوجيه لصفحة الدخول
function logout() {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user_info');
    window.location.href = 'login.html';
}

// دالة للتحقق إذا كان المستخدم مسجل الدخول (مصادق عليه)
function isAuthenticated() {
    const token = localStorage.getItem('auth_token');
    const userInfo = JSON.parse(localStorage.getItem('user_info') || '{}');
    return !!(token && userInfo.id);
}

// دالة للتحقق إذا كان المستخدم أدمن
function isAdmin() {
    const userInfo = JSON.parse(localStorage.getItem('user_info') || '{}');
    return userInfo.role === 'admin';
}

// دالة تفرض تسجيل الدخول للصفحات المحمية، إذا لم يكن المستخدم مسجل دخول يتم توجيهه لصفحة الدخول
function requireAuth() {
    if (!isAuthenticated()) {
        window.location.href = 'login.html';
        return false;
    }
    return true;
}

// دالة تفرض أن يكون المستخدم أدمن للصفحات الإدارية، إذا لم يكن كذلك يتم توجيهه للصفحة الرئيسية
function requireAdmin() {
    if (!isAuthenticated()) {
        window.location.href = 'login.html';
        return false;
    }
    if (!isAdmin()) {
        alert('ليس لديك صلاحية للوصول لهذه الصفحة');
        window.location.href = 'index.html';
        return false;
    }
    return true;
}
