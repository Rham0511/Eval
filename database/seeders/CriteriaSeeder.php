<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Criteria;

class CriteriaSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $likertOptions = ['Excellent', 'Very Good', 'Good', 'Fair', 'Poor'];
        
        $criteria = [
            [
                'name' => 'Quality of Work',
                'description' => 'Demonstrates accuracy, thoroughness, and attention to detail in completing assigned tasks and responsibilities at Mindoro State University.',
                'weight' => 20,
                'evaluation_type' => 'likert',
                'scale_options' => $likertOptions,
            ],
            [
                'name' => 'Job Knowledge & Skills',
                'description' => 'Exhibits adequate understanding and proficiency in job-related tasks, procedures, and university policies specific to job order responsibilities.',
                'weight' => 15,
                'evaluation_type' => 'likert',
                'scale_options' => $likertOptions,
            ],
            [
                'name' => 'Productivity & Efficiency',
                'description' => 'Completes work assignments within expected timeframes and maintains consistent output levels that meet university standards.',
                'weight' => 15,
                'evaluation_type' => 'likert',
                'scale_options' => $likertOptions,
            ],
            [
                'name' => 'Dependability & Reliability',
                'description' => 'Demonstrates punctuality, regular attendance, and follows through on commitments and assigned duties at Mindoro State University.',
                'weight' => 15,
                'evaluation_type' => 'likert',
                'scale_options' => $likertOptions,
            ],
            [
                'name' => 'Initiative & Problem-Solving',
                'description' => 'Shows willingness to take on additional responsibilities, proposes solutions, and handles challenges proactively in support of university operations.',
                'weight' => 10,
                'evaluation_type' => 'likert',
                'scale_options' => $likertOptions,
            ],
            [
                'name' => 'Teamwork & Cooperation',
                'description' => 'Works collaboratively with colleagues, faculty, students, and staff; contributes positively to the university work environment.',
                'weight' => 10,
                'evaluation_type' => 'likert',
                'scale_options' => $likertOptions,
            ],
            [
                'name' => 'Communication Skills',
                'description' => 'Effectively communicates with supervisors, co-workers, students, and stakeholders; provides clear and timely information relevant to job duties.',
                'weight' => 10,
                'evaluation_type' => 'likert',
                'scale_options' => $likertOptions,
            ],
            [
                'name' => 'Adaptability & Flexibility',
                'description' => 'Adjusts to changing priorities, new procedures, and varying workload demands in the dynamic university environment.',
                'weight' => 5,
                'evaluation_type' => 'likert',
                'scale_options' => $likertOptions,
            ],
            [
                'name' => 'Job Order Task Checklist',
                'description' => 'Check the Job Order responsibilities that the employee consistently fulfills during the evaluation period.',
                'weight' => 0,
                'evaluation_type' => 'checkbox',
                'scale_options' => [
                    'Maintains campus cleanliness and sanitation in assigned areas',
                    'Assists faculty and staff with logistical or clerical requests promptly',
                    'Provides frontline support to students and visitors with courtesy',
                    'Ensures equipment, tools, or supplies are organized and accounted for',
                    'Responds quickly to urgent maintenance or service tasks',
                    'Submits daily activity reports or updates to supervisors',
                ],
            ],
        ];

        foreach ($criteria as $criterion) {
            Criteria::updateOrCreate(
                ['name' => $criterion['name']],
                $criterion
            );
        }
    }
}
