<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:login';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test login functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing login functionality...');
        
        // Check if admin user exists
        $adminUser = User::where('email', 'admin@example.com')->first();
        
        if (!$adminUser) {
            $this->error('Admin user does not exist!');
            $this->info('Creating admin user...');
            
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]);
            
            $this->info('Admin user created successfully!');
            $adminUser = User::where('email', 'admin@example.com')->first();
        } else {
            $this->info('Admin user exists!');
        }
        
        // Test authentication
        if (Hash::check('password123', $adminUser->password)) {
            $this->info('Password is correct!');
        } else {
            $this->error('Password is incorrect!');
        }
        
        $this->info('Admin user details:');
        $this->info('Name: ' . $adminUser->name);
        $this->info('Email: ' . $adminUser->email);
        $this->info('Is Admin: ' . ($adminUser->is_admin ? 'Yes' : 'No'));
        
        return 0;
    }
}
