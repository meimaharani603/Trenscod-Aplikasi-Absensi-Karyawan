<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = [
            [
                'name'     => 'Adminmei',
                'email'    => 'adminmei@gmail.com',
                'password' => Hash::make('admin123'),
                'role_id'  => 1,
                'tanggal_lahir' => '22/02/1998',
                'jenis_kelamin' => 'laki-laki',
                'alamat' => 'Jl. Semolowaru Elok gg 5 no 213, Surabaya',
                'jabatan' => 'Admin',
                'no_telp' => '+62 832-8519-595',
                // 'role_id'  => 2
            ],
            [
                'name'     => 'Hani Ramdan Putra',
                'email'    => 'hani@gmail.com',
                'password' => Hash::make('12345678'),
                'tanggal_lahir' => '22/02/1998',
                'jenis_kelamin' => 'laki-laki',
                'alamat' => 'Jl. Semolowaru Elok gg 5 no 213, Surabaya',
                'jabatan' => 'Admin',
                'no_telp' => '+62 832-8519-595',
                'role_id'  => 2
            ],
        
        ];

        User::insert($datas);
    }
}
