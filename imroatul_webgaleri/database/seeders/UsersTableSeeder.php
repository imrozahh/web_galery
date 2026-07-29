<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'bank_id' => '1',
                'virtual_account' => '08887654632',
                'name' => 'Saya admin',
                'profile' => '1.jpg',
                'alamat' => 'jl. Kencana wungu',
                'notelp' => '0838234832343',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin'),
                'level' => 'admin'
            ],
            // [
            //     'bank_id' => '2',
            //     'virtual_account' => '08887654632',
            //     'name' => 'Imroatul Azizah',
            //     'profile' => '1.jpg',
            //     'alamat' => 'jl. Kencana wungu',
            //     'notelp' => '08885137009',
            //     'email' => 'aimroatul179@gmail.com',
            //     'password' => Hash::make('imroatul'),
            //     'level' => 'user'
            // ]
        ]);
    }
}
