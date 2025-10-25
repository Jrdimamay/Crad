<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ResearchDefense;

class UserController extends Controller
{
    // Show active users
    public function index()
    {
        $users = User::all(); // only active users
        return view('super_admin.softdelete', compact('users'));
    }

    // Archive (soft delete) a user
   public function archive($id)
{
    $user = User::findOrFail($id);
    $user->delete(); // lalagyan ng deleted_at
    return response()->json(['success' => true]);
}
    // Show archived users
     public function archived()
    {
        $archivedUsers = User::onlyTrashed()->get();
        $archivedResearchDefenses = ResearchDefense::onlyTrashed()->get();

        return view('super_admin.archive', compact('archivedUsers', 'archivedResearchDefenses'));
    }
// 'archivedResearchDefense',
    // Restore archived user
    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        return redirect()->back()->with('success', 'User restored successfully.');
    }

}
