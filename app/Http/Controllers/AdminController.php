<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Announcement;
use App\Models\ResearchDefense;
use App\Models\PublishedResearch;

class AdminController extends Controller
{
    //------------- Admin Senior High Users-------------------
    public function index()
    {
        
        $users = User::where('role', 'senior_high')->get();
        return view('admin.senior_high', compact('users'));
        
    }
    public function dashboard()
    {
        $totalCollege = User::where('role', 'College')->count();
        $totalSeniorHigh = User::where('role', 'senior_high')->count();
        $totalTeacher = User::where('role', 'teacher')->count();

$announcements = Announcement::latest()->paginate(5);
        return view('admin.dashboard', compact(
            'totalCollege',
            'totalSeniorHigh',
            'totalTeacher',
             'announcements'
        ));
    }

    // --------- Admin_College Users------------
     public function college()
    {
        $users = User::where('role', 'college')->get();
        return view('admin.college', compact('users'));
    }
    
    // ----------Admin Teacher User-------------
     public function teacher()
    {
        $users = User::where('role', 'teacher')->get();
        return view('admin.teacher', compact('users'));
    }
     public function teacher_store(Request $request) {
    $data = $request->validate([
        'num' => 'required|unique:users,num',
        'name' => 'required|string',
        'middle_name' => 'nullable|string',
        'last_name' => 'required|string',
        'email' => 'required|email|unique:users,email',
        'gender' => 'required|string',
        'year' => 'required|string',
        'password' => 'required|string|confirmed',
        'role' => 'required|string',
    ]);
    $data['password'] = bcrypt($data['password']);
    $user = User::create($data);
    return response()->json($user);
}
public function teacher_update(Request $request, User $user)
{
    
    if ($user->role !== 'teacher') {
        return response()->json([
                'message' => 'Only Teacher users can be updated here.'
        ], 403);
    }

    $validated = $request->validate([
        'num'         => 'required|string|max:255|unique:users,num,' . $user->id,
        'last_name'   => 'required|string|max:255',
        'name'        => 'required|string|max:255',
        'middle_name' => 'nullable|string|max:255',
        'middle_name' => 'nullable|string|max:255',
        'gender'       =>'nullable|string|max:255',
        'year'        => 'required|string|max:255',
        'email'       => 'required|email|max:255|unique:users,email,' . $user->id,
        'password'    => 'nullable|string|min:9|confirmed',
        'role'        => 'in:teacher',
    ]);

    $user->num         = $validated['num'];
    $user->last_name   = $validated['last_name'];
    $user->name        = $validated['name'];
    $user->middle_name = $validated['middle_name'] ?? null;
    $user->gender        = $validated['gender'];
    $user->year        = $validated['year'];
    $user->email       = $validated['email'];

    if (!empty($validated['password'])) {
        $user->password = bcrypt($validated['password']);
    }

    $user->role = 'teacher';
    $user->save();

    if ($request->wantsJson()) {
        return response()->json($user);
    }

    return redirect()->back()->with('success', 'teacher user updated successfully.');
}

    // Delete User
    public function teacher_destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'Deleted']);
    }

