<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::create([
            'nama' => 'Andi Wijaya',
            'email' => 'andi@gmail.com',
            'alamat' => 'Subang, Jawa Barat'
        ]);

        Member::create([
            'nama' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'alamat' => 'Bandung, Jawa Barat'
        ]);
        
        Member::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@yahoo.com',
            'alamat' => 'Jakarta Selatan'
        ]);
    }
}