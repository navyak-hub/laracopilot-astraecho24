<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    public function showLogin()
    {
        if (session('student_logged_in')) {
            return redirect()->route('student.dashboard');
        }
        return view('student.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'college_id' => 'required|string',
            'password'   => 'required|string',
        ]);

        $student = Student::where('college_id', $request->college_id)
            ->orWhere('email', $request->college_id)
            ->first();

        if ($student && Hash::check($request->password, $student->password)) {
            session([
                'student_logged_in' => true,
                'student_id'        => $student->id,
                'student_name'      => $student->name,
                'student_college_id'=> $student->college_id,
                'student_email'     => $student->email,
            ]);
            return redirect()->route('student.dashboard')->with('success', 'Welcome back, ' . $student->name . '!');
        }

        return back()->withErrors(['college_id' => 'Invalid College ID or password. Please try again.'])->withInput();
    }

    public function showRegister()
    {
        if (session('student_logged_in')) {
            return redirect()->route('student.dashboard');
        }
        return view('student.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:students,email',
            'college_id' => 'required|string|unique:students,college_id|max:20',
            'phone'      => 'nullable|digits:10',
            'department' => 'required|string',
            'year'       => 'required|string',
            'password'   => 'required|string|min:6|confirmed',
        ]);

        $student = Student::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'college_id' => strtoupper($request->college_id),
            'phone'      => $request->phone,
            'department' => $request->department,
            'year'       => $request->year,
            'password'   => Hash::make($request->password),
        ]);

        session([
            'student_logged_in'  => true,
            'student_id'         => $student->id,
            'student_name'       => $student->name,
            'student_college_id' => $student->college_id,
            'student_email'      => $student->email,
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Registration successful! Welcome, ' . $student->name . '!');
    }

    public function logout()
    {
        session()->forget(['student_logged_in','student_id','student_name','student_college_id','student_email']);
        session()->forget('cart');
        return redirect()->route('student.login')->with('success', 'Logged out successfully.');
    }
}