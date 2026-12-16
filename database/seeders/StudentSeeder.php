<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'name' => 'Ram Sharma',
                'email' => 'ram@gmail.com',
                'phone' => '9811111111',
                'address' => 'Biratnagar',
                'date_of_birth' => '2002-05-12',
            ],
            [
                'name' => 'Sita Karki',
                'email' => 'sita@gmail.com',
                'phone' => '9811111112',
                'address' => 'Kathmandu',
                'date_of_birth' => '2003-03-15',
            ],
            [
                'name' => 'Aarav Thapa',
                'email' => 'aarav@gmail.com',
                'phone' => '9811111113',
                'address' => 'Pokhara',
                'date_of_birth' => '2001-08-20',
            ],
            [
                'name' => 'Nisha Rai',
                'email' => 'nisha@gmail.com',
                'phone' => '9811111114',
                'address' => 'Dharan',
                'date_of_birth' => '2002-11-10',
            ],
            [
                'name' => 'Suman Gurung',
                'email' => 'suman@gmail.com',
                'phone' => '9811111115',
                'address' => 'Itahari',
                'date_of_birth' => '2003-01-25',
            ],
            [
                'name' => 'Anisha Limbu',
                'email' => 'anisha@gmail.com',
                'phone' => '9811111116',
                'address' => 'Morang',
                'date_of_birth' => '2001-09-05',
            ],
            [
                'name' => 'Bibek Adhikari',
                'email' => 'bibek@gmail.com',
                'phone' => '9811111117',
                'address' => 'Chitwan',
                'date_of_birth' => '2002-12-14',
            ],
            [
                'name' => 'Pratiksha Rai',
                'email' => 'pratiksha@gmail.com',
                'phone' => '9811111118',
                'address' => 'Lalitpur',
                'date_of_birth' => '2002-07-18',
            ],
            [
                'name' => 'Sagar Bhandari',
                'email' => 'sagar@gmail.com',
                'phone' => '9811111119',
                'address' => 'Biratnagar',
                'date_of_birth' => '2001-04-22',
            ],
            [
                'name' => 'Anup Koirala',
                'email' => 'anup@gmail.com',
                'phone' => '9811111120',
                'address' => 'Jhapa',
                'date_of_birth' => '2003-06-30',
            ],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(
                ['email' => $student['email']],
                $student
            );
        }
    }
}