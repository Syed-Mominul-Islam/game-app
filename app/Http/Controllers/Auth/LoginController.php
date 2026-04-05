<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;
use App\Models\User;

class LoginController extends Controller
{


    use AuthenticatesUsers;


    //protected $redirectTo = '/home';
  /**


    protected function redirectTo()
    {
        $user = Auth::user();
        
        if ($user->roles->isNotEmpty()) {
            
            return route('home'); 
        }

    
        return route('/');
    }



    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
    
    */
  
  protected function credentials(Request $request)
    {
        return [
            'email'    => $request->email,
            'password' => $request->password,
            'status'   => 'active',
        ];
    }

    /**
     * Custom error message for DEACTIVATED users
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user && $user->status === 'deactivated') {
            $message = 'Your account has been deactivated. Please contact admin.';
        } else {
            $message = trans('auth.failed');
        }

        return redirect()->back()
            ->withInput($request->only($this->username()))
            ->withErrors([
                $this->username() => $message,
            ]);
    }

    /**
     * KEEPING YOUR ORIGINAL REDIRECT LOGIC
     */
    protected function redirectTo()
    {
        $user = Auth::user();

        if ($user->roles->isNotEmpty()) {
            return route('home');
        }

        return route('/');
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
