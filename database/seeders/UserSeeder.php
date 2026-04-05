<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     User::insert([
        [
            'name'=>'ahmad',
            'email'=>'ahmad@aa.com',
            'password'=>bcrypt('123456')
        ],
        [
            'name'=>'Ali',
            'email'=>'ali@test.com',
            'password'=>bcrypt('123456')
        ],
        [
            'name'=>'maohammed',
            'email'=>'maohammed@amw.com',
            'password'=>bcrypt('123456')
        ],
    ]);
    }
}
