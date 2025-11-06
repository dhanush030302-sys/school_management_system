<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;

class RegisterController extends Controller
{
    public function create()
    {
        $classes = SchoolClass::all();
        return view('auth.register', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:admin,teacher,student',
            'class_id' => 'nullable|required_if:role,student|exists:school_classes,id',
            'gender' => 'nullable|required_if:role,student|string',
            'dob' => 'nullable|required_if:role,student|date',
            'roll_number' => 'nullable|required_if:role,student|string|max:50|unique:students,roll_number',

            'phone' => [
                'nullable',
                'required_if:role,teacher',
                'regex:/^(\+91[\-\s]?)?(?!(\d)\1{9})[6-9]\d{9}$/',
                'unique:teachers,phone',
            ],

            'subject_specialization' => 'nullable|required_if:role,teacher|string|max:100',
        ], [
            'class_id.required_if' => 'Class selection is required for students.',
            'gender.required_if' => 'Gender is required for students.',
            'dob.required_if' => 'Date of birth is required for students.',
            'roll_number.required_if' => 'Roll number is required for students.',
            'roll_number.unique' => 'This roll number is already taken.',
            'phone.required_if' => 'Phone number is required for teachers.',
            'phone.regex' => 'Enter a valid Indian mobile number (e.g. +919876543210).',
            'subject_specialization.required_if' => 'Subject specialization is required for teachers.',
        ]);

        // Use database transaction for data consistency
        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            if ($validated['role'] === 'student') {
                Student::create([
                    'user_id' => $user->id,
                    'class_id' => $validated['class_id'],
                    'gender' => $validated['gender'],
                    'dob' => $validated['dob'],
                    'roll_number' => $validated['roll_number'],
                ]);
            }

            if ($validated['role'] === 'teacher') {
                Teacher::create([
                    'user_id' => $user->id,
                    'phone' => $validated['phone'],
                    'subject_specialization' => $validated['subject_specialization'],
                ]);
            }

            DB::commit();

            return redirect()->route('login')->with('success', 'Registration successful! Please login.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Registration failed. Please try again.')
                        ->withInput();
        }
    }
}