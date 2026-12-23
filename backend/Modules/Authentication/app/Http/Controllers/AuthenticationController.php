<?php

namespace Modules\Authentication\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class AuthenticationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('LoginPage');
    }

    /**
     * Admin Login.
     */
    public function login(Request $request)
    {
        $check = $request->all();

        if(Auth::attempt(['email' => $check['email'], 'password' => $check['password']]))
        {
            // Flash message for successful login
            // flasher_success('Logged in successfully!', [
            //     'timeout' => 3000,
            //     'position' => 'top-right',
            // ]);

            // return 'ok';

            return Inertia::location(route('dashboard'));
        }
        else {
            // ** Flash message */
            return redirect()->route('login.page')->with('flasher', [
                'type' => 'error',
                'message' => 'Invalid credentials',
                'position' => 'top-right',
                'timeout' => 3000
            ]);
        }
    }

    /**
     * Admin Logout.
     */
    public function logout()
    {
        Auth::logout();

        // flasher_success('User Logout Successfully!', [
        //     'timeout' => 3000,
        //     'position' => 'top-right',
        // ]);

        return Inertia::location(route('login.page'));
    }
}
