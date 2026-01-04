<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admins;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
            "name"=> "admins",
            "email"=> "admins@gmail.com",
            "password"=> bcrypt("12345678"),
            ],
        ];
        Admins::insert($data);//data dimasukan ke dalam model Admins
    }
}
