<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{SportsTeam, Organization, Publication, Student, Staff, DocumentRequest, DisciplinaryCase};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Staff::create([
            'name' => 'Dr. Maria Elena Santos',
            'position' => 'Director',
            'department' => 'OSA',
            'email' => 'director@osa.edu',
            'phone' => '123456789',
            'role' => 'Unit Head'
        ]);

        Student::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@student.edu',
            'course' => 'BSCS',
            'year_level' => 3
        ]);

        DocumentRequest::create([
            'student_id' => 1,
            'document_type' => 'Transcript of Records',
            'status' => 'Processing'
        ]);

        DisciplinaryCase::create([
            'student_id' => 1,
            'violation' => 'Academic Dishonesty',
            'severity' => 'Major',
            'status' => 'Under Investigation'
        ]);

        Organization::create([
            'name' => 'Student Government Association',
            'category' => 'Governance',
            'members' => 25,
            'status' => 'Active',
            'officers' => 3
        ]);

        Publication::create([
            'title' => 'Campus Newsletter - Jan 2024',
            'description' => 'Monthly newsletter',
            'published_at' => '2024-01-01'
        ]);

        SportsTeam::create([
            'sport' => 'Basketball',
            'division' => 'Men\'s',
            'coach' => 'Coach Smith',
            'members' => 15,
            'status' => 'Active'
        ]);
    }
}
