<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create {username} {password} {--admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $username = $this->argument('username');
        $password = $this->argument('password');
        $isAdmin = $this->option('admin');

        // Check if user already exists
        if (User::where('username', $username)->exists()) {
            $this->error("User with username '{$username}' already exists!");
            return 1;
        }

        // Create the user
        $user = new User();
        $user->username = $username;
        $user->name = $username;
        $user->password = Hash::make($password);
        $user->role = $isAdmin ? 'admin' : 'cashier';
        $user->save();

        $this->info("User '{$username}' created successfully!");
        $this->info("Role: " . ($isAdmin ? 'admin' : 'cashier'));
        
        return 0;
    }
}