<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = User::where('role', 'employee');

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

        // Filter by status
        if ($request->filled('status')) {
            $approved = $request->input('status') === 'approved';
            $query->where('approved', $approved);
        }

        // Filter by date hired
        if ($request->filled('date_hired')) {
            $query->whereDate('date_hired', $request->input('date_hired'));
        }

        $employees = $query->orderBy('created_at', 'desc')->get();
        return view('admin.employees', compact('employees'));
    }

    public function live(Request $request)
    {
        $query = User::where('role', 'employee');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $employees = $query->orderBy('created_at', 'desc')->get();
        return response()->json([
            'html' => view('admin.employees.rows', compact('employees'))->render(),
            'count' => $employees->count()
        ]);
    }

    public function create()
    {
        return view('admin.add-employee');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'position' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'date_hired' => 'nullable|date',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // required password is provided by admin
        $plain = $data['password'];

        $profilePath = null;
        if ($request->hasFile('profile_photo')) {
            $profilePath = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($plain),
            'role' => 'employee',
            'evaluated' => false,
            'approved' => false,
            'position' => $data['position'] ?? null,
            'department' => $data['department'] ?? null,
            'date_hired' => $data['date_hired'] ?? null,
            'profile_photo_path' => $profilePath,
        ]);

        // flash the temporary password so admin can share it (or you can integrate email later)
        return redirect()->route('admin.employees')->with('success', 'Employee created. Password: ' . $plain);
    }

    /**
     * Approve a pending employee account (mark approved = true).
     */
    public function approve($id)
    {
        // basic role check: only admin can approve
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $user = User::find($id);
        if (!$user || $user->role !== 'employee') {
            return redirect()->route('admin.pending')->with('success', 'Employee not found.');
        }

        $user->approved = true;
        $user->save();
        return redirect()->route('admin.pending')->with('success', 'Employee approved successfully.');
    }

    /**
     * Show the form for editing an employee.
     */
    public function edit($id)
    {
        $employee = User::where('role', 'employee')->findOrFail($id);
        return view('admin.edit-employee', compact('employee'));
    }

    /**
     * Show an employee profile view with approve/reject actions.
     */
    public function show($id)
    {
        $employee = User::where('role','employee')->findOrFail($id);
        return view('admin.employees.show', compact('employee'));
    }

    /**
     * Update the employee in storage.
     */
    public function update(Request $request, $id)
    {
        $employee = User::where('role', 'employee')->findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'position' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'date_hired' => 'nullable|date',
            'password' => 'nullable|string|min:6',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        $employee->name = $data['name'];
        $employee->email = $data['email'];
        $employee->position = $data['position'] ?? null;
        $employee->department = $data['department'] ?? null;
        $employee->date_hired = $data['date_hired'] ?? null;

        // Only update password if provided
        if (!empty($data['password'])) {
            $employee->password = Hash::make($data['password']);
        }

        if ($request->hasFile('profile_photo')) {
            if ($employee->profile_photo_path) {
                Storage::disk('public')->delete($employee->profile_photo_path);
            }
            $employee->profile_photo_path = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $employee->save();

        return redirect()->route('admin.employees')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the employee from storage.
     */
    public function destroy($id)
    {
        $employee = User::where('role', 'employee')->findOrFail($id);
        $employee->delete();

        return redirect()->route('admin.employees')->with('success', 'Employee deleted successfully.');
    }

    /**
     * Show list of pending (unapproved) employee accounts.
     */
    public function pending(Request $request)
    {
        $query = User::where('role', 'employee')->where('approved', false);
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name','like','%'.$search.'%')
                  ->orWhere('email','like','%'.$search.'%');
            });
        }
        $employees = $query->orderBy('created_at','desc')->get();
        return view('admin.pending', compact('employees'));
    }

    /**
     * Reject (delete) a pending employee account.
     */
    public function reject($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }
        $user = User::where('role','employee')->where('approved',false)->find($id);
        if (!$user) {
            return redirect()->route('admin.pending')->with('success','Pending employee not found.');
        }
        $user->delete();
        return redirect()->route('admin.pending')->with('success','Pending employee rejected (deleted).');
    }
}
