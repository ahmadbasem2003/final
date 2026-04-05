<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categorie::insert([
        ['name'=>'Work','color'=>'red'],
        ['name'=>'Study','color'=>'blue'],
        ['name'=>'Personal','color'=>'green'],
        ['name'=>'Shopping','color'=>'yellow'],
        ['name'=>'Health','color'=>'purple'],
    ]);
    }
}
