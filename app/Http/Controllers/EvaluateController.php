<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EvaluationLink;
use App\Models\Evaluation;

class EvaluateController extends Controller
{
    public function show($token)
    {
        $link = EvaluationLink::where('token', $token)->where('status','pending')->with(['employee','evaluator'])->firstOrFail();
        return view('evaluate.form', compact('link'));
    }

    public function submit(Request $request, $token)
    {
        $link = EvaluationLink::where('token', $token)->where('status','pending')->firstOrFail();

        $data = $request->validate([
            'criteria' => 'required|array',
            'criteria.*' => 'required|string',
            'goals' => 'nullable|array',
            'goals.*' => 'string',
            'overall_feedback' => 'nullable|string|max:2000',
        ]);
        // Calculate overall score from Likert-scale responses
        $score = 0;
        $totalWeight = 0;
        $criteriaResponses = [];
        
        foreach($data['criteria'] as $criteriaId => $response) {
            $criteria = \App\Models\Criteria::find($criteriaId);
            if($criteria) {
                $scaleValue = $this->getLikertScaleValue($response);
                $weightedScore = $scaleValue * $criteria->weight;
                $score += $weightedScore;
                $totalWeight += $criteria->weight;
                
                $criteriaResponses[] = [
                    'criteria_id' => $criteriaId,
                    'criteria_name' => $criteria->name,
                    'response' => $response,
                    'weight' => $criteria->weight,
                    'weighted_score' => $weightedScore
                ];
            }
        }
        
        $finalScore = $totalWeight > 0 ? round($score / $totalWeight, 2) : 0;
        
        $eval = new Evaluation();
        $eval->employee_id = $link->employee_id;
        $eval->evaluator_id = $link->evaluator_id;
        $eval->score = $finalScore;
        $eval->criteria_responses = json_encode($criteriaResponses);
        $eval->goals_achieved = isset($data['goals']) ? json_encode($data['goals']) : null;
        $eval->remarks = $data['overall_feedback'] ?? null;
        $eval->save();

        // AI-generated notification based on score performance
        $this->createPerformanceNotification($link->employee_id, $eval->id, $finalScore, $criteriaResponses);

        $previousEvaluation = Evaluation::where('employee_id', $link->employee_id)
            ->where('id', '!=', $eval->id)
            ->orderByDesc('created_at')
            ->first();

        if ($previousEvaluation && $finalScore > (float) $previousEvaluation->score) {
            $this->createImprovementNotification(
                $link->employee_id,
                $eval->id,
                $previousEvaluation->score,
                $finalScore
            );
        }

        $link->status = 'completed';
        $link->completed_at = now();
        $link->save();

        return view('evaluate.thanks');
    }

    private function getLikertScaleValue($response)
    {
        $scaleMapping = [
            'Excellent' => 100,
            'Very Good' => 80,
            'Good' => 60,
            'Fair' => 40,
            'Poor' => 20
        ];

        return $scaleMapping[$response] ?? 60;
    }

    private function createPerformanceNotification($employeeId, $evaluationId, $score, array $criteriaResponses = [])
    {
        $type = '';
        $title = '';
        $message = '';

        if ($score >= 90) {
            $type = 'excellent_performance';
            $title = '🌟 Outstanding Performance!';
            $message = 'Congratulations! Your evaluation score of ' . $score . '/100 demonstrates exceptional performance at Mindoro State University. Your dedication to excellence in your job order role is truly commendable. Keep up the outstanding work and continue to inspire others with your commitment to the university\'s mission.';
        } elseif ($score >= 80) {
            $type = 'very_good_performance';
            $title = '✨ Excellent Work!';
            $message = 'Great job! Your evaluation score of ' . $score . '/100 reflects very good performance in your role at Mindoro State University. You are meeting expectations and contributing positively to our university community. Continue this momentum and look for opportunities to further develop your skills.';
        } elseif ($score >= 70) {
            $type = 'good_performance';
            $title = '👍 Good Performance';
            $message = 'Your evaluation score of ' . $score . '/100 shows solid performance in your job order position at Mindoro State University. You are doing well in your role. Consider focusing on areas where you can enhance your contributions to better serve the university\'s goals and stakeholders.';
        } elseif ($score >= 60) {
            $type = 'satisfactory_performance';
            $title = '📊 Satisfactory Performance';
            $message = 'Your evaluation score of ' . $score . '/100 indicates satisfactory performance. While you are meeting basic expectations at Mindoro State University, there is significant room for growth. We encourage you to identify specific areas for improvement and work closely with your supervisor to develop an action plan for professional development.';
        } else {
            $type = 'needs_improvement';
            $title = '⚠️ Performance Improvement Needed';
            $message = 'Your evaluation score of ' . $score . '/100 suggests that there are important areas requiring immediate attention and improvement in your job order role at Mindoro State University. We strongly encourage you to schedule a meeting with your supervisor to discuss specific improvement strategies, training opportunities, and support resources available to help you succeed. Your growth and development are important to us, and we are committed to helping you improve your performance.';
        }

        $message .= $this->buildCriteriaInsightMessage($criteriaResponses, $score);

        \App\Models\EmployeeNotification::create([
            'employee_id' => $employeeId,
            'evaluation_id' => $evaluationId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
        ]);
    }

    private function buildCriteriaInsightMessage(array $criteriaResponses, $score): string
    {
        if (empty($criteriaResponses)) {
            return '';
        }

        $collection = collect($criteriaResponses)->map(function ($item) {
            return [
                'name' => $item['criteria_name'] ?? 'Criteria',
                'score' => $this->getLikertScaleValue($item['response'] ?? 'Good'),
            ];
        });

        if ($collection->isEmpty()) {
            return '';
        }

        if ($score >= 80) {
            $strengths = $collection->sortByDesc('score')->take(2)->pluck('name')->filter()->implode(', ');
            return $strengths ? ' Strengths spotlight: ' . $strengths . '. Keep leveraging these capabilities.' : '';
        }

        $focusAreas = $collection->sortBy('score')->take(2)->pluck('name')->filter()->implode(', ');
        return $focusAreas ? ' Suggested focus areas: ' . $focusAreas . '. Consider coordinating with your supervisor for micro-training or mentoring in these tasks.' : '';
    }

    private function createImprovementNotification($employeeId, $evaluationId, $previousScore, $newScore): void
    {
        $difference = round($newScore - (float) $previousScore, 2);

        \App\Models\EmployeeNotification::create([
            'employee_id' => $employeeId,
            'evaluation_id' => $evaluationId,
            'type' => 'performance_improvement',
            'title' => '📈 Continuous Growth Detected',
            'message' => 'Great job! Your latest evaluation climbed from ' . $previousScore . '/100 to '
                . $newScore . '/100 (+' . $difference . '). Keep reinforcing the habits that drove this improvement and capture small wins in your daily MSU assignments.',
        ]);
    }
}
