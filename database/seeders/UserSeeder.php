<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'Admin Test',
            'email' => 'admin@test.com',
            'password' =>Hash::make('admin123'),
        ]);
    
    //Creer plusieurs utilsateurs d'un coup
    User::insert([
        [
            'name'     =>'khadija',
            'email'    =>'khadija@test.com',
            'password' => Hash::make('passer123'),
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'  => 'adama MBALLO',
            'email' => 'adama@test.com',
            'password' => Hash::make('adama123'),
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}
}