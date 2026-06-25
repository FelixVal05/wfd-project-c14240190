<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Topup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TopupController extends Controller
{
    public function index()
    {
        $topups = auth()->user()->topups()->latest()->get();

        return view('user.topup.index', compact('topups'));
    }

    public function showForm()
    {
        return view('user.topup.form');
    }

    // Step 1: submit amount + password
    public function submitAmount(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'password' => 'required',
        ]);

        if (! Hash::check($request->password, auth()->user()->password)) {
            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        OtpController::send(auth()->id(), 'topup', ['amount' => $request->amount]);

        session(['topup_amount' => $request->amount]);

        return redirect()->route('user.topup.otp');
    }

    // Step 2: OTP page
    public function showOtp()
    {
        if (! session('topup_amount')) {
            return redirect()->route('user.topup.form');
        }

        return view('user.topup.otp');
    }

    // Step 3: verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $otp = OtpController::verify(auth()->id(), 'topup', $request->code);

        if (! $otp) {
            return back()->withErrors(['code' => 'Invalid or expired OTP.']);
        }

        $amount = session('topup_amount');

        $topup = Topup::create([
            'user_id' => auth()->id(),
            'amount' => $amount,
            'status' => 'success',
        ]);

        auth()->user()->wallet->increment('balance', $amount);
        session()->forget('topup_amount');

        return redirect()->route('user.topup.index')->with('success', 'Top up successful!');
    }
}
