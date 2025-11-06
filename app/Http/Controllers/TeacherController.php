<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Mark;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Timetable;

class TeacherController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:teacher']);
    }

    public function dashboard()
    {
        $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

        $subjects = Subject::where('teacher_id', $teacher->id)->with('schoolClass')->get();
        $students = Student::whereIn('class_id', $subjects->pluck('class_id'))->get();
        $marks = Mark::whereIn('subject_id', $subjects->pluck('id'))->get();
        $attendances = Attendance::where('teacher_id', $teacher->id)->get();

        return view('teacher.dashboard', [
            'teacher' => $teacher,
            'subjectsCount' => $subjects->count(),
            'studentCount' => $students->count(),
            'marksCount' => $marks->count(),
            'attendanceCount' => $attendances->count(),
        ]);
    }

    public function subjects()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $subjects = Subject::where('teacher_id', $teacher->id)->with('schoolClass')->get();
        return view('teacher.subjects', compact('subjects'));
    }

    public function storeSubject(Request $request)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'subject_name' => 'required|string|max:255',
            'class_id' => [
                'required',
                'exists:school_classes,id',
                Rule::unique('subjects')->where(function ($query) use ($teacher, $request) {
                    return $query->where('teacher_id', $teacher->id)
                        ->where('class_id', $request->class_id);
                }),
            ],
        ], [
            'class_id.unique' => 'You have already assigned this class to a subject.',
        ]);

        Subject::create([
            'subject_name' => $request->subject_name,
            'class_id' => $request->class_id,
            'teacher_id' => $teacher->id,
        ]);

        return back()->with('success', '✅ Subject added successfully!');
    }

    public function updateSubject(Request $request, Subject $subject)
    {
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'class_id' => 'required|exists:school_classes,id',
        ]);

        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();

        $subject->update([
            'subject_name' => $request->subject_name,
            'class_id' => $request->class_id,
            'teacher_id' => $teacher->id,
        ]);

        return back()->with('success', '✅ Subject updated successfully!');
    }

    public function destroySubject(Subject $subject)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        if ($subject->teacher_id !== $teacher->id) {
            return back()->with('error', 'You cannot delete this subject!');
        }

        $subject->delete();
        return back()->with('success', '✅ Subject deleted successfully!');
    }

    public function students(Request $request)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $subjects = Subject::where('teacher_id', $teacher->id)->with('schoolClass')->get();
        $classIds = $subjects->pluck('class_id')->unique();

        $students = Student::whereIn('class_id', $classIds)->with('user', 'schoolClass')->get();
        $classes = $subjects->map(fn($s) => $s->schoolClass)->unique('id');

        return view('teacher.students', compact('students', 'classes'));
    }

    public function getStudentsByClass(Request $request)
    {
        $classId = $request->get('class_id');

        $students = Student::with('user')
            ->where('class_id', $classId)
            ->get()
            ->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->user->name ?? 'N/A',
                    'roll_number' => $student->roll_number ?? 'N/A'
                ];
            });

        return response()->json([
            'success' => true,
            'students' => $students
        ]);
    }
    public function marks()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();

        $subjects = Subject::where('teacher_id', $teacher->id)->get();

        $classes = SchoolClass::where(function ($query) use ($teacher) {
            $query->whereHas('timetables', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })->orWhereHas('subjects', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            });
        })->get();

        $classIds = $classes->pluck('id')->toArray();
        $students = Student::with(['schoolClass', 'user'])
            ->whereIn('class_id', $classIds)
            ->get();

        $subjectIds = $subjects->pluck('id')->toArray();
        $marks = Mark::with(['student.user', 'subject', 'student.schoolClass'])
            ->whereIn('subject_id', $subjectIds)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('teacher.marks', compact('subjects', 'classes', 'students', 'marks'));
    }

    public function createMarks()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();

        $subjects = Subject::where('teacher_id', $teacher->id)->get();

        $students = Student::with(['schoolClass', 'user'])->get();

        $uniqueClasses = $students->pluck('schoolClass.class_name')->unique();
        logger('Available classes: ' . $uniqueClasses->implode(', '));

        foreach ($students as $student) {
            $className = $student->schoolClass->class_name ?? 'N/A';
            logger("Student: {$student->user->name}, Class: {$className}, Class ID: {$student->class_id}");
        }

        return view('teacher.marks.create', compact('subjects', 'students'));
    }

    public function storeMarks(Request $request)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => [
                'required',
                'exists:subjects,id',
                Rule::exists('subjects', 'id')->where(function ($query) use ($teacher) {
                    return $query->where('teacher_id', $teacher->id);
                }),
            ],
            'exam_type' => 'required|string|max:255',
            'marks_obtained' => 'required|numeric|min:0|max:100',
            'total_marks' => 'required|numeric|min:0|max:100|gte:marks_obtained',

        ], [
            'total_marks.gte' => 'Total marks must be greater than or equal to marks obtained.',
            'marks_obtained.min' => 'Marks obtained cannot be negative.',
            'marks_obtained.max' => 'Marks obtained cannot exceed 100.',
            'total_marks.min' => 'Total marks must be at least 0.',
            'total_marks.max' => 'Total marks cannot exceed 100.',
            'subject_id.exists' => 'You can only enter marks for subjects you teach.',
        ]);

        $student = Student::findOrFail($request->student_id);
        $subject = Subject::findOrFail($request->subject_id);

        if ($student->class_id != $subject->class_id) {
            return back()->withErrors([
                'student_id' => 'Selected student does not belong to the class of this subject.'
            ])->withInput();
        }

        Mark::create([
            'student_id' => $request->student_id,
            'subject_id' => $request->subject_id,
            'class_id' => $student->class_id,
            'teacher_id' => $teacher->id,
            'exam_type' => $request->exam_type,
            'marks_obtained' => $request->marks_obtained,
            'total_marks' => $request->total_marks,

        ]);

        return redirect()->route('teacher.marks')->with('success', '✅ Marks added successfully!');
    }

    public function updateMark(Request $request, Mark $mark)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();

        $subject = $mark->subject;
        $canEdit = $mark->teacher_id === $teacher->id ||
            ($subject && $subject->teacher_id === $teacher->id);

        if (!$canEdit) {
            return back()->with('error', 'You cannot update this mark!');
        }

        $request->validate([
            'exam_type' => 'required|string|max:255',
            'marks_obtained' => 'required|numeric|min:0|max:100',
            'total_marks' => 'required|numeric|min:0|max:100|gte:marks_obtained',

        ], [
            'total_marks.gte' => 'Total marks must be greater than or equal to marks obtained.',
        ]);

        $mark->update([
            'exam_type' => $request->exam_type,
            'marks_obtained' => $request->marks_obtained,
            'total_marks' => $request->total_marks,

        ]);

        return back()->with('success', '✅ Marks updated successfully!');
    }

    public function destroyMark($id)
    {
        try {
            $mark = Mark::findOrFail($id);
            $mark->delete();

            return redirect()->route('teacher.marks')
                ->with('success', 'Mark deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->route('teacher.marks')
                ->with('error', 'Error deleting mark: ' . $e->getMessage());
        }
    }

    public function getStudentDetails($studentId)
    {
        $student = Student::with(['schoolClass', 'user'])->findOrFail($studentId);

        return response()->json([
            'class_id' => $student->class_id,
            'class_name' => $student->schoolClass->class_name ?? 'N/A',
            'student_name' => $student->user->name ?? 'N/A'
        ]);
    }

    public function attendance(Request $request)
    {
        $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

        $subjects = Subject::where('teacher_id', $teacher->id)->with('schoolClass')->get();
        $classes = $subjects->pluck('schoolClass')->unique('id');

        $selectedClassId = $request->get('class_id') ?? ($classes->first()->id ?? null);
        $selectedClass = $classes->where('id', $selectedClassId)->first();

        $students = collect();
        $attendances = collect();

        if ($selectedClass) {
            $students = Student::with('user')->where('class_id', $selectedClass->id)->get();

            $attendances = Attendance::with(['student.user', 'subject', 'student.schoolClass'])
                ->where('class_id', $selectedClass->id)
                ->where('teacher_id', $teacher->id)
                ->orderBy('date', 'desc')
                ->orderBy('period')
                ->get();
        }

        $periods = [
            '1st Period' => '09:30 - 10:30',
            '2nd Period' => '10:30 - 11:30',
            '3rd Period' => '11:30 - 12:30',
            '4th Period' => '13:30 - 14:30',
            '5th Period' => '14:30 - 15:30',
            '6th Period' => '15:30 - 16:30',
            '7th Period' => '16:30 - 17:30',
        ];

        return view('teacher.attendance', compact(
            'classes',
            'selectedClass',
            'students',
            'attendances',
            'subjects',
            'periods'
        ));
    }
    public function saveAttendance(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'period' => 'required|string',
            'attendance_date' => 'required|date',
            'attendance_data' => 'required|json'
        ]);

        $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

        try {
            $subjectAssignment = Subject::where('id', $request->subject_id)
                ->where('teacher_id', $teacher->id)
                ->where('class_id', $request->class_id)
                ->exists();

            if (!$subjectAssignment) {
                return redirect()->back()
                    ->with('error', 'You are not assigned to teach this subject in this class!')
                    ->withInput();
            }

            $existingAttendance = Attendance::where('class_id', $request->class_id)
                ->where('subject_id', $request->subject_id)
                ->where('period', $request->period)
                ->where('date', $request->attendance_date)
                ->exists();

            if ($existingAttendance) {
                return redirect()->back()
                    ->with('error', 'Attendance already marked for ' . $request->period . ' on ' . $request->attendance_date . '!')
                    ->withInput();
            }

            $attendanceData = json_decode($request->attendance_data, true);

            foreach ($attendanceData as $studentId => $status) {
                Attendance::create([
                    'student_id' => $studentId,
                    'class_id' => $request->class_id,
                    'subject_id' => $request->subject_id,
                    'teacher_id' => $teacher->id,
                    'period' => $request->period,
                    'date' => $request->attendance_date,
                    'status' => ucfirst($status)
                ]);
            }

            return redirect()->route('teacher.attendance', ['class_id' => $request->class_id])
                ->with('success', 'Attendance recorded successfully for ' . $request->period . '!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error saving attendance: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function updateAttendance(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'period' => 'required|string',
            'status' => 'required|in:Present,Absent,Late'
        ]);

        try {
            $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

            $attendance = Attendance::where('id', $id)
                ->where('teacher_id', $teacher->id)
                ->firstOrFail();

            $subjectAssignment = \App\Models\Subject::where('id', $attendance->subject_id)
                ->where('teacher_id', $teacher->id)
                ->where('class_id', $attendance->class_id)
                ->exists();

            if (!$subjectAssignment) {
                return redirect()->back()
                    ->with('error', 'You are not assigned to teach this subject in this class!')
                    ->withInput();
            }

            $duplicateCheck = Attendance::where('class_id', $attendance->class_id)
                ->where('subject_id', $attendance->subject_id)
                ->where('period', $request->period)
                ->where('date', $request->date)
                ->where('student_id', '!=', $attendance->student_id)
                ->where('id', '!=', $id)
                ->exists();

            if ($duplicateCheck) {
                return redirect()->back()
                    ->with('error', 'Another student already has attendance marked for ' . $request->period . ' on ' . $request->date . '!')
                    ->withInput();
            }

            $attendance->update([
                'date' => $request->date,
                'period' => $request->period,
                'status' => $request->status
            ]);

            return redirect()->route('teacher.attendance', ['class_id' => $attendance->class_id])
                ->with('success', 'Attendance updated successfully!');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()
                ->with('error', 'Attendance record not found or you do not have permission to edit it.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating attendance: ' . $e->getMessage());
        }
    }

    public function destroyAttendance($id)
    {
        try {
            $teacher = Teacher::where('user_id', auth()->id())->firstOrFail();

            $attendance = Attendance::where('id', $id)
                ->where('teacher_id', $teacher->id)
                ->firstOrFail();

            $attendance->delete();

            return redirect()->route('teacher.attendance', ['class_id' => request('class_id')])
                ->with('success', 'Attendance record deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting attendance record: ' . $e->getMessage());
        }
    }

    public function timetable()
    {
        $teacher = auth()->user()->teacher;

        $timetables = Timetable::where('teacher_id', $teacher->id)
            ->with(['class', 'subject'])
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

        return view('teacher.timetable', compact('teacher', 'timetables', 'days', 'timeSlots'));
    }

    public function profile()
    {
        $teacher = Teacher::with('user', 'subject')->where('user_id', auth()->id())->firstOrFail();
        return view('teacher.profile', compact('teacher'));
    }

    public function editProfile()
    {
        $teacher = Teacher::with('user', 'subject')->where('user_id', auth()->id())->firstOrFail();
        return view('teacher.edit-profile', compact('teacher'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => [
                'nullable',
                'regex:/^(\+91[\-\s]?)?(?!(\d)\1{9})[6-9]\d{9}$/',
                'unique:teachers,phone,' . optional($user->teacher)->id,
            ],
            'subject_specialization' => 'required|string|max:100',
        ], [
            'subject_specialization.required' => 'Subject specialization is required.',
            'phone.regex' => 'Enter a valid Indian mobile number.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email']
        ]);

        if ($user->role === 'teacher') {
            $user->teacher->update([
                'phone' => $validated['phone'],
                'subject_specialization' => $validated['subject_specialization']
            ]);
        }

        return redirect()->route('teacher.profile')->with('success', '✅ Profile updated successfully!');
    }
}
