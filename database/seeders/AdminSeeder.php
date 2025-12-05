<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \App\Models\User::create([
        'name'=>'MsalemX',
        'email'=>'m@gmail.com',
        'password'=>bcrypt('123456789'),
        'role'=>'admin'
    ]);
}

}
