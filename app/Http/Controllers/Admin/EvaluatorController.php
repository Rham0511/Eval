<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EvaluatorController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role','evaluator');

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department', $request->input('department'));
        }

        // Filter by position
        if ($request->filled('position')) {
            $query->where('position', 'like', '%' . $request->input('position') . '%');
        }

        $evaluators = $query->orderBy('created_at', 'desc')->get();
        return view('admin.evaluators.index', compact('evaluators'));
    }

    /**
     * Live search endpoint returning rendered rows HTML.
     */
    public function live(Request $request)
    {
        $query = User::where('role','evaluator');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
        if ($request->filled('department')) {
            $query->where('department', $request->input('department'));
        }
        if ($request->filled('position')) {
            $query->where('position', 'like', '%' . $request->input('position') . '%');
        }

        $evaluators = $query->orderBy('created_at','desc')->get();
        // Return only the tbody rows partial
        return response()->json([
            'html' => view('admin.evaluators.rows', compact('evaluators'))->render(),
            'count' => $evaluators->count()
        ]);
    }

    public function create()
    {
        return view('admin.evaluators.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'position' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'date_hired' => 'nullable|date',
        ]);

        // set a random internal password (evaluators don't login)
        $plain = Str::random(16);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($plain),
            'role' => 'evaluator',
            'evaluated' => false,
            'approved' => true,
            'position' => $data['position'] ?? null,
            'department' => $data['department'] ?? null,
            'date_hired' => $data['date_hired'] ?? null,
        ]);

        return redirect()->route('admin.evaluators')->with('success','Evaluator created successfully.');
    }

    /**
     * Show the form for editing an evaluator.
     */
    public function edit($id)
    {
        $evaluator = User::where('role', 'evaluator')->findOrFail($id);
        return view('admin.evaluators.edit', compact('evaluator'));
    }

    /**
     * Update the evaluator in storage.
     */
    public function update(Request $request, $id)
    {
        $evaluator = User::where('role', 'evaluator')->findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'position' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'date_hired' => 'nullable|date',
        ]);

        $evaluator->name = $data['name'];
        $evaluator->email = $data['email'];
        $evaluator->position = $data['position'] ?? null;
        $evaluator->department = $data['department'] ?? null;
        $evaluator->date_hired = $data['date_hired'] ?? null;
        $evaluator->save();

        return redirect()->route('admin.evaluators')->with('success', 'Evaluator updated successfully.');
    }

    /**
     * Remove the evaluator from storage.
     */
    public function destroy($id)
    {
        $evaluator = User::where('role', 'evaluator')->findOrFail($id);
        $evaluator->delete();

        return redirect()->route('admin.evaluators')->with('success', 'Evaluator deleted successfully.');
    }
}
