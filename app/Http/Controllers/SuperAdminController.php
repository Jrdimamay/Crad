<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;
use App\Models\ResearchDefense;
use App\Models\Announcement;
use App\Models\PublishedResearch;
use App\Models\Payment;
class SuperAdminController extends Controller
{
    // Dashboard Counts
  public function index()
{
    $totalSeniorHigh   = User::where('role', 'senior_high')->count();
    $totalCollege      = User::where('role', 'college')->count();
    $totalTeacher      = User::where('role', 'teacher')->count();
    $totalStaff        = User::where('role', 'staff')->count();
    $totalSuperAdmin   = User::where('role', 'super_admin')->count();
    $totalAdmin        = User::where('role', 'admin')->count();
    $totalDeptHead     = User::where('role', 'dept_head')->count();
    $totalCoordinator  = User::where('role', 'coordinator')->count();
    $totalUsers        = User::count();
    $totalPublishedResearch = PublishedResearch::count();
    $announcements     = Announcement::latest()->paginate(5);
    $totalAppointment  = Appointment::count();

    // payment summary
    $totalPayments = Payment::count();
    $totalPending  = Payment::where('status', 'Pending')->count();
    $totalVerified = Payment::where('status', 'Verified')->count();
    $totalRejected = Payment::where('status', 'Rejected')->count();

    // ====== Monthly Data ======
  $monthlyPayments = Payment::selectRaw('MONTH(created_at) as month, status, COUNT(*) as count')
    ->groupBy('month', 'status')
    ->get()
    ->mapWithKeys(function ($item) {
        return [ $item->month . '_' . $item->status => $item->count ];
    })
    ->toArray();

    $monthlyResearch = PublishedResearch::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
        ->groupBy('month')
        ->pluck('count', 'month')
        ->toArray();

    // Prepare arrays Jan–Dec
    $months = range(1, 12);
    $pendingData = [];
    $verifiedData = [];
    $rejectedData = [];
    $researchData = [];

    foreach ($months as $m) {
      $pendingData[]  = $monthlyPayments["{$m}_Pending"]   ?? 0;
      $verifiedData[] = $monthlyPayments["{$m}_Verified"]  ?? 0;
      $rejectedData[] = $monthlyPayments["{$m}_Rejected"]  ?? 0;
        $researchData[] = $monthlyResearch[$m] ?? 0;
    }

    return view('super_admin.dashboard', compact(
        'totalSeniorHigh',
        'totalCollege',
        'totalTeacher',
        'totalStaff',
        'totalSuperAdmin',
        'totalAdmin',
        'totalDeptHead',
        'totalCoordinator',
        'totalUsers',
        'totalPublishedResearch',
        'totalPayments',
        'totalPending',
        'totalVerified',
        'totalRejected',
        'announcements',
        'totalAppointment',
        'pendingData',
        'verifiedData',
        'rejectedData',
        'researchData'
    ));
}
    public function role()
    {
        return view('super_admin.role');
    }

public function senior_highclearance()
    {
        $users = User::where('role', 'senior_high')->get();
        return view('super_admin.senior_highclearance', compact('users'));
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

// ==========College Clearance


    public function collegeclearance()
    {
        $users = User::where('role', 'college')->get();
        return view('super_admin.collegeclearance', compact('users'));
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

}
