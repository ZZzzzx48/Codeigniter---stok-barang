<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insert([
            'name'       => 'Admin',
            'email'      => 'admin@stok.com',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'role'       => 'admin',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->db->table('users')->insert([
            'name'       => 'Staff',
            'email'      => 'staff@stok.com',
            'password'   => password_hash('staff123', PASSWORD_DEFAULT), // Password otomatis di-hash
            'role'       => 'staff',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
