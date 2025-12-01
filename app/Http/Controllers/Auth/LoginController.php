<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function __construct()
    {
        $this->middleware('guest')->except('newlogout');
        $this->middleware('auth')->only('newlogout');
    }
   
    public function loginForm($type)
    {
        return view('auth.loginold',compact("type"));
        // return view('auth.login',compact("type"));
    }
    
    public function newlogin(Request $request)
    {
        if($request->type == 'student')
        {
            $guardedname = "student";
        }
        elseif($request->type == 'teacher')
        {
            $guardedname = "teacher";  
        }
        elseif($request->type == 'parent')
        {
            $guardedname = "parent";   
        }
        else
        {
            $guardedname = "web";
        }

        if(Auth::guard($guardedname)->attempt(['email'=>$request->email , 'password'=>$request->password]))
        {
            if($request->type == 'student')
            {
                return redirect()->intended(RouteServiceProvider::STUDENT);
            }
            elseif($request->type == 'teacher')
            {
                return redirect()->intended(RouteServiceProvider::TEACHER);
            }
            elseif($request->type == 'parent')
            {
                return redirect()->intended(RouteServiceProvider::PARENT);
            }
            else
            {
                return redirect()->intended(RouteServiceProvider::HOME);
            }

        }else{

            return redirect()->back()->with('error','wrong');
        }
    }

    public function newlogout(Request $request, $type): mixed
    {
        Auth::guard($type)->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/selection');

    }


    
}
