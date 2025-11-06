<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Admin\TimetableController;

Route::get('/', fn() => view('welcome'))->name('home');
Route::get('/about', fn() => view('about'))->name('about');

Route::post('/contact-submit', [AdminController::class, 'contactSubmit'])->name('contact.submit');

Route::get('/register', [RegisterController::class, 'create'])->name('register.create');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/subjects', [StudentController::class, 'subjects'])->name('subjects');
    Route::get('/marks', [StudentController::class, 'marks'])->name('marks');
    Route::get('/attendance', [StudentController::class, 'attendance'])->name('attendance');
    Route::get('/exams', [StudentController::class, 'exams'])->name('exams');

    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [StudentController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update', [StudentController::class, 'updateProfile'])->name('profile.update');

    Route::get('/timetable', [StudentController::class, 'timetable'])->name('timetable');
});

Route::prefix('teacher')->middleware(['auth', 'role:teacher'])->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');

    Route::get('/students/by-class', [TeacherController::class, 'getStudentsByClass'])->name('students.by-class');

    Route::get('/subjects', [TeacherController::class, 'subjects'])->name('subjects');
    Route::post('/subjects', [TeacherController::class, 'storeSubject'])->name('subjects.store');
    Route::put('/subjects/{subject}', [TeacherController::class, 'updateSubject'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [TeacherController::class, 'destroySubject'])->name('subjects.destroy');

    Route::get('/students', [TeacherController::class, 'students'])->name('students');
    Route::post('/students/assign', [TeacherController::class, 'assignStudents'])->name('students.assign');
    Route::put('/students/{student}', [TeacherController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [TeacherController::class, 'destroyStudent'])->name('students.destroy');

    Route::get('/marks', [TeacherController::class, 'marks'])->name('marks');
    Route::get('/marks/entry', [TeacherController::class, 'marksEntry'])->name('marks.entry');
    Route::post('/marks', [TeacherController::class, 'storeMarks'])->name('marks.store');
    Route::put('/marks/{mark}', [TeacherController::class, 'updateMark'])->name('marks.update');
    Route::delete('/marks/{mark}', [TeacherController::class, 'destroyMark'])->name('marks.destroy');

    Route::get('/attendance', [TeacherController::class, 'attendance'])->name('attendance');
    Route::post('/attendance/save', [TeacherController::class, 'saveAttendance'])->name('attendance.save');
    Route::get('/attendance/fetch', [TeacherController::class, 'fetchAttendance'])->name('attendance.fetch');
    Route::put('/attendance/{id}', [TeacherController::class, 'updateAttendance'])->name('attendance.update');
    Route::delete('/attendance/{id}', [TeacherController::class, 'destroyAttendance'])->name('attendance.destroy');

    Route::get('/timetable', [TeacherController::class, 'timetable'])->name('timetable');
    Route::get('/timetable/manage', [TeacherController::class, 'manageTimetable'])->name('timetable.manage');
    Route::post('/timetable/save', [TeacherController::class, 'saveTimetable'])->name('timetable.save');

    Route::get('/profile', [TeacherController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [TeacherController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update', [TeacherController::class, 'updateProfile'])->name('profile.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers.index');
    Route::post('/teachers', [AdminController::class, 'storeTeacher'])->name('teachers.store');
    Route::put('/teachers/{teacher}', [AdminController::class, 'updateTeacher'])->name('teachers.update');
    Route::delete('/teachers/{teacher}', [AdminController::class, 'destroyTeacher'])->name('teachers.destroy');

    Route::get('/exams', [AdminController::class, 'exams'])->name('exams.index');
    Route::post('/exams', [AdminController::class, 'storeExam'])->name('exams.store');
    Route::get('/exams/{id}/edit', [AdminController::class, 'editExam'])->name('exams.edit');
    Route::put('/exams/{exam}', [AdminController::class, 'updateExam'])->name('exams.update');
    Route::delete('/exams/{exam}', [AdminController::class, 'destroyExam'])->name('exams.destroy');

    Route::get('/classes', [AdminController::class, 'classes'])->name('classes.index');
    Route::post('/classes', [AdminController::class, 'storeClass'])->name('classes.store');
    Route::put('/classes/{class}', [AdminController::class, 'updateClass'])->name('classes.update');
    Route::delete('/classes/{class}', [AdminController::class, 'destroyClass'])->name('classes.destroy');

    Route::get('/subjects', [AdminController::class, 'subjects'])->name('subjects.index');
    Route::post('/subjects', [AdminController::class, 'storeSubject'])->name('subjects.store');
    Route::put('/subjects/{subject}', [AdminController::class, 'updateSubject'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [AdminController::class, 'destroySubject'])->name('subjects.destroy');

    Route::get('/timetable', [TimetableController::class, 'index'])->name('timetable.index');
    Route::post('/timetable', [TimetableController::class, 'store'])->name('timetable.store');
    Route::get('/timetable/{id}/edit', [TimetableController::class, 'edit'])->name('timetable.edit');
    Route::put('/timetable/{id}', [TimetableController::class, 'update'])->name('timetable.update');
    Route::delete('/timetable/{id}', [TimetableController::class, 'destroy'])->name('timetable.destroy');

    Route::get('/timetable/class/{classId}', [TimetableController::class, 'classTimetable'])->name('class.timetable');
    Route::get('/timetable/teacher/{teacherId}', [TimetableController::class, 'teacherTimetable'])->name('teacher.timetable');

    Route::get('/timetable/class-wise', [TimetableController::class, 'classWiseTimetable'])->name('timetable.class-wise');

    Route::get('/get-subjects-by-class', [AdminController::class, 'getSubjectsByClass'])->name('getSubjectsByClass');
    Route::get('/get-teachers-by-subject', [AdminController::class, 'getTeachersBySubject'])->name('getTeachersBySubject');

    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
});