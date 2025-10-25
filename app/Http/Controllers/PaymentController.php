<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PaymentController extends Controller
{
    /**
     * Show list of all payments (Super Admin)
     */
    public function index()
    {
        $payments = Payment::latest()->get();
        return view('super_admin.payments', compact('payments'));
    }
    public function verify($id)
{
    $payment = Payment::findOrFail($id);

    if (strtolower($payment->status) !== 'pending') {
        return response()->json(['message' => 'Payment already processed.'], 200);
    }

    $payment->update(['status' => 'verified']);

    $user = User::where('email', $payment->student_email)->first();

    if (!$user) {
        // 🧩 Parse student name
        [$firstName, $middleName, $lastName] = $this->parseStudentName($payment->student_name);

        // 🧩 Generate default password
        $lastNamePart = substr(strtolower($lastName), 0, 2);
        $passwordPlain = ucfirst($lastNamePart ?: 'St') . 'crad';

        // 🧩 Create new user
        $user = User::create([
            'num'         => $payment->num,
            'name'        => $firstName,
            'middle_name' => $middleName,
            'last_name'   => $lastName,
            'gender'      => $payment->gender,
            'year'        => $payment->year,
            'section'     => $payment->section,
            'contact'     => $payment->contact,
            'email'       => $payment->student_email,
            'password'    => Hash::make($passwordPlain),
            'role'        => $payment->level,
            'total_paid'  => $payment->amount, // 🟢 first payment amount
        ]);
    } else {
        // 🟢 May existing user → add sa total paid
        $user->increment('total_paid', $payment->amount);
    }

    return response()->json([
        'message' => '✅ Payment verified successfully!',
        'status' => 'verified'
    ], 200);
}

public function reject($id)
{
    $payment = Payment::findOrFail($id);

    if (strtolower($payment->status) !== 'pending') {
        return response()->json(['message' => 'Payment already processed.'], 200);
    }

    $payment->update(['status' => 'rejected']);

    return response()->json([
        'message' => '❌ Payment rejected successfully.',
        'status' => 'rejected'
    ], 200);
}

    public function payments()
    {
        $payments = Payment::latest()->get();
        return view('payments.create', compact('payments'));
    }

    /**
     * Show payments for Admin
     */
    public function admin()
    {
        $payments = Payment::latest()->get();
        return view('admin.payment', compact('payments'));
    }

    /**
     * Admin verify payment
     */
    public function adminverify($id)
    {
        $payment = Payment::findOrFail($id);

        if (strtolower($payment->status) !== 'pending') {
            return redirect()->route('admin.payment')
                ->with('info', 'Payment already processed.');
        }

        $payment->update(['status' => 'verified']);

        $user = User::where('email', $payment->student_email)->first();

        if (!$user) {
            [$firstName, $middleName, $lastName] = $this->parseStudentName($payment->student_name);

            $lastNamePart = substr(strtolower($lastName), 0, 2);
            $passwordPlain = ucfirst($lastNamePart ?: 'St') . 'crad';

            User::create([
                'num'         => $payment->num,
                'name'        => $firstName,
                'middle_name' => $middleName,
                'last_name'   => $lastName,
                'gender'      => $payment->gender,
                'year'        => $payment->year,
                'section'     => $payment->section,
                'contact'     => $payment->contact,
                'email'       => $payment->student_email,
                'password'    => Hash::make($passwordPlain),
                'role'        => $payment->level,
            ]);
        }

        return redirect()->route('admin.payment')
            ->with('success', '✅ Payment verified and user ensured.');
    }

    /**
     * Admin reject payment
     */
    public function adminreject($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update(['status' => 'rejected']);
        return redirect()->route('admin.payment')
            ->with('success', '❌ Payment rejected.');
    }

    /**
     * Helper: Parse full name into parts
     */
    private function parseStudentName($fullName)
    {
        $fullName = trim($fullName);
        $first = $middle = $last = '';

        if (str_contains($fullName, ',')) {
            [$last, $rest] = array_map('trim', explode(',', $fullName, 2));
            $parts = explode(' ', trim($rest));
            $first = $parts[0] ?? '';
            $middle = $parts[1] ?? '';
        } else {
            $parts = explode(' ', $fullName);
            $count = count($parts);

            if ($count >= 3) {
                $first = $parts[0];
                $middle = $parts[1];
                $last = end($parts);
            } elseif ($count == 2) {
                $first = $parts[0];
                $last = $parts[1];
            } else {
                $first = $fullName;
            }
        }

        return [$first, $middle, $last];
    }
}
