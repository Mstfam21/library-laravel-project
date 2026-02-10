<?php

use App\Http\Controllers\Borrow\BorrowController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Employee\EmployeeController;
use App\Http\Controllers\Hall\HallController;
use App\Http\Controllers\Lecture\LectureController;
use App\Http\Controllers\LectureCategoryController\LectureCategoryController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Storage\StorageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('halls', HallController::class);

Route::apiResource('storages', StorageController::class);

Route::apiResource('employees', EmployeeController::class);

Route::apiResource('members', MemberController::class);

Route::apiResource('categories', CategoryController::class);

Route::apiResource('lectures', LectureController::class);

Route::apiResource('borrows', BorrowController::class);


Route::put('/borrows/{borrow}/return', [BorrowController::class, 'returnBorrow']);



