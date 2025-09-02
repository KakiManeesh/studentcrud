<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\StudentController;

Route::resource('students', StudentController::class);

use Illuminate\Http\Request;
use App\Models\Student;

// Show form + list
Route::get('/student-form', function () {
    $students = Student::all();
    return view('student-form', compact('students'));
});

// Store new student
Route::post('/student-form', function (Request $request) {
    Student::create($request->all());
    return redirect('/student-form');
});

// Show edit form
Route::get('/student-form/edit/{id}', function ($id) {
    $student = Student::findOrFail($id);
    return view('student-edit', compact('student'));
});

// Update student
Route::post('/student-form/edit/{id}', function (Request $request, $id) {
    $student = Student::findOrFail($id);
    $student->update($request->all());
    return redirect('/student-form');
});

// Delete student
Route::get('/student-form/delete/{id}', function ($id) {
    $student = Student::findOrFail($id);
    $student->delete();
    return redirect('/student-form');
});
