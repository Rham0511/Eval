<?php

namespace Tests\Feature;

use App\Models\Criteria;
use App\Models\Evaluation;
use App\Models\EvaluationLink;
use App\Models\User;
use Database\Seeders\CriteriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class EvaluationSubmissionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function evaluator_can_submit_completed_form(): void
    {
        $this->seed(CriteriaSeeder::class);

        $evaluator = User::factory()->create([
            'role' => 'evaluator',
            'approved' => true,
        ]);

        $employee = User::factory()->create([
            'role' => 'employee',
            'approved' => true,
            'position' => 'Office Staff',
            'department' => 'HR',
        ]);

        $previousEvaluation = new Evaluation();
        $previousEvaluation->employee_id = $employee->id;
        $previousEvaluation->evaluator_id = $evaluator->id;
        $previousEvaluation->score = 70;
        $previousEvaluation->criteria_responses = json_encode([]);
        $previousEvaluation->save();

        $link = EvaluationLink::create([
            'evaluator_id' => $evaluator->id,
            'employee_id' => $employee->id,
            'token' => 'test-token-123',
            'status' => 'pending',
        ]);

        $criteriaPayload = [];
        $criteriaList = Criteria::where('evaluation_type', 'likert')->get();
        foreach ($criteriaList as $criteria) {
            $criteriaPayload[$criteria->id] = 'Excellent';
        }

        Session::start();

        $response = $this->post(route('evaluate.submit', $link->token), [
            '_token' => csrf_token(),
            'criteria' => $criteriaPayload,
            'goals' => [
                'Maintains campus cleanliness and sanitation in assigned areas',
            ],
            'overall_feedback' => 'Great job',
        ]);

        $response->assertOk()->assertViewIs('evaluate.thanks');

        $this->assertDatabaseHas('evaluations', [
            'employee_id' => $employee->id,
            'evaluator_id' => $evaluator->id,
            'score' => 100,
        ]);

        $this->assertDatabaseHas('evaluation_links', [
            'id' => $link->id,
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('employee_notifications', [
            'employee_id' => $employee->id,
            'type' => 'excellent_performance',
        ]);

        $this->assertDatabaseHas('employee_notifications', [
            'employee_id' => $employee->id,
            'type' => 'performance_improvement',
        ]);
    }
}
