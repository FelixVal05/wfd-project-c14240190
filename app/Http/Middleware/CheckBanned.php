<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckBanned
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->isBanned()) {
            $ban = Auth::user()->ban;
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Your account is banned until ' . $ban->banned_until->format('d M Y H:i') . '. Reason: ' . $ban->reason
            ]);
        }
        return $next($request);
    }
}