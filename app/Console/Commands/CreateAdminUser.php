<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--name=Admin} {--email=admin@hotline.com} {--password=admin123}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'إنشاء مستخدم إداري جديد';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->option('name');
        $email = $this->option('email');
        $password = $this->option('password');

        // التحقق من وجود المستخدم
        if (User::where('email', $email)->exists()) {
            $this->error('المستخدم موجود بالفعل!');
            return;
        }

        // إنشاء المستخدم الإداري
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'phone' => '01234567890'
        ]);

        $this->info("تم إنشاء المستخدم الإداري بنجاح!");
        $this->line("الاسم: {$user->name}");
        $this->line("البريد الإلكتروني: {$user->email}");
        $this->line("كلمة المرور: {$password}");
        $this->line("الدور: {$user->role}");
        $this->line("");
        $this->warn("يمكنك الآن تسجيل الدخول باستخدام هذه البيانات");
    }
}
