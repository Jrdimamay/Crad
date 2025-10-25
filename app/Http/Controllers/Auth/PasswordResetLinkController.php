<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Notifications\PasswordResetCode;

class PasswordResetLinkController extends Controller
{
// Show reset form
    public function create()
    {
        return view('auth.reset-password');
    }

    // Step 1: Send verification code
    public function sendCode(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No account found with this email.'
            ], 422);
        }

        // Generate random 6-digit code (100000-999999)
        $user->generatePasswordResetCode();

        // Send email notification
        $user->notify(new PasswordResetCode($user->password_reset_code));

        return response()->json([
            'success' => true,
            'message' => 'Verification code sent to your email!'
        ]);
    }

    // Step 2: Verify code
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code'  => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user->password_reset_code || !$user->password_reset_expires_at) {
            return response()->json([
                'success' => false,
                'message' => 'No code generated. Please request a new code.'
            ], 422);
        }

        if ($user->password_reset_expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Code expired. Please request a new code.'
            ], 422);
        }

            // 🔹 ITO ANG PART KUNG SAAN MO ILALAGAY:
    \Log::info('User code from DB: ' . $user->password_reset_code);
    \Log::info('Code from request: ' . $request->code);

        // Compare code as string to avoid leading-zero issues
       if (trim($user->password_reset_code) !== trim($request->code)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid code. Please check your email.'
            ], 422);
        }

        return response()->json(['success' => true]);
    }

    // Step 3: Reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->resetPasswordResetCode();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully!'
        ]);
    }
}
