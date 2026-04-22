<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\Programme;
use App\Models\Course;
use App\Models\StudentProfile;
use App\Models\LecturerProfile;
use App\Models\CourseAssignment;
use App\Models\Enrollment;
use App\Models\SemesterRecord;
use App\Models\CgpaRecord;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ─── 1. ACADEMIC STRUCTURE ────────────────────────────────────────
        $this->command->info('Creating academic structure...');

        $facScience = Faculty::create([
            'name'      => 'Faculty of Science and Technology',
            'code'      => 'FST',
            'dean_name' => 'Prof. Kwame Asante',
            'email'     => 'fst@university.edu.gh',
            'phone'     => '+233 30 000 1001',
        ]);

        $deptCS = Department::create([
            'faculty_id' => $facScience->id,
            'name'       => 'Department of Computer Science',
            'code'       => 'CS',
            'head_name'  => 'Dr. Kofi Boateng',
            'email'      => 'cs@university.edu.gh',
        ]);

        $deptMath = Department::create([
            'faculty_id' => $facScience->id,
            'name'       => 'Department of Mathematics',
            'code'       => 'MATH',
            'head_name'  => 'Dr. Akosua Frimpong',
            'email'      => 'math@university.edu.gh',
        ]);

        $progBScCS = Programme::create([
            'department_id'  => $deptCS->id,
            'name'           => 'Computer Science',
            'code'           => 'BSC-CS',
            'degree_type'    => 'BSc',
            'duration_years' => 4,
        ]);

        // ─── 2. COURSES ───────────────────────────────────────────────────
        $this->command->info('Creating courses...');

        $courseMap = [
            100 => [
                1 => [
                    Course::create(['department_id' => $deptCS->id,   'code' => 'CS 111',   'name' => 'Introduction to Computing',    'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id,   'code' => 'CS 113',   'name' => 'Programming Fundamentals',     'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptMath->id, 'code' => 'MATH 111', 'name' => 'Calculus I',                   'credit_hours' => 3, 'course_type' => 'core']),
                ],
                2 => [
                    Course::create(['department_id' => $deptCS->id,   'code' => 'CS 121',   'name' => 'Data Structures',              'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id,   'code' => 'CS 123',   'name' => 'Object-Oriented Programming',  'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptMath->id, 'code' => 'MATH 121', 'name' => 'Calculus II',                  'credit_hours' => 3, 'course_type' => 'core']),
                ],
            ],
            200 => [
                1 => [
                    Course::create(['department_id' => $deptCS->id,   'code' => 'CS 211',   'name' => 'Algorithms and Complexity',    'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id,   'code' => 'CS 213',   'name' => 'Database Systems',             'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptMath->id, 'code' => 'MATH 211', 'name' => 'Linear Algebra',              'credit_hours' => 3, 'course_type' => 'core']),
                ],
                2 => [
                    Course::create(['department_id' => $deptCS->id,   'code' => 'CS 221',   'name' => 'Operating Systems',            'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id,   'code' => 'CS 223',   'name' => 'Computer Networks',            'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptMath->id, 'code' => 'STAT 221', 'name' => 'Probability and Statistics',  'credit_hours' => 3, 'course_type' => 'core']),
                ],
            ],
            300 => [
                1 => [
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 311', 'name' => 'Machine Learning',          'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 313', 'name' => 'Software Engineering',      'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 315', 'name' => 'Computer Architecture',    'credit_hours' => 3, 'course_type' => 'core']),
                ],
                2 => [
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 321', 'name' => 'Artificial Intelligence',  'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 323', 'name' => 'Web Technologies',         'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 325', 'name' => 'Mobile Computing',         'credit_hours' => 3, 'course_type' => 'core']),
                ],
            ],
            400 => [
                1 => [
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 411', 'name' => 'Deep Learning',            'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 413', 'name' => 'Information Security',     'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 415', 'name' => 'Cloud Computing',          'credit_hours' => 3, 'course_type' => 'core']),
                ],
                2 => [
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 421', 'name' => 'Final Year Project I',     'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 423', 'name' => 'Final Year Project II',    'credit_hours' => 3, 'course_type' => 'core']),
                    Course::create(['department_id' => $deptCS->id, 'code' => 'CS 425', 'name' => 'Professional Ethics',     'credit_hours' => 3, 'course_type' => 'core']),
                ],
            ],
        ];

        // Link all courses to programme via pivot
        foreach ($courseMap as $level => $semesters) {
            foreach ($semesters as $sem => $courses) {
                foreach ($courses as $course) {
                    $progBScCS->courses()->attach($course->id, [
                        'level'    => $level,
                        'semester' => $sem,
                        'is_core'  => true,
                    ]);
                }
            }
        }

        // ─── 3. ADMIN + LECTURER ──────────────────────────────────────────
        $this->command->info('Creating admin and lecturers...');

        User::create([
            'name'     => 'Registry Admin',
            'email'    => 'admin@university.edu.gh',
            'password' => Hash::make('password'),
            'role'     => 0,
        ]);

        $lecUser = User::create([
            'name'     => 'Dr. Ama Owusu',
            'email'    => 'a.owusu@university.edu.gh',
            'password' => Hash::make('password'),
            'role'     => 1,
        ]);
        $lecturer = LecturerProfile::create([
            'user_id'        => $lecUser->id,
            'department_id'  => $deptCS->id,
            'staff_id'       => 'UG-STAFF-0041',
            'rank'           => 'Senior Lecturer',
            'specialisation' => 'Machine Learning and Data Mining',
        ]);

        foreach ([$courseMap[300][1][0], $courseMap[400][1][0]] as $course) {
            CourseAssignment::create([
                'lecturer_id'   => $lecturer->id,
                'course_id'     => $course->id,
                'academic_year' => '2024/2025',
                'semester'      => 1,
                'is_active'     => true,
            ]);
        }

        // ─── 4. STUDENTS FROM CSV ─────────────────────────────────────────
        $this->command->info('Importing 500 students from CSV...');

        $studentRows = $this->loadCsv(storage_path('app/dataset/students.csv'));
        $semRecRows  = $this->loadCsv(storage_path('app/dataset/semester_records.csv'));
        $cgpaRows    = $this->loadCsv(storage_path('app/dataset/cgpa_records.csv'));

        $semRecsByStudent = collect($semRecRows)->groupBy('student_id');
        $cgpaByStudent    = collect($cgpaRows)->groupBy('student_id');

        $bar = $this->command->getOutput()->createProgressBar(count($studentRows));
        $bar->start();

        foreach ($studentRows as $sr) {
            $sid = $sr['id'];

            $user = User::create([
                'name'     => $this->ghanaianName($sr['gender']),
                'email'    => strtolower(str_replace('/', '.', $sr['index_number'])) . '@st.university.edu.gh',
                'password' => Hash::make($sr['index_number']),
                'role'     => 2,
            ]);

            $student = StudentProfile::create([
                'user_id'            => $user->id,
                'programme_id'       => $progBScCS->id,
                'index_number'       => $sr['index_number'],
                'current_level'      => (int) $sr['current_level'],
                'academic_year'      => $sr['academic_year'],
                'enrollment_year'    => (int) $sr['enrollment_year'],
                'status'             => $sr['status'],
                'entry_qualification'=> $sr['entry_qualification'],
                'aggregate_score'    => (float) $sr['aggregate_score'],
                'region_of_origin'   => $sr['region_of_origin'],
                'residential_status' => $sr['residential_status'],
                'sponsorship_type'   => $sr['sponsorship_type'],
                'gender'             => $sr['gender'],
            ]);

            // Semester records + enrollments
            foreach ($semRecsByStudent->get($sid, collect()) as $rec) {
                $level  = (int) $rec['level'];
                $sem    = (int) $rec['semester'];
                $cnum   = (int) $rec['course_num'];
                $course = $courseMap[$level][$sem][$cnum - 1] ?? null;
                if (!$course) continue;

                Enrollment::create([
                    'student_id'    => $student->id,
                    'course_id'     => $course->id,
                    'academic_year' => $rec['academic_year'],
                    'semester'      => $sem,
                    'level'         => $level,
                    'status'        => 'completed',
                ]);

                SemesterRecord::create([
                    'student_id'            => $student->id,
                    'course_id'             => $course->id,
                    'academic_year'         => $rec['academic_year'],
                    'semester'              => $sem,
                    'level'                 => $level,
                    'continuous_assessment' => (float) $rec['continuous_assessment'],
                    'exam_score'            => (float) $rec['exam_score'],
                    'total_score'           => (float) $rec['total_score'],
                    'grade'                 => $rec['grade'],
                    'grade_point'           => (float) $rec['grade_point'],
                    'credit_hours'          => (int) $rec['credit_hours'],
                    'weighted_grade_point'  => (float) $rec['weighted_grade_point'],
                ]);
            }

            // CGPA records
            foreach ($cgpaByStudent->get($sid, collect()) as $rec) {
                CgpaRecord::create([
                    'student_id'        => $student->id,
                    'academic_year'     => $rec['academic_year'],
                    'semester'          => (int) $rec['semester'],
                    'level'             => (int) $rec['level'],
                    'semester_gpa'      => (float) $rec['semester_gpa'],
                    'cumulative_gpa'    => (float) $rec['cumulative_gpa'],
                    'credits_attempted' => (int) $rec['credits_attempted'],
                    'credits_earned'    => (int) $rec['credits_earned'],
                    'courses_passed'    => (int) $rec['courses_passed'],
                    'courses_failed'    => (int) $rec['courses_failed'],
                    'academic_standing' => $rec['academic_standing'],
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine(2);
        $this->command->info('✓ Seeding complete!');
        $this->command->table(
            ['Table', 'Records'],
            [
                ['students',         StudentProfile::count()],
                ['semester_records', SemesterRecord::count()],
                ['cgpa_records',     CgpaRecord::count()],
                ['enrollments',      Enrollment::count()],
                ['courses',          Course::count()],
            ]
        );
    }

    private function loadCsv(string $path): array
    {
        $rows   = [];
        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);
        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = array_combine($header, $row);
        }
        fclose($handle);
        return $rows;
    }

    private function ghanaianName(string $gender): string
    {
        $male    = ['Kwesi','Kofi','Kwame','Kojo','Kwaku','Yaw','Kwabena','Ebo','Nana','Fiifi','Ekow','Kobby','Kweku','Adjei'];
        $female  = ['Abena','Akosua','Ama','Adwoa','Afia','Esi','Efua','Akua','Afua','Araba','Abiba','Maame','Nana','Ewurabena'];
        $surname = ['Mensah','Asante','Boateng','Darko','Frimpong','Owusu','Amoah','Osei','Agyei','Bonsu','Antwi','Appiah','Acheampong','Gyasi','Twum','Kyei','Quansah','Asare','Asamoah','Peprah'];

        $first = $gender === 'male' ? $male[array_rand($male)] : $female[array_rand($female)];
        return $first . ' ' . $surname[array_rand($surname)];
    }
}
