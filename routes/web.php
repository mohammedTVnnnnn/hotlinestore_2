<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// الصفحة الرئيسية
Route::get('/', function () {
    $categories = \App\Models\Category::where('status', 'active')->take(6)->get();
    return view('guest-home', compact('categories'));
})->name('home');

// صفحات المنتجات
Route::get('/products', function () {
    $categories = \App\Models\Category::where('status', 'active')->get();
    return view('products', compact('categories'));
})->name('products');

Route::get('/product-details/{id}', function ($id) {
    $product = \App\Models\Product::where('id', $id)->where('status', 'active')->firstOrFail();
    $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->where('status', 'active')
        ->take(4)
        ->get();
    return view('product-details', compact('product', 'relatedProducts'));
})->name('product-details');

// صفحات الفئات
Route::get('/categories', function () {
    return view('categories');
})->name('categories');

Route::get('/category/{slug}', function ($slug) {
    $category = \App\Models\Category::where('slug', $slug)->where('status', 'active')->firstOrFail();
    $products = $category->products()->where('status', 'active')->paginate(12);
    return view('category-products', compact('category', 'products'));
})->name('category');

// صفحات المستخدمين
Route::get('/login', function () {
    return view('login');
})->name('login');

// Route to refresh CSRF token
Route::get('/csrf-token', function () {
    return response()->json(['csrf_token' => csrf_token()]);
});

Route::post('/login', [App\Http\Controllers\AuthController::class, 'loginWeb'])->name('login.post');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [App\Http\Controllers\AuthController::class, 'registerWeb'])->name('register.post');

Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logoutWeb'])->name('logout');

Route::middleware('auth')->group(function () {
    // لوحة تحكم المستخدم
    Route::get('/dashboard', [App\Http\Controllers\UserController::class, 'dashboard'])->name('user.dashboard');
    
    // البروفايل
    Route::get('/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('user.profile');
    Route::post('/profile', [App\Http\Controllers\UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/password/change', [App\Http\Controllers\UserController::class, 'changePassword'])->name('user.password.change');
    
    // الفواتير
    Route::get('/invoices', [App\Http\Controllers\UserController::class, 'invoices'])->name('user.invoices');
    Route::get('/invoices/{id}', [App\Http\Controllers\UserController::class, 'invoiceDetails'])->name('user.invoice.details');
    
    // السلة
    Route::get('/cart', [App\Http\Controllers\UserController::class, 'cart'])->name('user.cart');
    Route::post('/cart/add', [App\Http\Controllers\UserController::class, 'addToCart'])->name('user.cart.add');
    Route::post('/cart/update/{id}', [App\Http\Controllers\UserController::class, 'updateCartItem'])->name('user.cart.update');
    Route::delete('/cart/remove/{id}', [App\Http\Controllers\UserController::class, 'removeFromCart'])->name('user.cart.remove');
    Route::delete('/cart/clear', [App\Http\Controllers\UserController::class, 'clearCart'])->name('user.cart.clear');
    
    // الإعدادات
    Route::get('/settings', [App\Http\Controllers\UserController::class, 'settings'])->name('user.settings');
    Route::post('/settings', [App\Http\Controllers\UserController::class, 'updateSettings'])->name('user.settings.update');
    
    // مسارات متوافقة مع النظام القديم
    Route::get('/profile-old', function () {
        return view('profile');
    })->name('profile');
    
    Route::get('/invoices-old', function () {
        return view('invoices');
    })->name('invoices');
});

// صفحات السلة والدفع (تم نقلها إلى user routes)

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

// صفحات الإدارة
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // لوحة تحكم الأدمن
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // إدارة المستخدمين
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('admin.users');
    Route::post('/users/{id}/change-role', [App\Http\Controllers\AdminController::class, 'updateUserRole'])->name('admin.users.change-role');
    Route::post('/users/{id}/toggle-status', [App\Http\Controllers\AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle-status');
    
    // إحصائيات
    Route::get('/stats/sales', [App\Http\Controllers\AdminController::class, 'salesStats'])->name('admin.stats.sales');
    Route::get('/stats/products', [App\Http\Controllers\AdminController::class, 'productStats'])->name('admin.stats.products');
    Route::get('/stats/users', [App\Http\Controllers\AdminController::class, 'userStats'])->name('admin.stats.users');
    Route::get('/report', [App\Http\Controllers\AdminController::class, 'report'])->name('admin.report');
    
    // صفحات أخرى (للمستقبل)
    Route::get('/products', function () {
        return view('admin.products');
    })->name('admin.products');
    
    Route::get('/categories', function () {
        return view('admin.categories');
    })->name('admin.categories');
    
    Route::get('/invoices', function () {
        return view('admin.invoices');
    })->name('admin.invoices');
    
    // Admin API Routes for Web Interface
    Route::prefix('api')->group(function () {
        // Products
        Route::get('/products', [App\Http\Controllers\ProductController::class, 'index']);
        Route::post('/products', [App\Http\Controllers\ProductController::class, 'store']);
        Route::get('/products/{id}', [App\Http\Controllers\ProductController::class, 'show']);
        Route::put('/products/{id}', [App\Http\Controllers\ProductController::class, 'update']);
        Route::delete('/products/{id}', [App\Http\Controllers\ProductController::class, 'destroy']);
        
        // Categories
        Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index']);
        Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'store']);
        Route::get('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'show']);
        Route::put('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'destroy']);
    });
});