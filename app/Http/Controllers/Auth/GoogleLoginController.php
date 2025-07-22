<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\GoogleLoginService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleLoginController extends Controller
{
    public function __construct(private GoogleLoginService $googleLoginService)
    {
        //
    }

    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            session()->regenerate();
            $user = $this->googleLoginService->updateOrCreateUser(Socialite::driver('google')->user());
            Auth::login($user);

            if (Auth::user()->user_role === UserRoleEnum::HR->value) {
                return redirect()->route('dashboard.index');
            }
            return redirect()->route('checkins.index');
        } catch (\Exception $e) {
            return redirect()->route('login')->with(["error" => 'An Error Occurred. Please Try Again Later! ' . $e->getMessage()]);
        }
    }
}
