<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Society Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
            'student_id' => 'ADMIN-001',
            'department' => 'CBS Society',
            'phone' => '0300-0000000',
        ]);

        $names = [
            'Ayesha Khan', 'Bilal Ahmed', 'Hina Shah', 'Usman Ali',
            'Sara Malik', 'Danish Raza', 'Fatima Noor', 'Hamza Qureshi',
            'Maria Jamil', 'Zain Abbas', 'Noor Fatima', 'Saad Hussain',
        ];

        foreach ($names as $i => $name) {
            $n = $i + 1;
            User::create([
                'name' => $name,
                'email' => 'volunteer' . $n . '@example.com',
                'password' => 'password',
                'role' => 'volunteer',
                'student_id' => sprintf('CSC-24S-%03d', $n),
                'department' => 'Computer Science',
                'phone' => '0301-' . sprintf('%07d', $n),
            ]);
        }
    }
}