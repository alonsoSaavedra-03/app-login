<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FacebookLoginController extends Controller
{
    /**
     * Redirigir a Facebook
     */
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    /**
     * Callback de Facebook
     */
    public function handleFacebookCallback()
    {
        $facebookUser = Socialite::driver('facebook')->user();

        $user = User::updateOrCreate(
            [
                'email' => $facebookUser->email,
            ],
            [
                'name' => $facebookUser->name,
            ]
        );

        Auth::login($user);

        return redirect('/home');
    }
}