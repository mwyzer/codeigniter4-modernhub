<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class UsersSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        $this->db->table('users')->insert([
            'username'   => 'admin',
            'email'      => 'admin@modernhub.dev',
            'password'   => password_hash('admin123', PASSWORD_BCRYPT),
            'full_name'  => 'System Administrator',
            'role'       => 'admin',
            'is_active'  => 1,
            'created_at' => Time::now()->toDateTimeString(),
            'updated_at' => Time::now()->toDateTimeString(),
        ]);

        // Create manager user
        $this->db->table('users')->insert([
            'username'   => 'manager',
            'email'      => 'manager@modernhub.dev',
            'password'   => password_hash('manager123', PASSWORD_BCRYPT),
            'full_name'  => 'Project Manager',
            'role'       => 'manager',
            'is_active'  => 1,
            'created_at' => Time::now()->toDateTimeString(),
            'updated_at' => Time::now()->toDateTimeString(),
        ]);

        // Create member user
        $this->db->table('users')->insert([
            'username'   => 'member',
            'email'      => 'member@modernhub.dev',
            'password'   => password_hash('member123', PASSWORD_BCRYPT),
            'full_name'  => 'Team Member',
            'role'       => 'member',
            'is_active'  => 1,
            'created_at' => Time::now()->toDateTimeString(),
            'updated_at' => Time::now()->toDateTimeString(),
        ]);
    }
}
