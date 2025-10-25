<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'num'         => 'required|string|max:255|unique:users,num,' . $user->id,
            'name'        => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'gender'      => 'nullable|in:male,female,Other',
            'year'        => 'nullable|string|max:50',
            'email'       => 'required|email|max:255|unique:users,email,' . $user->id,
            'role'        => 'required|in:super_admin,senior_high,dept_head,coordinator,college,teacher,admin,staff',
            'password'    => 'nullable|confirmed|min:6',
        ]);

        // Update fields
        $user->num         = $validated['num'];
        $user->name        = $validated['name'];
        $user->last_name   = $validated['last_name'];
        $user->middle_name = $validated['middle_name'] ?? null;
        $user->gender      = $validated['gender'] ?? null;
        $user->year        = $validated['year'] ?? null;
        $user->email       = $validated['email'];
        $user->role        = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!',
            'user'    => $user
        ]);
    }
}
