<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //login
    public function login() {
        return view('login');
    }

    public function processLogin(Request $request) {
        $request->validate([
            'username'=> 'required',
            'password'=> 'required'
        ]);
        // dd($request);
        // $user = User::with('role')->where('username', $request->username)->first();

        //     if (!$user || !Hash::check($request->password, $user->password)) {
        //         return back()->with('error', 'Username atau password salah');
        //     }
        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password
        ])) {
            $request->session()->regenerate();

            // Ambil role user yang login
            $user = Auth::user();

            if ($user->role->name === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role->name === 'user') {
                return redirect()->route('user.dashboard');
            } else {
                Auth::logout();
                return redirect()->route('login.form')->withErrors([
                    'username' => 'Role tidak dikenali.',
                ]);
            }
        }
    }

    public function register() {
        return view('register');
    }

}
