<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function handle(Request $request)
    {
        $request->validate([
            'university_id' => ['required', 'regex:/^\d+$/'],
        ]);


        $user = DB::table('users')
            ->where('university_id', $request->university_id)
            ->first();

        if (!$user) {
            return back()
                ->withErrors(['university_id' => 'Invalid Student/Staff ID.'])
                ->withInput();
        }

        session([
            'user_id' => $user->id,
            'role' => $user->role,
        ]);

        return match ($user->role) {
            'student', 'staff' => redirect()->route('module2.placeholder'),
            'admin' => redirect()->route('module3.placeholder'),
            'president' => redirect()->route('module4.placeholder'),
            default => redirect()->route('login.show'),
        };
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login.show');
    }
}
