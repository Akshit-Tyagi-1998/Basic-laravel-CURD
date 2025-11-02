<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::controller(StudentController::class)->group(function () {
  Route::get('/', 'allStudents')->name('welcomepage');
  Route::post('/adddata', 'addStudent');
  Route::get('/deleteuser/{id}', 'deleteStudent')->name('deletestudent');

  Route::get('/update/{id}', 'update')->name('update');
  Route::post('/updatestudent/{id}', 'updateStudent');
});


Route::get('/adduser', function () {
  return view('adduser');
});