// ===== College Clearance 
public function collegeclearance()
    {
        $users = User::where('role', 'college')->get();
        return view('admin.collegeclearance', compact('users'));
    }
    public function clearancestore(Request $request)
{
    try {
        $validator = \Validator::make($request->all(), [
            'research_title' => 'required|string',
            'member1' => 'nullable|string',
            'member2' => 'nullable|string',
            'member3' => 'nullable|string',
            'member4' => 'nullable|string',
            'member5' => 'nullable|string',
            'group_number' => 'nullable|string',
            'program' => 'required|string',
            'phase' => 'nullable|in:Oral Defense,Final Defense,Redefense',
            'defense_date' => 'nullable|date',
            'status' => 'nullable|in:Pending,Approved,Completed',
            'coordinator' => 'nullable|string',
            'year' => 'nullable|in:College,Senior High',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        // 🔎 Check duplicates across member1–5 in ALL records
        $allMembers = array_filter([
            $data['member1'] ?? null,
            $data['member2'] ?? null,
            $data['member3'] ?? null,
            $data['member4'] ?? null,
            $data['member5'] ?? null,
        ]);

        foreach ($allMembers as $member) {
            $exists = \DB::table('research_defenses')
                ->where(function ($q) use ($member) {
                    $q->where('member1', $member)
                      ->orWhere('member2', $member)
                      ->orWhere('member3', $member)
                      ->orWhere('member4', $member)
                      ->orWhere('member5', $member);
                })->exists();

            if ($exists) {
                return response()->json([
                    'errors' => ['duplicate' => "$member is already assigned in another research defense."]
                ], 422);
            }
        }

        $defense = ResearchDefense::create($data);

        return response()->json([
            'message' => 'Research Defense successfully created!',
            'defense' => $defense
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'errors' => ['server' => $e->getMessage()]
        ], 500);
    }
}


// ====== Senior High Clearance========
public function seniorhighclearance()
    {
         $users = User::where('role', 'senior_high')->get();
        return view('admin.seniorhighclearance', compact('users'));
        
    }

    public function seniorhighstore(Request $request)
    {
         try {
        $validator = \Validator::make($request->all(), [
            'research_title' => 'required|string',
            'member1' => 'nullable|string',
            'member2' => 'nullable|string',
            'member3' => 'nullable|string',
            'member4' => 'nullable|string',
            'member5' => 'nullable|string',
            'group_number' => 'nullable|string',
            'program' => 'required|string',
            'phase' => 'nullable|in:Oral Defense,Final Defense,Redefense',
            'defense_date' => 'nullable|date',
            'status' => 'nullable|in:Pending,Approved,Completed',
            'coordinator' => 'nullable|string',
            'year' => 'nullable|in:College,Senior High',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        // 🔎 Check duplicates across member1–5 in ALL records
        $allMembers = array_filter([
            $data['member1'] ?? null,
            $data['member2'] ?? null,
            $data['member3'] ?? null,
            $data['member4'] ?? null,
            $data['member5'] ?? null,
        ]);
  
        foreach ($allMembers as $member) {
            $exists = \DB::table('research_defenses')
                ->where(function ($q) use ($member) {
                    $q->where('member1', $member)
                      ->orWhere('member2', $member)
                      ->orWhere('member3', $member)
                      ->orWhere('member4', $member)
                      ->orWhere('member5', $member);
                })->exists();

            if ($exists) {
                return response()->json([
                    'errors' => ['duplicate' => "$member is already assigned in another research defense."]
                ], 422);
            }
        }

        $defense = ResearchDefense::create($data);

        return response()->json([
            'message' => 'Research Defense successfully created!',
            'defense' => $defense
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'errors' => ['server' => $e->getMessage()]
        ], 500);
    }
    }
//======== Appointment Controller=========
 public function collegeappointment()
    {
        $defenses = ResearchDefense::where('year', 'College')->get();
        return view('admin.collegeappointment', compact('defenses'));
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
public function updateappointment(Request $request, $id)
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

    $defense->updateappointment($validated);

    return response()->json([
        'message' => 'Appointment updated successfully!',
        'defense' => $defense
    ]);
}
public function destroyappointment($id)
{
    $defense = ResearchDefense::findOrFail($id);
    $defense->delete();
    return response()->json(['message' => 'Appointment archived successfully!']);
}
  public function seniorhighappointment()
    {
        $defenses = ResearchDefense::where('year', 'Senior High')->get();
        return view('admin.seniorhighappointment', compact('defenses'));
    }

    public function appointmentstore(Request $request)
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

    public function appointmentupdate(Request $request, $id)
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

   public function appointmentdestroy($id)
{
    $defense = ResearchDefense::findOrFail($id);
    $defense->delete();
    return response()->json(['message' => 'Appointment archived successfully!']);
}
}
