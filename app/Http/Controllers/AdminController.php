<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Invoice;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * لوحة تحكم الأدمن الرئيسية
     */
    public function dashboard()
    {
        // إحصائيات عامة
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Invoice::count(),
            'pending_orders' => Invoice::where('status', 'pending')->count(),
            'completed_orders' => Invoice::where('status', 'completed')->count(),
            'total_revenue' => Invoice::where('status', 'completed')->sum('total'),
            'active_carts' => Cart::where('status', 'active')->count(),
        ];

        // آخر المستخدمين المسجلين
        $recent_users = User::latest()->take(5)->get();

        // آخر الطلبات
        $recent_orders = Invoice::with('user')->latest()->take(5)->get();

        // المنتجات الأكثر مبيعاً
        $top_products = DB::table('invoice_items')
            ->join('products', 'invoice_items.product_id', '=', 'products.id')
            ->select('products.name', 'products.id', DB::raw('SUM(invoice_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        // إحصائيات المبيعات الشهرية (متوافق مع SQLite)
        $monthly_sales = Invoice::where('status', 'completed')
            ->whereRaw('strftime("%Y", created_at) = ?', [now()->year])
            ->selectRaw('strftime("%m", created_at) as month, SUM(total) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'stats', 
            'recent_users', 
            'recent_orders', 
            'top_products', 
            'monthly_sales'
        ));
    }

    /**
     * إدارة المستخدمين
     */
    public function users(Request $request)
    {
        $query = User::query();

        // فلترة حسب الدور
        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // البحث
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->withCount(['invoices', 'carts'])->paginate(15);

        return view('admin.users', compact('users'));
    }

    /**
     * تحديث دور المستخدم
     */
    public function updateUserRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:admin,manager,customer'
        ]);

        $user = User::findOrFail($id);
        $user->update(['role' => $request->role]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث دور المستخدم بنجاح'
        ]);
    }

    /**
     * تفعيل/إلغاء تفعيل المستخدم
     */
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'success' => true,
            'message' => $user->is_active ? 'تم تفعيل المستخدم' : 'تم إلغاء تفعيل المستخدم'
        ]);
    }

    /**
     * إحصائيات المبيعات
     */
    public function salesStats(Request $request)
    {
        $period = $request->get('period', 'month'); // day, week, month, year

        $query = Invoice::where('status', 'completed');

        switch ($period) {
            case 'day':
                $query->whereDate('created_at', now());
                break;
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereRaw('strftime("%m", created_at) = ?', [now()->month])
                      ->whereRaw('strftime("%Y", created_at) = ?', [now()->year]);
                break;
            case 'year':
                $query->whereRaw('strftime("%Y", created_at) = ?', [now()->year]);
                break;
        }

        $stats = [
            'total_orders' => $query->count(),
            'total_revenue' => $query->sum('total'),
            'average_order_value' => $query->avg('total'),
        ];

        return response()->json($stats);
    }

    /**
     * إحصائيات المنتجات
     */
    public function productStats()
    {
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('status', 'active')->count(),
            'inactive_products' => Product::where('status', 'inactive')->count(),
            'low_stock_products' => Product::where('stock_quantity', '<', 10)->count(),
            'out_of_stock_products' => Product::where('stock_quantity', 0)->count(),
        ];

        return response()->json($stats);
    }

    /**
     * إحصائيات المستخدمين
     */
    public function userStats()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'manager_users' => User::where('role', 'manager')->count(),
            'customer_users' => User::where('role', 'customer')->count(),
            'new_users_this_month' => User::whereRaw('strftime("%m", created_at) = ?', [now()->month])->count(),
        ];

        return response()->json($stats);
    }

    /**
     * تقرير شامل
     */
    public function report(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());

        $report = [
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
            'sales' => [
                'total_orders' => Invoice::whereRaw('created_at >= ? AND created_at <= ?', [$startDate, $endDate])->count(),
                'completed_orders' => Invoice::whereRaw('created_at >= ? AND created_at <= ?', [$startDate, $endDate])
                    ->where('status', 'completed')->count(),
                'total_revenue' => Invoice::whereRaw('created_at >= ? AND created_at <= ?', [$startDate, $endDate])
                    ->where('status', 'completed')->sum('total'),
            ],
            'users' => [
                'new_registrations' => User::whereRaw('created_at >= ? AND created_at <= ?', [$startDate, $endDate])->count(),
                'active_users' => User::where('is_active', true)->count(),
            ],
            'products' => [
                'total_products' => Product::count(),
                'top_selling' => DB::table('invoice_items')
                    ->join('products', 'invoice_items.product_id', '=', 'products.id')
                    ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
                    ->whereRaw('invoices.created_at >= ? AND invoices.created_at <= ?', [$startDate, $endDate])
                    ->where('invoices.status', 'completed')
                    ->select('products.name', DB::raw('SUM(invoice_items.quantity) as total_sold'))
                    ->groupBy('products.id', 'products.name')
                    ->orderBy('total_sold', 'desc')
                    ->take(10)
                    ->get(),
            ],
        ];

        return response()->json($report);
    }
}
