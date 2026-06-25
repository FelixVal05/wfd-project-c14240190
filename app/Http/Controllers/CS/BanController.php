<?php

namespace App\Http\Controllers\CS;

use App\Http\Controllers\Controller;
use App\Models\Ban;
use App\Models\User;
use Illuminate\Http\Request;

class BanController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role', ['user', 'seller'])->with('ban')->get();

        return view('cs.bans.index', compact('users'));
    }

    public function ban(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
            'days' => 'required|integer|min:1|max:365',
        ]);

        $user = User::findOrFail($id);

        Ban::updateOrCreate(
            ['user_id' => $user->id],
            [
                'banned_by' => auth()->id(),
                'reason' => $request->reason,
                'banned_until' => now()->addDays((int) $request->days),
            ]
        );

        return back()->with('success', "{$user->name} banned for {$request->days} days.");
    }

    public function unban($id)
    {
        Ban::where('user_id', $id)->delete();

        return back()->with('success', 'User unbanned.');
    }
}
