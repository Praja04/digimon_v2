<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\auth\LoginRequest;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }


    public function login(LoginRequest $request)
    {
        $loginInput = trim((string) $request->input('email'));
        $password = (string) $request->input('password');

        $user = User::where('email', $loginInput)
            ->orWhere('nik', $loginInput)
            ->first();

        if (!$user) {
            return response()->json(['errors' => [
                'email' => ['Email atau NIK tidak terdaftar.']
            ]], 422);
        }

        if (Hash::check($password, $user->password)) {
            if (!$user->is_active) {
                return response()->json(['errors' => [
                    'email' => ['Akun Anda sedang nonaktif. Silakan hubungi Admin atau Supervisor.']
                ]], 422);
            }

            Auth::loginUsingId($user->id);
            return response()->json(['redirect' => route('homepage.index')]);
        }

        return response()->json(['errors' => [
            'password' => ['Kata sandi salah.']
        ]], 422);
    }
}
