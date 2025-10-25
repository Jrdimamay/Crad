<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // <== importante ito

class RoleController extends Controller
{
  public function index()
{
    $users = User::whereNotIn('role', ['senior_high', 'college'])->get();
    return view('super_admin.role', compact('users'));
}

public function store(Request $request)
{
    try {
        // Decode JSON data kung JSON talaga ang pinapadala
        $data = json_decode($request->getContent(), true);

        if ($data) {
            $request->merge($data);
        }

        // Validate inputs
        $validated = $request->validate([
            'num' => 'required|unique:users,num',
            'name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'contact' =>'required|string',
            'gender' => 'required|string',
            'year' => 'required|string',
            'password' => 'required',
            'role' => 'required|in:super_admin,admin,coordinator,teacher,staff,dept_head',
        ]);

        // Gumawa ng user record
        $user = User::create([
            'num' => $validated['num'],
            'name' => $validated['name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'contact' => $validated['contact'],
            'gender' => $validated['gender'],
            'year' => $validated['year'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'user' => $user
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to create user',
            'error' => $e->getMessage(),
        ], 500);
    }
}
   public function show($id)
{
    $user = User::find($id);
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }
    return response()->json($user);
}

    public function update(Request $request, User $user)
{
         $request->merge(json_decode($request->getContent(), true) ?? []);

    $validated = $request->validate([
        'num' => 'required|unique:users,num,' . $user->id,
        'name' => 'required|string',
        'middle_name' => 'nullable|string',
        'last_name' => 'required|string',
        'gender' => 'required|string',
         'contact' =>'required|string',
        'year' => 'required|string',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'password' => 'nullable|confirmed',
        'role' => 'required|in:super_admin,admin,coordinator,teacher,staff,dept_head',
    ]);

    if (!empty($validated['password'])) {
        $validated['password'] = Hash::make($validated['password']);
    } else {
        unset($validated['password']);
    }

    $user->update($validated);

    return response()->json([ 
    'success' => true,
    'message' => 'User updated successfully',
    'user' => $user
     ]);
  }

  public function destroy($id) {
    $user = User::find($id);
    if(!$user) return response()->json(['error'=>'User not found'],404);

    $user->delete(); // o kung soft delete lang, $user->archived = true; $user->save();
    return response()->json(['success'=>true]);
  }

// ===== STUDENT MANAGEMENT ======
public function student()
{
    $students = User::whereIn('role', ['college', 'senior_high'])
        ->with('payment') // ✅ include payment data
        ->get();

    return view('super_admin.student', compact('students'));
}

public function studentdestroy($id)
{
    $student = User::find($id);
    if (!$student) {
        return response()->json(['error' => 'Student not found'], 404);
    }

    $student->delete();
    return response()->json(['success' => true]);
}
}
