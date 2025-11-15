<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name'=>'Mohamed Admin',
            'email'=>'mohamed@example.com',
            'password' => bcrypt('12345678'),
            'role'=>'admin'
        ]);
    }
}
