<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\EvaluationLink;
use Illuminate\Support\Str;

class EvaluationController extends Controller
{
    public function index()
    {
        $links = EvaluationLink::with(['evaluator','employee'])->orderBy('created_at','desc')->get();
        return view('admin.evaluations.index', compact('links'));
    }

    public function create()
    {
        // allow admin to pick evaluator and employee
        // only show employees that are approved (account approved by admin)
        $employees = User::where('role','employee')->where('approved', true)->get();
        $evaluators = User::where('role','evaluator')->get();
        return view('admin.evaluations.create', compact('employees','evaluators'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'evaluator_id' => 'required|exists:users,id',
            'employee_id' => 'required|exists:users,id',
        ]);

        if ($data['evaluator_id'] == $data['employee_id']) {
            return back()->with('error','Evaluator and employee cannot be the same person.');
        }

        // ensure selected employee is approved before assigning
        $employee = User::find($data['employee_id']);
        if (!$employee || !$employee->approved) {
            return back()->with('error', 'Selected employee must be approved before assigning an evaluation.');
        }

        $token = Str::random(48);

        $link = EvaluationLink::create([
            'evaluator_id' => $data['evaluator_id'],
            'employee_id' => $data['employee_id'],
            'token' => $token,
        ]);

        $url = url('/evaluate/'.$token);
        return back()->with('success', 'Evaluation assigned. Link: '.$url);
    }

    public function destroy($id)
    {
        $link = EvaluationLink::findOrFail($id);
        $link->delete();
        return redirect()->route('admin.evaluations')->with('success', 'Evaluation assignment deleted successfully.');
    }
}
