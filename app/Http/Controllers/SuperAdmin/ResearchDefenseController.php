<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ResearchDefense;

class ResearchDefenseController extends Controller
{
    // Show archived users & research defenses
    public function index()
    {
       
        $ResearchDefenses = ResearchDefense::all();
        return view('super_admin.softdelete', compact('ResearchDefenses'));
    }

    // Archive (soft delete) a research defense
    public function archive($id)
    {
        $ResearchDefenses = ResearchDefense::findOrFail($id);
        $ResearchDefense->delete(); 
        return response()->json(['success' => true]);
    }

    // Show archived research defenses only
    public function archived()
    {
        $archivedUsers = User::onlyTrashed()->get();
        $archivedResearchDefenses = ResearchDefense::onlyTrashed()->get();

        return view('super_admin.archive', compact('archivedUsers', 'archivedResearchDefenses'));
    }
    // Restore archived research defense
    public function restore($id)
    {
        $ResearchDefense = ResearchDefense::withTrashed()->findOrFail($id);
        $ResearchDefense->restore();
        return redirect()->back()->with('success', 'Research defense restored successfully.');
    }
    
}

