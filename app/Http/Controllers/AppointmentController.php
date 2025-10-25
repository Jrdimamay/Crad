<?php

namespace App\Http\Controllers;

use App\Models\ResearchDefense;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function indexcollege()
    {
        $defenses = ResearchDefense::where('year', 'College')->get();
        return view('super_admin.appointment', compact('defenses'));
    }
   
    public function store(Request $request)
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
public function update(Request $request, $id)
{
    $defense = ResearchDefense::findOrFail($id);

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

    $defense->update($validated);

    return response()->json([
        'message' => 'Appointment updated successfully!',
        'defense' => $defense
    ]);
}
public function destroy($id)
{
    $defense = ResearchDefense::findOrFail($id);
    $defense->update(['is_archived' => true]); // ✅ ito yung line na tinutukoy mo
    return response()->json(['message' => 'Appointment archived successfully!']);
}

// ======= Senior High Appointment==============
     public function seniorhighappointment()
    {
        $defenses = ResearchDefense::where('year', 'Senior High')->get();
        return view('super_admin.seniorhighappointment', compact('defenses'));
    }

    public function seniorhighstore(Request $request)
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

    public function seniorhighupdate(Request $request, $id)
    {
        $defense = ResearchDefense::findOrFail($id);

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

        $defense->update($validated);

        return response()->json([
            'message' => 'Appointment updated successfully!',
            'defense' => $defense
        ]);
    }

   public function seniorhighdestroy($id)
{
    $defense = ResearchDefense::findOrFail($id);
    $defense->delete();
    return response()->json(['message' => 'Appointment archived successfully!']);
}
}
