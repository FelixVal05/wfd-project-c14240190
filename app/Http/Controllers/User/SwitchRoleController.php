<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SwitchRoleController extends Controller
{
    public function show()
    {
        $view = auth()->user()->role === 'seller' ? 'seller.switch_role' : 'user.switch_role';

        return view($view);
    }

    public function submit(Request $request)
    {
        $request->validate(['password' => 'required']);

        if (! Hash::check($request->password, auth()->user()->password)) {
            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        OtpController::send(auth()->id(), 'switch_role');

        $otpRoute = auth()->user()->role === 'seller' ? 'seller.switch_role.otp' : 'user.switch_role.otp';

        return redirect()->route($otpRoute);
    }

    public function showOtp()
    {
        $view = auth()->user()->role === 'seller' ? 'seller.switch_role_otp' : 'user.switch_role_otp';

        return view($view);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $otp = OtpController::verify(auth()->id(), 'switch_role', $request->code);

        if (! $otp) {
            return back()->withErrors(['code' => 'Invalid or expired OTP.']);
        }

        $user = auth()->user();
        $newRole = $user->role === 'seller' ? 'user' : 'seller';

        $user->original_role = $newRole === 'user' ? 'user' : 'seller';
        $user->role = $newRole;
        $user->save();

        $route = $newRole === 'seller' ? 'seller.dashboard' : 'user.dashboard';

        return redirect()->route($route)->with('success', "Switched to $newRole mode.");
    }
}
