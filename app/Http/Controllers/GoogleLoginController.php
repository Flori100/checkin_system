<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Services\GoogleLoginService;
use App\UserRole;

class GoogleLoginController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            $user = User::firstOrCreate([
            'email' => $googleUser->user['email'],
            ], [
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
                'role' => $googleUser->getEmail === 'florjonallkaj1@gmail.com'
                    ? UserRole::Admin->value
                    : UserRole::Worker->value,
                'hd' => $googleUser->user['hd'] ?? NULL,
                'avatar' => $googleUser->getAvatar(),
                'ip_address' => request()->ip(),
                'last_login' => Carbon::now()
            ]);

            $user->update([
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
                'hd' => $googleUser->user['hd'] ?? null,
                'avatar' => $googleUser->getAvatar(),
                'ip_address' => request()->ip(),
                'last_login' => now(),
            ]);

            Auth::login($user);
            session()->regenerate();

            if (Auth::user()->role === UserRole::Worker->value || Auth::user()->role === UserRole::Manager->value) {
                return redirect()->route('checkin.index');
            }
            return redirect()->route('dashboard.index');
        } catch (\Exception $e) {
            return redirect()->route('home')->with(["error" => 'An Error Occurred. Please Try Again Later! ' . $e->getMessage()]);
        }
    }
}
