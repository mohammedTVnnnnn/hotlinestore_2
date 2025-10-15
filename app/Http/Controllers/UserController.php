<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Invoice;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * عرض لوحة تحكم المستخدم
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // إحصائيات المستخدم
        $stats = [
            'total_orders' => $user->invoices()->count(),
            'pending_orders' => $user->invoices()->where('status', 'pending')->count(),
            'completed_orders' => $user->invoices()->where('status', 'completed')->count(),
            'total_spent' => $user->invoices()->where('status', 'completed')->sum('total'),
            'cart_items' => $user->activeCart ? $user->activeCart->cartItems()->count() : 0,
        ];

        // آخر الطلبات
        $recent_orders = $user->invoices()
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        // آخر المنتجات في السلة
        $cart_items = $user->activeCart ? 
            $user->activeCart->cartItems()->with('product')->take(3)->get() : 
            collect();

        return view('user.dashboard', compact('user', 'stats', 'recent_orders', 'cart_items'));
    }

    /**
     * عرض صفحة البروفايل
     */
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    /**
     * تحديث البروفايل
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation', 'current_password'));
        }

        $user->update($request->only(['name', 'email', 'phone', 'address', 'city', 'postal_code']));

        return redirect()->back()->with('success', 'تم تحديث البيانات بنجاح');
    }

    /**
     * تغيير كلمة المرور
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation', 'current_password'));
        }

        $user = Auth::user();

        // التحقق من كلمة المرور الحالية
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة'])
                ->withInput($request->except('password', 'password_confirmation', 'current_password'));
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->back()->with('success', 'تم تغيير كلمة المرور بنجاح');
    }

    /**
     * عرض فواتير المستخدم
     */
    public function invoices(Request $request)
    {
        $user = Auth::user();
        $status = $request->get('status', 'all');
        
        $query = $user->invoices()->with('items.product');
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $invoices = $query->latest()->paginate(10);
        
        return view('user.invoices', compact('invoices', 'status'));
    }

    /**
     * عرض تفاصيل فاتورة
     */
    public function invoiceDetails($id)
    {
        $user = Auth::user();
        $invoice = $user->invoices()->with('items.product')->findOrFail($id);
        
        return view('user.invoice-details', compact('invoice'));
    }

    /**
     * عرض السلة
     */
    public function cart()
    {
        $user = Auth::user();
        $cart = $user->activeCart;
        
        if (!$cart) {
            $cart = $user->carts()->create(['status' => 'active']);
        }
        
        $cart_items = $cart->cartItems()->with('product')->get();
        $total = $cart_items->sum(function($item) {
            return $item->quantity * $item->price;
        });
        
        return view('user.cart', compact('cart_items', 'total'));
    }

    /**
     * إضافة منتج للسلة
     */
    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في التحقق من البيانات',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $cart = $user->activeCart;
        
        if (!$cart) {
            $cart = $user->carts()->create(['status' => 'active']);
        }

        $product = \App\Models\Product::findOrFail($request->product_id);
        
        // التحقق من وجود المنتج في السلة
        $existing_item = $cart->cartItems()->where('product_id', $product->id)->first();
        
        if ($existing_item) {
            $existing_item->update([
                'quantity' => $existing_item->quantity + $request->quantity
            ]);
        } else {
            $cart->cartItems()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المنتج للسلة بنجاح',
            'cart_count' => $cart->cartItems()->count()
        ]);
    }

    /**
     * تحديث كمية منتج في السلة
     */
    public function updateCartItem(Request $request, $item_id)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في التحقق من البيانات',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $cart_item = $user->activeCart->cartItems()->findOrFail($item_id);
        
        $cart_item->update(['quantity' => $request->quantity]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الكمية بنجاح'
        ]);
    }

    /**
     * حذف منتج من السلة
     */
    public function removeFromCart($item_id)
    {
        $user = Auth::user();
        $cart_item = $user->activeCart->cartItems()->findOrFail($item_id);
        $cart_item->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتج من السلة بنجاح'
        ]);
    }

    /**
     * مسح السلة بالكامل
     */
    public function clearCart()
    {
        $user = Auth::user();
        $cart = $user->activeCart;
        
        if ($cart) {
            $cart->cartItems()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم مسح السلة بنجاح'
        ]);
    }

    /**
     * عرض إعدادات الحساب
     */
    public function settings()
    {
        $user = Auth::user();
        return view('user.settings', compact('user'));
    }

    /**
     * تحديث إعدادات الحساب
     */
    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'notifications_email' => 'boolean',
            'notifications_sms' => 'boolean',
            'newsletter' => 'boolean',
            'language' => 'in:ar,en',
            'timezone' => 'string|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $settings = [
            'notifications_email' => $request->boolean('notifications_email'),
            'notifications_sms' => $request->boolean('notifications_sms'),
            'newsletter' => $request->boolean('newsletter'),
            'language' => $request->get('language', 'ar'),
            'timezone' => $request->get('timezone', 'Asia/Amman'),
        ];

        $user->update(['settings' => json_encode($settings)]);

        return redirect()->back()->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}