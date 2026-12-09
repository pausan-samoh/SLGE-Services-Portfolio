<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Executive;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest:web,executive')->except('logout');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('studentcode', 'citizenid');

        $student = Student::where('studentcode', $credentials['studentcode'])
            ->where('citizenid', hash('sha256', $credentials['citizenid']))
            ->first();

        $executive = Executive::where('username', $credentials['studentcode'])->first();

        if ($executive && Hash::check($credentials['citizenid'], $executive->password)) {
            Auth::guard('executive')->login($executive);
            return redirect()->intended($this->redirectTo);
        }

        if ($student) {
            Auth::guard('web')->login($student);
            return redirect()->intended($this->redirectTo);
        }

        return back()->withErrors([
            'studentcode' => 'your student code or password is incorrect.',
        ]);
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        Auth::guard('executive')->logout();
        return redirect('/');
    }

    public function username()
    {
        return 'username';
    }

    public function password()
    {
        return 'code';
    }
}
