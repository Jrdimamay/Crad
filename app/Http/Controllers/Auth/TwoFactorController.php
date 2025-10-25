<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\TwoFactorCode;

class TwoFactorController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'two_factor_code' => 'required|digits:6',
        ]);

        $user = User::find($request->user_id);

        if (!$user || $user->two_factor_code !== $request->two_factor_code || $user->two_factor_expires_at->lt(now())) {
            return redirect()->back()->withErrors(['two_factor_code' => 'Invalid or expired code'])
                         ->with([
                             'showTwoFactorModal' => true,
                             'userId' => $request->user_id
                         ]); 
        }

        // Reset 2FA code & login 
        $user->resetTwoFactorCode();
        Auth::login($user);

        // Role-based redirect
        $redirectUrl = match ($user->role) {
            User::ROLE_SUPER_ADMIN => '/super_admin/dashboard',
            User::ROLE_ADMIN => '/admin/dashboard',
            User::ROLE_SENIOR_HIGH => '/senior_high/dashboard',
            User::ROLE_COLLEGE => '/college/dashboard',
            User::ROLE_STAFF => '/staff/dashboard',
            User::ROLE_COORDINATOR => '/coordinator/dashboard',
            User::ROLE_DEPT_HEAD => '/depthead/dashboard',
            User::ROLE_TEACHER => '/teacher/dashboard',
            default => '/login',
        };

        return back()->with([
            'two_factor_success' => true,
            'redirect_url' => $redirectUrl,
        ]);
    }

    public function resend(Request $request)
{
    $userId = $request->user_id ?? $request->session('two_factor:user:id');
    logger('📩 Resending 2FA code for user_id: ' . $userId); // ✅ debug log

    $user = User::find($userId);

    if ($user) {
        $user->generateTwoFactorCode();
        logger('🔢 Generated new code: ' . $user->two_factor_code);
        $user->notify(new TwoFactorCode());
        logger('✅ Notification sent to: ' . $user->email);
    } else {
        logger('❌ No user found for resend');
    }

    return redirect()->back()->with([
        'showTwoFactorModal' => true,
        'userId' => $user?->id,
        'status' => 'Verification code resent!',
    ]);
}
}
