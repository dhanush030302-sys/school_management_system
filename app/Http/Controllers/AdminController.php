<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Exam;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{

    public function dashboard()
    {
        $totalTeachers = Teacher::count();
        $totalExams = Exam::count();

        return view('admin.dashboard', compact('totalTeachers', 'totalExams'));
    }

    public function teachers()
    {
        $teachers = Teacher::with('user', 'subject')->latest()->get();
        $subjects = Subject::all();
        $classes = SchoolClass::all();

        return view('admin.teachers', compact('teachers', 'subjects', 'classes'));
    }

    public function storeTeacher(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'subject_specialization' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'teacher',
            ]);

            Teacher::create([
                'user_id' => $user->id,
                'subject_specialization' => $request->subject_id,
                'phone' => $request->phone,
            ]);
        });

        return redirect()->route('admin.teachers.index')
            ->with('success', '✅ Teacher added successfully!');
    }

    public function updateTeacher(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $teacher->user_id],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'phone' => ['nullable', 'regex:/^(\+91[\-\s]?)?[6-9]\d{9}$/'],
        ], [
            'name.required' => 'The name field is required.',
            'name.max' => 'Name cannot exceed 255 characters.',
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already in use.',
            'subject_id.exists' => 'Selected subject does not exist.',
            'phone.regex' => 'Enter a valid Indian mobile number (10 digits, optionally starting with +91).',
        ]);

        $teacher->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $teacher->update([
            'subject_id' => $request->subject_id,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully!');
    }

    public function destroyTeacher($id)
    {
        try {
            $teacher = \App\Models\Teacher::findOrFail($id);

            if ($teacher->user_id) {
                $teacher->user()->delete();
            }

            $teacher->delete();

            return redirect()->route('admin.teachers.index')
                ->with('success', 'Teacher deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.teachers.index')
                ->with('error', 'Error deleting teacher: ' . $e->getMessage());
        }
    }

    public function classes()
    {
        $classes = SchoolClass::all();

        return view('admin.classes', compact('classes'));
    }

    public function storeClass(Request $request)
    {
        try {

            $request->validate([
                'class_name' => 'required|string|max:255|unique:school_classes,class_name',
            ]);

            \App\Models\SchoolClass::create([
                'class_name' => $request->class_name,
            ]);

            return redirect()->route('admin.classes.index')->with('success', 'Class added successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {

            return redirect()->back()->withErrors($e->errors())->with('error', 'Class already exists!');
        } catch (\Exception $e) {

            return redirect()->back()->with('error', 'Something went wrong while adding the class!');
        }
    }

    public function updateClass(Request $request, $id)
    {
        $request->validate([
            'class_name' => 'required|string|max:255|unique:school_classes,class_name,' . $id,
        ]);

        $class = SchoolClass::findOrFail($id);
        $class->update(['class_name' => $request->class_name]);

        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully!');
    }

    public function destroyClass($id)
    {
        $class = SchoolClass::findOrFail($id);
        $class->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Class deleted successfully!');
    }

    public function subjects()
    {
        $subjects = Subject::with('teacher', 'class')->get();
        $classes = SchoolClass::all();

        return view('admin.subjects', compact('subjects', 'classes'));
    }

    public function storeSubject(Request $request)
    {

        $request->validate([
            'subject_name' => [
                'required',
                'string',
                'max:255',

                function ($attribute, $value, $fail) use ($request) {
                    $exists = \App\Models\Subject::where('subject_name', $value)
                        ->where('class_id', $request->class_id)
                        ->exists();
                    if ($exists) {
                        $fail('This subject already exists for the selected class.');
                    }
                },
            ],
            'class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        \App\Models\Subject::create([
            'subject_name' => $request->subject_name,
            'class_id' => $request->class_id,
            'teacher_id' => $request->teacher_id,
        ]);

        return redirect()->back()->with('success', 'Subject added successfully!');
    }

    public function updateSubject(Request $request, Subject $subject)
    {

        $request->validate([
            'subject_name' => [
                'required',
                'string',
                'max:255',

                function ($attribute, $value, $fail) use ($request, $subject) {
                    $exists = \App\Models\Subject::where('subject_name', $value)
                        ->where('class_id', $request->class_id)
                        ->where('id', '!=', $subject->id)
                        ->exists();
                    if ($exists) {
                        $fail('This subject already exists for the selected class.');
                    }
                },
            ],
            'class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $subject->update([
            'subject_name' => $request->subject_name,
            'class_id' => $request->class_id,
            'teacher_id' => $request->teacher_id,
        ]);

        return redirect()->back()->with('success', 'Subject updated successfully!');
    }

    public function destroySubject(Subject $subject)
    {
        $subject->delete();
        return redirect()->back()->with('success', 'Subject deleted successfully!');
    }


    public function exams(Request $request)
    {
        $teachers = Teacher::with('user')->get();
        $subjects = Subject::all();
        $classes = SchoolClass::all();

        $query = Exam::with(['subject', 'teacher.user'])->orderBy('date', 'desc');

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->filled('class_id')) {
            $classId = (int) $request->class_id;
            $query->where(function ($q) use ($classId) {
                $q->whereJsonContains('class_ids', $classId)
                    ->orWhere('class_ids', '["' . $classId . '"]')
                    ->orWhere('class_ids', $classId);
            });
        }

        $exams = $query->get();

        return view('admin.exams', compact('teachers', 'subjects', 'classes', 'exams'));
    }

    public function storeExam(Request $request)
    {
        $request->validate([
            'exam_name' => 'required|string|max:255',
            'class_ids' => 'required|array',
            'class_ids.*' => 'exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'date' => 'required|date',
            'time' => 'nullable|date_format:H:i',
        ]);

        Exam::create([
            'exam_name' => $request->exam_name,
            'class_ids' => json_encode($request->class_ids),
            'subject_id' => $request->subject_id,
            'teacher_id' => $request->teacher_id,
            'date' => $request->date,
            'time' => $request->time,
        ]);

        return redirect()->back()->with('success', '✅ Exam added successfully!');
    }

    public function updateExam(Request $request, Exam $exam)
    {
        $request->validate([
            'exam_name' => 'required|string|max:255',
            'class_ids' => 'required|array',
            'class_ids.*' => 'exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'date' => 'required|date',
            'time' => 'nullable|date_format:H:i',
        ]);

        $exam->update([
            'exam_name' => $request->exam_name,
            'class_ids' => json_encode($request->class_ids),
            'subject_id' => $request->subject_id,
            'teacher_id' => $request->teacher_id,
            'date' => $request->date,
            'time' => $request->time,
        ]);

        return redirect()->route('admin.exams.index')
            ->with('success', '✅ Exam updated successfully!');
    }

    public function destroyExam(Exam $exam)
    {
        $exam->delete();
        return redirect()->back()->with('delete', '🗑️ Exam deleted successfully!');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|max:1000',
        ]);

        return back()->with('success', '✅ Your message has been sent successfully!');
    }

    public function getSubjectsByClass(Request $request)
    {
        $classIds = $request->class_ids;

        if (empty($classIds)) {
            return response()->json([]);
        }

        $subjects = Subject::whereIn('class_id', $classIds)
            ->with('schoolClass')
            ->get()
            ->groupBy('subject_name')
            ->map(function ($subjectGroup) {

                $subject = $subjectGroup->first();
                return [
                    'id' => $subject->id,
                    'subject_name' => $subject->subject_name,
                    'class_name' => $subject->schoolClass ? $subject->schoolClass->class_name : 'N/A',
                    'multiple_classes' => $subjectGroup->count() > 1
                ];
            })
            ->values();

        return response()->json($subjects);
    }

    public function getTeachersBySubject(Request $request)
    {
        $subjectId = $request->subject_id;

        \Log::info('getTeachersBySubject called with subject_id: ' . $subjectId);

        if (!$subjectId) {
            \Log::info('No subject_id provided');
            return response()->json([]);
        }

        $subject = Subject::find($subjectId); 
        if (!$subject) {
            \Log::info('Subject not found with ID: ' . $subjectId);
            return response()->json([]);
        }

        \Log::info('Found subject: ' . $subject->subject_name . ', Teacher ID: ' . $subject->teacher_id);

        $teacher = Teacher::where('id', $subject->teacher_id)
            ->with('user')
            ->first();

        $teachers = [];
        if ($teacher) {
            $teachers[] = [
                'id' => $teacher->id,
                'name' => $teacher->user->name
            ];
            \Log::info('Found teacher: ' . $teacher->user->name);
        } else {
            \Log::info('No teacher found for this subject');
        }

        \Log::info('Returning teachers: ' . json_encode($teachers));

        return response()->json($teachers);
    }

    public function profile()
    {
        $admin = auth()->user();
        return view('admin.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully!');
    }


}
