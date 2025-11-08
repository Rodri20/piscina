<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder {
    public function run() {
        User::updateOrCreate(
            ['email'=>'admin@piscina.local'],
            [
                'name'=>'Admin Piscina',
                'password'=>Hash::make('admin12345'),
                'role'=>'admin',
                'phone'=>null,
                'dni'=>null
            ]
        );
    }
}
