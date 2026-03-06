<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $students = [
            ['name'=>'Aarav Sharma','email'=>'aarav@college.edu','college_id'=>'CS2021001','phone'=>'9876543210','department'=>'Computer Science','year'=>'3rd Year'],
            ['name'=>'Priya Patel','email'=>'priya@college.edu','college_id'=>'EC2021002','phone'=>'9876543211','department'=>'Electronics','year'=>'2nd Year'],
            ['name'=>'Rahul Verma','email'=>'rahul@college.edu','college_id'=>'ME2022003','phone'=>'9876543212','department'=>'Mechanical','year'=>'2nd Year'],
            ['name'=>'Sneha Reddy','email'=>'sneha@college.edu','college_id'=>'CE2020004','phone'=>'9876543213','department'=>'Civil Engineering','year'=>'4th Year'],
            ['name'=>'Arjun Nair','email'=>'arjun@college.edu','college_id'=>'CS2023005','phone'=>'9876543214','department'=>'Computer Science','year'=>'1st Year'],
        ];

        foreach ($students as $student) {
            Student::create(array_merge($student, ['password' => Hash::make('student123')]));
        }
    }
}