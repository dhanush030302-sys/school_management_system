<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Mark;
use App\Models\Exam;
use App\Models\Attendance;
use App\Models\Timetable;

class StudentController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $students = Student::with(['user', 'class'])->get();
        $classes = SchoolClass::all();

        return view('admin.students', compact('students', 'classes'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'class_id' => 'required|exists:school_classes,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        $nextRoll = 'R' . str_pad(Student::count() + 101, 3, '0', STR_PAD_LEFT);

        Student::create([
            'user_id' => $user->id,
            'class_id' => $request->class_id,
            'roll_number' => $nextRoll,
        ]);

        return redirect()->back()->with('success', 'Student added successfully!');
    }

    public function update(Request $request, Student $student)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'class_id' => 'required|exists:school_classes,id',
        ]);

        $student->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $student->update([
            'class_id' => $request->class_id,
        ]);

        return redirect()->back()->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $student->user->delete();
        $student->delete();

        return redirect()->back()->with('success', 'Student deleted successfully!');
    }

    public function dashboard()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $subjectsCount = Subject::where('class_id', $student->class_id)->count();

        $examsCount = Exam::all()->filter(function ($exam) use ($student) {
            $classIds = is_string($exam->class_ids)
                ? json_decode($exam->class_ids, true)
                : (is_array($exam->class_ids) ? $exam->class_ids : []);

            $classIds = array_map('intval', $classIds);
            return in_array((int) $student->class_id, $classIds, true);
        })->count();

        $marksCount = Mark::where('student_id', $student->id)->count();

        $totalDays = Attendance::where('student_id', $student->id)->count();
        $presentDays = Attendance::where('student_id', $student->id)
            ->where('status', 'Present')
            ->count();

        $attendancePercentage = $totalDays > 0
            ? round(($presentDays / $totalDays) * 100, 2)
            : 0;

        return view('student.dashboard', compact(
            'student',
            'subjectsCount',
            'examsCount',
            'marksCount',
            'attendancePercentage'
        ));
    }

    public function subjects()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $subjects = Subject::with(['teacher.user', 'schoolClass'])
            ->where('class_id', $student->class_id)
            ->get();

        return view('student.subjects', compact('student', 'subjects'));
    }

    public function marks()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $marks = Mark::with(['subject'])
            ->where('student_id', $student->id)
            ->get();

        return view('student.marks', compact('marks'));
    }

    public function attendance(Request $request)
    {
        $student = Student::where('user_id', auth()->id())->firstOrFail();

        $query = Attendance::with(['subject', 'student.schoolClass'])
            ->where('student_id', $student->id);

        if ($request->filled('from_date')) {
            $query->where('date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->where('date', '<=', $request->to_date);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('period')
            ->get();

        $subjects = Subject::whereIn('id', function ($query) use ($student) {
            $query->select('subject_id')
                ->from('attendances')
                ->where('student_id', $student->id);
        })
            ->get();

        $subjectAttendance = [];

        foreach ($attendances as $attendance) {
            $subjectName = $attendance->subject->subject_name ?? 'Unknown Subject';

            if (!isset($subjectAttendance[$subjectName])) {
                $subjectAttendance[$subjectName] = [
                    'present' => 0,
                    'total' => 0,
                    'percentage' => 0
                ];
            }

            $subjectAttendance[$subjectName]['total']++;

            if ($attendance->status == 'Present') {
                $subjectAttendance[$subjectName]['present']++;
            }
        }

        foreach ($subjectAttendance as $subjectName => &$data) {
            $data['percentage'] = $data['total'] > 0
                ? round(($data['present'] / $data['total']) * 100, 2)
                : 0;
        }

        return view('student.attendance', compact('attendances', 'subjectAttendance', 'subjects'));
    }

    public function exams()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $exams = Exam::with(['subject', 'teacher'])
            ->get()
            ->filter(function ($exam) use ($student) {
                $classIds = is_array($exam->class_ids) ? $exam->class_ids : json_decode($exam->class_ids, true);
                return is_array($classIds) && in_array($student->class_id, $classIds);
            });

        return view('student.exams', compact('student', 'exams'));
    }

    public function profile()
    {
        $student = Student::with(['user', 'class'])
            ->where('user_id', Auth::id())
            ->first();

        if (!$student) {
            return back()->with('error', 'Student profile not found.');
        }

        return view('student.profile', compact('student'));
    }

    public function editProfile()
    {
        $student = Student::with('user', 'class')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('student.profile', compact('student'))->with('editMode', true);
    }

    public function updateProfile(Request $request)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'dob' => 'nullable|date',
            'gender' => 'nullable|string|max:10',
        ]);

        $student->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $student->update([
            'dob' => $request->dob,
            'gender' => $request->gender,
        ]);

        return redirect()->route('student.profile')->with('success', 'Profile updated successfully!');
    }

    public function timetable()
    {

        $student = auth()->user()->student;

        $class = $student->class;

        $timetables = Timetable::where('class_id', $class->id)
            ->with(['subject', 'teacher.user'])
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        $timeSlots = [
            '1st Period' => ['09:30:00', '10:30:00'],
            '2nd Period' => ['10:30:00', '11:30:00'],
            '3rd Period' => ['11:30:00', '12:30:00'],
            'Lunch Break' => ['12:30:00', '13:30:00'],
            '4th Period' => ['13:30:00', '14:30:00'],
            '5th Period' => ['14:30:00', '15:30:00'],
            '6th Period' => ['15:30:00', '16:30:00'],
            '7th Period' => ['16:30:00', '17:30:00'],
        ];

        return view('student.timetable', compact('class', 'timetables', 'days', 'timeSlots'));
    }
}
