<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResearchDefense;
use App\Models\User;
use App\Models\Announcement;

class CoordinatorController extends Controller
{
     public function index()
     {
         $totalCollege = User::where('role', 'College')->count();
        $totalSeniorHigh = User::where('role', 'senior_high')->count();
        $totalTeacher = User::where('role', 'teacher')->count();

$announcements = Announcement::latest()->paginate(5);
        return view('coordinator.dashboard', compact(
            'totalCollege',
            'totalSeniorHigh',
            'totalTeacher',
             'announcements'
        ));
     }
     public function college()
    {
        $users = User::where('role', 'college')->get();
        return view('coordinator.college', compact('users'));
    } 
    
    public function seniorhigh()
    {
        $users = User::where('role', 'senior_high')->get();
        return view('coordinator.seniorhigh', compact('users'));
    }

}
