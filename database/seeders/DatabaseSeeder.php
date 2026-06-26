<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; 


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@istore.com'],
            [
                'name' => 'مدير النظام',
                'password' => Hash::make('12345678'),
                'is_admin' => true,
            ]
        );
    }
}