<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // শুধু ডেমোর জন্য, আসল সার্ভারে এই একাউন্ট কখনো বানানো হবে না
        if (app()->isProduction()) {
            return;
        }

        $this->makeUser('Demo Admin', 'admin@example.com', '01700000001', 'admin');
        $this->makeUser('Demo Customer', 'customer@example.com', '01700000002', 'customer');
    }

    private function makeUser($name, $email, $phone, $role)
    {
        $user = User::where('email', $email)->first() ?? new User();

        $user->name = $name;
        $user->email = $email;
        $user->phone = $phone;
        $user->role = $role;
        $user->password = Hash::make('password');
        $user->save();
    }
}
