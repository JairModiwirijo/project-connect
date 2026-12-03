<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // The company "owner" account that owns company_id = 1, used by the
        // dashboard/profile routes (which currently hard-code $company_id = 1).
        $owner = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        $companyId = DB::table('company')->updateOrInsert(
            ['user_id' => $owner->id],
            [
                'company_name' => 'Acme Robotics',
                'description'  => 'We build robotics tooling for manufacturing teams and love working with students on real-world automation projects.',
                'email'        => 'hello@acmerobotics.test',
                'phone'        => '+31 6 1234 5678',
                'website'      => 'https://acmerobotics.test',
                'city'         => 'Leeuwarden, NL',
                'status'       => 'approved',
                'updated_at'   => now(),
                'created_at'   => now(),
            ]
        );
        $companyId = DB::table('company')->where('user_id', $owner->id)->value('id');

        // A couple of student accounts that will apply to assignments.
        $student1 = User::firstOrCreate(
            ['email' => 'sarah@example.com'],
            ['name' => 'Sarah Miller', 'password' => bcrypt('password')]
        );
        $student2 = User::firstOrCreate(
            ['email' => 'tom@example.com'],
            ['name' => 'Tom de Vries', 'password' => bcrypt('password')]
        );

        if (! DB::table('assignment')->where('company_id', $companyId)->exists()) {
            $assignment1 = DB::table('assignment')->insertGetId([
                'company_id'   => $companyId,
                'title'        => 'Frontend Intern',
                'description'  => 'Help us build internal dashboards using modern JavaScript.',
                'is_published' => true,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            $assignment2 = DB::table('assignment')->insertGetId([
                'company_id'   => $companyId,
                'title'        => 'Robotics Research Assistant',
                'description'  => 'Assist our engineering team with sensor calibration experiments.',
                'is_published' => false,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            DB::table('application')->insert([
                [
                    'assignment_id' => $assignment1,
                    'user_id'       => $student1->id,
                    'motivation'    => 'I have built three React projects and would love hands-on experience with a real product team.',
                    'status'        => 'pending',
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ],
                [
                    'assignment_id' => $assignment1,
                    'user_id'       => $student2->id,
                    'motivation'    => 'Frontend is my passion, I have done freelance work building landing pages for local businesses.',
                    'status'        => 'accepted',
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ],
            ]);
        }
    }
}
