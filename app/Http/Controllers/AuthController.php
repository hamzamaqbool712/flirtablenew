<?php

namespace App\Http\Controllers;

use App\Models\ContactProfile;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function form(Request $request, ?string $token = null): View
    {
        $mode = $request->segment(1);
        $title = match ($mode) {
            'register' => 'Create account','forgot-password' => 'Forgot password?','reset-password' => 'Reset password',default => 'Welcome back'
        };

        return view('auth', compact('mode', 'title', 'token'));
    }

    public function enter(Request $request): RedirectResponse
    {
        $register = $request->is('register');
        $data = $request->validate(['adult' => 'accepted', 'email' => 'required|string|email|max:254'.($register ? '|unique:users' : ''), 'password' => 'required|string|max:128'.($register ? '|min:10|confirmed' : ''), 'name' => $register ? 'required|string|max:60' : 'prohibited']);
        if ($register) {
            $user = User::create(collect($data)->only('email', 'name', 'password')->all());
            Auth::login($user, true);
            ContactProfile::create(['user_id' => $user->id, 'display_name' => $user->name]);
            event(new Registered($user));
        } elseif (! Auth::attempt($request->only('email', 'password'), true)) {
            return back()->withErrors(['email' => 'The email or password is incorrect.'])->onlyInput('email');
        }
        if (! $register) {
            $request->user()->forceFill(['last_login_at' => now()])->save();
        } else {
            $user->forceFill(['last_login_at' => now()])->save();
        }
        $request->session()->regenerate();
        $request->session()->put('adult', true);

        return $register ? redirect('/complete-profile') : redirect()->intended('/profile');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function forgot(Request $request): RedirectResponse
    {
        Password::sendResetLink($request->validate(['email' => 'required|email']));

        return back()->with('notice', 'If an account matches, a reset link will be emailed.');
    }

    public function reset(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string|confirmed|min:10|max:128', 'token' => 'required|string']);
        $result = Password::reset($credentials, function (User $user, string $password): void {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            event(new PasswordReset($user));
        });

        return $result === Password::PASSWORD_RESET ? redirect('/login')->with('notice', 'Password updated.') : back()->withErrors(['email' => __($result)]);
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect('/settings')->with('notice', 'Email verified.');
    }

    public function resend(Request $request): RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $request->user()->sendEmailVerificationNotification();
        }

        return back()->with('notice', 'Check your email for a verification link.');
    }
}
