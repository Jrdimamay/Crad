<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResearchDefense;
use App\Models\User;
use App\Models\Announcement;
class StaffController extends Controller
{
    //
     public function index()
     {
         $totalCollege = User::where('role', 'College')->count();
        $totalSeniorHigh = User::where('role', 'senior_high')->count();
        $totalTeacher = User::where('role', 'teacher')->count();

$announcements = Announcement::latest()->paginate(5);
        return view('staff.dashboard', compact(
            'totalCollege',
            'totalSeniorHigh',
            'totalTeacher',
             'announcements'
        ));
     }
     public function college()
    {
        $users = User::where('role', 'college')->get();
        return view('staff.college', compact('users'));
    }
    public function seniorhigh()
    {
        $users = User::where('role', 'senior_high')->get();
        return view('staff.seniorhigh', compact('users'));
    }
    public function teacher()
    {
        $users = User::where('role', 'teacher',)->get();
        return view('staff.college', compact('users'));
    }
     public function storestaff(Request $request)
    {
        $validated = $request->validate([
            'research_title' => 'required|string|max:255',
            'member1' => 'nullable|string|max:100',
            'member2' => 'nullable|string|max:100',
            'member3' => 'nullable|string|max:100',
            'member4' => 'nullable|string|max:100',
            'member5' => 'nullable|string|max:100',
            'group_number' => 'nullable|string|max:50',
            'program' => 'required|string|max:100',
            'phase' => 'nullable|string|max:50',
            'defense_date' => 'required|date',
            'status' => 'required|in:Pending,Approved,Completed',
            'coordinator' => 'nullable|string|max:100',
            'year' => 'required|string|max:50',
        ]);

        $defense = ResearchDefense::create($validated);

        return response()->json([
            'message' => 'Appointment created successfully!',
            'defense' => $defense
        ]);
    }
    // ====
}
