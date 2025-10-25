<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ResearchDefense;

class ArchiveController extends Controller
{
    // Entry point ng archive page
    public function index()
    {
        $archivedUsers = User::onlyTrashed()->get();
        $archivedResearchDefenses = ResearchDefense::onlyTrashed()->get();

        // Iisang blade lang gagamitin
        return view('super_admin.archive', compact('archivedUsers', 'archivedResearchDefenses'));
    }
    // ArchiveController.php
public function restoreUser($id)
{
    $user = User::withTrashed()->find($id);

    if ($user) {
        $user->restore();
        return redirect()->back()->with('success', 'User restored successfully.');
    }

    return redirect()->back()->with('error', 'User not found.');
}

public function restoreDefense($id)
{
    $defense = ResearchDefense::withTrashed()->find($id);

    if ($defense) {
        $defense->restore();
        return redirect()->back()->with('success', 'Research defense restored successfully.');
    }

    return redirect()->back()->with('error', 'Research defense not found.');
}

   
}
