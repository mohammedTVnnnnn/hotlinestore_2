<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Support\Facades\DB;

class CleanDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clean-database-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'مسح جميع البيانات من قاعدة البيانات ما عدا حساب أدمن واحد';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('بدء عملية مسح قاعدة البيانات...');
        
        // تأكيد من المستخدم
        if (!$this->confirm('هل أنت متأكد من مسح جميع البيانات؟ هذا الإجراء لا يمكن التراجع عنه!')) {
            $this->info('تم إلغاء العملية.');
            return;
        }
        
        try {
            DB::beginTransaction();
            
            // مسح جميع البيانات
            $this->info('مسح البيانات...');
            
            // مسح الفواتير والعناصر
            InvoiceItem::truncate();
            Invoice::truncate();
            
            // مسح السلات والعناصر
            CartItem::truncate();
            Cart::truncate();
            
            // مسح المنتجات
            Product::truncate();
            
            // مسح الأقسام
            Category::truncate();
            
            // مسح جميع المستخدمين
            User::truncate();
            
            // إنشاء حساب أدمن واحد
            $this->info('إنشاء حساب أدمن جديد...');
            User::create([
                'name' => 'مدير النظام',
                'email' => 'admin@hotline.com',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]);
            
            DB::commit();
            
            $this->info('✅ تم مسح قاعدة البيانات بنجاح!');
            $this->info('تم إنشاء حساب أدمن جديد:');
            $this->info('البريد الإلكتروني: admin@hotline.com');
            $this->info('كلمة المرور: admin123');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('حدث خطأ أثناء مسح قاعدة البيانات: ' . $e->getMessage());
        }
    }
}
