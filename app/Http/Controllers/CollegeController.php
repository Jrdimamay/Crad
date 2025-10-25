<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Announcement;
use App\Models\User;
use App\Models\PublishedResearch;


class CollegeController extends Controller
{
     public function dashboard()
{
    $user = auth()->user();

    $announcements = Announcement::latest()
        ->where(function ($query) use ($user) {
            $query->where('target_role', 'all')   // para sa lahat
                  ->orWhere('target_role', 'college'); // para sa college users
        })
        ->paginate(5);

    return view('college.dashboard', compact('announcements'));
}

    // Show Payment Form
     public function index()
{
    // wala munang $payments sa page — focus lang sa form
    return view('college.payment');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'num' => 'required|string|max:50',
        'student_name' => 'required|string|max:100',
        'gender' => 'required|string|in:male,female',
        'year' => 'required|string|max:50',
        'section' => 'required|string|max:50',
        'contact' => 'required|string|max:12',
        'student_email' => 'required|email',
        'level' => 'required|in:college,senior_high',
        'amount' => 'required|numeric',
        'receipt' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    // Upload receipt file to storage/app/public/receipts
    $path = $request->file('receipt')->store('receipts', 'public');

    // Create new payment record
    Payment::create([
        'reference_no' => uniqid('REF-'),
        'num' => $validated['num'],
        'student_name' => $validated['student_name'],
        'gender' => $validated['gender'],
        'year' => $validated['year'],
        'section' => $validated['section'],
        'contact' => $validated['contact'],
        'student_email' => $validated['student_email'],
        'level' => $validated['level'],
        'amount' => $validated['amount'],
        'receipt_path' => $path,
        'status' => 'pending',
    ]);

    return redirect()->back()->with('success', '✅ Payment submitted! Waiting for verification.');
}
    // =====Publish Repository
    public function publish()
{
   $publishedResearches = PublishedResearch::all(); // o orderBy('created_at', 'desc')
    return view('college.publish', compact('publishedResearches'));
}
public function show($id)
{
    $research = \App\Models\PublishedResearch::findOrFail($id);

    // siguraduhin na array ang researchers
    $research->researchers = is_array($research->researchers)
        ? $research->researchers
        : json_decode($research->researchers ?? '[]', true);

    return view('college.view', compact('research'));
}
public function announcements()
    {
        $user = auth()->user();

        $announcements = Announcement::latest()
            ->where(function ($query) use ($user) {
                $query->where('target_role', 'all')   // para sa lahat
                      ->orWhere('target_role', 'college'); // para sa college users
            })
            ->paginate(10);

        return view('college.announcements', compact('announcements'));
    }
//=====ACCOUNT DEtails
       public function account()
    {
        $user = auth()->user();

    // Kunin lahat ng payment records ng current user
    $payments = Payment::where('student_email', $user->email)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('college.account', compact('user', 'payments'));
    }

    // Edit Account
    public function editAccount()
    {
        $user = auth()->user();
        return view('college.edit', compact('user'));
    }

    // Update Account
    public function updateAccount(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'gender' => 'nullable|string',
            'year' => 'required|string',
        ]);

        $user->update($validated);

        return redirect()->route('college.account')->with('success', 'Account updated successfully.');
    }

}
