<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Timetable;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;

class TimetableController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::all();
        $subjects = Subject::all()->unique('subject_name')->values();
        $teachers = Teacher::all();
        $timetables = Timetable::with(['class', 'subject', 'teacher.user'])->get();

        return view('admin.timetable.index', compact('classes', 'subjects', 'teachers', 'timetables'));
    }

    public function store(Request $request)
    {
        $periodTimes = [
            '1st Period' => ['09:30:00', '10:30:00'],
            '2nd Period' => ['10:30:00', '11:30:00'],
            '3rd Period' => ['11:30:00', '12:30:00'],
            '4th Period' => ['13:30:00', '14:30:00'],
            '5th Period' => ['14:30:00', '15:30:00'],
            '6th Period' => ['15:30:00', '16:30:00'],
            '7th Period' => ['16:30:00', '17:30:00'],
        ];

        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|string',
            'period' => 'required|string|in:1st Period,2nd Period,3rd Period,4th Period,5th Period,6th Period,7th Period',
        ]);

        $selectedPeriod = $request->period;
        $startTime = $periodTimes[$selectedPeriod][0] ?? null;
        $endTime = $periodTimes[$selectedPeriod][1] ?? null;

        if (!$startTime || !$endTime) {
            return back()->withErrors(['period' => 'Invalid period selected.'])->withInput();
        }

        $teacherConflict = Timetable::where('teacher_id', $request->teacher_id)
            ->where('day', $request->day)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            })
            ->exists();

        if ($teacherConflict) {
            $existing = Timetable::where('teacher_id', $request->teacher_id)
                ->where('day', $request->day)
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                            ->where('end_time', '>', $startTime);
                    });
                })
                ->first();

            $className = $existing->class->class_name ?? 'Unknown Class';
            $subjectName = $existing->subject->subject_name ?? 'Unknown Subject';
            return back()->withErrors([
                'teacher_id' => "❌ Conflict! This teacher already has {$subjectName} for class {$className} scheduled during this time on {$request->day}.",
            ])->withInput();
        }

        $classConflict = Timetable::where('class_id', $request->class_id)
            ->where('day', $request->day)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            })
            ->exists();

        if ($classConflict) {
            $existing = Timetable::where('class_id', $request->class_id)
                ->where('day', $request->day)
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                            ->where('end_time', '>', $startTime);
                    });
                })
                ->first();

            $subjectName = $existing->subject->subject_name ?? 'Unknown Subject';
            $teacherName = $existing->teacher->user->name ?? 'Unknown Teacher';
            return back()->withErrors([
                'class_id' => "⚠️ Conflict! This class already has {$subjectName} with {$teacherName} scheduled during this time on {$request->day}.",
            ])->withInput();
        }

        Timetable::create([
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'teacher_id' => $request->teacher_id,
            'day' => $request->day,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        return back()->with('success', '✅ Timetable entry added successfully!');
    }

    public function edit($id)
    {
        $timetable = Timetable::findOrFail($id);
        $classes = SchoolClass::all();
        $subjects = Subject::all()->unique('subject_name')->values();
        $teachers = Teacher::all();

        $periodName = $this->getPeriodName($timetable->start_time, $timetable->end_time);

        return view('admin.timetable.edit', compact('timetable', 'classes', 'subjects', 'teachers', 'periodName'));
    }

    private function getPeriodName($startTime, $endTime)
    {
        $start = \Carbon\Carbon::parse($startTime)->format('H:i:s');
        $end = \Carbon\Carbon::parse($endTime)->format('H:i:s');

        $periods = [
            '1st Period' => ['09:30:00', '10:30:00'],
            '2nd Period' => ['10:30:00', '11:30:00'],
            '3rd Period' => ['11:30:00', '12:30:00'],
            '4th Period' => ['13:30:00', '14:30:00'],
            '5th Period' => ['14:30:00', '15:30:00'],
            '6th Period' => ['15:30:00', '16:30:00'],
            '7th Period' => ['16:30:00', '17:30:00'],
        ];

        foreach ($periods as $period => $times) {
            if ($start === $times[0] && $end === $times[1]) {
                return $period;
            }
        }

        return '1st Period';
    }

    public function update(Request $request, $id)
    {
        $periodTimes = [
            '1st Period' => ['09:30:00', '10:30:00'],
            '2nd Period' => ['10:30:00', '11:30:00'],
            '3rd Period' => ['11:30:00', '12:30:00'],
            '4th Period' => ['13:30:00', '14:30:00'],
            '5th Period' => ['14:30:00', '15:30:00'],
            '6th Period' => ['15:30:00', '16:30:00'],
            '7th Period' => ['16:30:00', '17:30:00'],
        ];

        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|string',
            'period' => 'required|string|in:1st Period,2nd Period,3rd Period,4th Period,5th Period,6th Period,7th Period',
        ]);

        $timetable = Timetable::findOrFail($id);

        $selectedPeriod = $request->period;
        $startTime = $periodTimes[$selectedPeriod][0] ?? null;
        $endTime = $periodTimes[$selectedPeriod][1] ?? null;

        if (!$startTime || !$endTime) {
            return back()->withErrors(['period' => 'Invalid period selected.'])->withInput();
        }

        $teacherConflict = Timetable::where('teacher_id', $request->teacher_id)
            ->where('day', $request->day)
            ->where('id', '!=', $id)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            })
            ->exists();

        if ($teacherConflict) {
            return back()->withErrors([
                'teacher_id' => "❌ Conflict! This teacher already has a class scheduled during this time on {$request->day}.",
            ])->withInput();
        }

        $classConflict = Timetable::where('class_id', $request->class_id)
            ->where('day', $request->day)
            ->where('id', '!=', $id)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            })
            ->exists();

        if ($classConflict) {
            return back()->withErrors([
                'class_id' => "⚠️ Conflict! This class already has another subject scheduled during this time on {$request->day}.",
            ])->withInput();
        }

        $timetable->update([
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'teacher_id' => $request->teacher_id,
            'day' => $request->day,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        return redirect()->route('admin.timetable.index')->with('success', '✅ Timetable entry updated successfully!');
    }

    public function destroy($id)
    {
        Timetable::findOrFail($id)->delete();
        return back()->with('success', 'Timetable entry deleted!');
    }

    public function classWiseTimetable()
    {
        $classes = SchoolClass::all();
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

        $allTimetables = Timetable::with(['class', 'subject', 'teacher.user'])
            ->get()
            ->groupBy('class_id');

        return view('admin.timetable.class-wise', compact('classes', 'days', 'timeSlots', 'allTimetables'));
    }
    
    public function teacherTimetable($teacherId)
    {
        $teacher = Teacher::with('user')->findOrFail($teacherId);
        $timetables = Timetable::where('teacher_id', $teacherId)
            ->with(['class', 'subject'])
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        $timeSlots = [
            '1st Period' => ['09:30', '10:30'],
            '2nd Period' => ['10:30', '11:30'],
            '3rd Period' => ['11:30', '12:30'],
            '4th Period' => ['12:30', '13:30'],
            '5th Period' => ['13:30', '14:30'],
            '6th Period' => ['14:30', '15:30'],
            '7th Period' => ['15:30', '16:30'],
            '8th Period' => ['16:30', '17:30'],
        ];

        return view('admin.timetable.teacher-view', compact('teacher', 'timetables', 'days', 'timeSlots'));
    }

}