<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Controllers\User\OtpController;
use App\Models\Topup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TopupController extends Controller
{
    public function index()
    {
        $topups = auth()->user()->topups()->latest()->get();

        return view('seller.topup.index', compact('topups'));
    }

    public function showForm()
    {
        return view('seller.topup.form');
    }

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

        return redirect()->route('seller.topup.otp');
    }

    public function showOtp()
    {
        if (! session('topup_amount')) {
            return redirect()->route('seller.topup.form');
        }

        return view('seller.topup.otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $otp = OtpController::verify(auth()->id(), 'topup', $request->code);

        if (! $otp) {
            return back()->withErrors(['code' => 'Invalid or expired OTP.']);
        }

        $amount = session('topup_amount');

        Topup::create([
            'user_id' => auth()->id(),
            'amount' => $amount,
            'status' => 'success',
        ]);

        auth()->user()->wallet->increment('balance', $amount);
        session()->forget('topup_amount');

        return redirect()->route('seller.topup.index')->with('success', 'Top up successful!');
    }
}
