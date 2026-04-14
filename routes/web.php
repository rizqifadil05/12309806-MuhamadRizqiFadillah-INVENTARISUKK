<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\BorrowedItemController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Staff\BorrowedItemController as StaffBorrowedItemController;
use App\Http\Controllers\Staff\ItemController as StaffItemController;
use App\Http\Controllers\Staff\ReturnedItemController as StaffReturnedItemController;
use App\Http\Controllers\Staff\UserController as StaffUserController;

Route::get('/', function () {
    return view('landing');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        } else {
            return redirect('/staff/dashboard');
        }
    }

    return back()->with('error', 'Email atau password salah');
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/create', [CategoryController::class, 'create']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
    Route::get('/categories/export', [CategoryController::class, 'export']);

    Route::get('/items', [ItemController::class, 'index']);
    Route::get('/items/create', [ItemController::class, 'create']);
    Route::post('/items', [ItemController::class, 'store']);
    Route::get('/items/{id}/edit', [ItemController::class, 'edit']);
    Route::put('/items/{id}', [ItemController::class, 'update']);
    Route::delete('/items/{id}', [ItemController::class, 'destroy']);
    Route::get('/items/export', [ItemController::class, 'export']);

    Route::get('/users/admin', [UserController::class, 'adminIndex']);
    Route::get('/users/admin/create', [UserController::class, 'adminCreate']);
    Route::post('/users/admin', [UserController::class, 'adminStore']);
    Route::get('/users/admin/{id}/edit', [UserController::class, 'adminEdit']);
    Route::put('/users/admin/{id}', [UserController::class, 'adminUpdate']);
    Route::delete('/users/admin/{id}', [UserController::class, 'adminDestroy']);
    Route::get('/users/admin/export', [UserController::class, 'adminExport']);

    Route::get('/users/staff', [UserController::class, 'staffIndex']);
    Route::get('/users/staff/create', [UserController::class, 'staffCreate']);
    Route::post('/users/staff', [UserController::class, 'staffStore']);
    Route::get('/users/staff/{id}/edit', [UserController::class, 'staffEdit']);
    Route::put('/users/staff/{id}', [UserController::class, 'staffUpdate']);
    Route::delete('/users/staff/{id}', [UserController::class, 'staffDestroy']);
    Route::get('/users/staff/export', [UserController::class, 'staffExport']);

    Route::get('/borrowed-items', [BorrowedItemController::class, 'index']);
});

Route::prefix('staff')->middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    });

    Route::get('/items', [StaffItemController::class, 'index']);

    Route::get('/borrowed-items', [StaffBorrowedItemController::class, 'index']);
    Route::get('/borrowed-items/create', [StaffBorrowedItemController::class, 'create']);
    Route::post('/borrowed-items', [StaffBorrowedItemController::class, 'store']);
    Route::delete('/borrowed-items/{id}', [StaffBorrowedItemController::class, 'destroy']);
    Route::get('/borrowed-items/export', [StaffBorrowedItemController::class, 'export']);

    Route::get('/returned-items', [StaffReturnedItemController::class, 'index']);
    Route::get('/returned-items/create', [StaffReturnedItemController::class, 'create']);
    Route::post('/returned-items', [StaffReturnedItemController::class, 'store']);
    Route::delete('/returned-items/{id}', [StaffReturnedItemController::class, 'destroy']);
    Route::get('/returned-items/export', [StaffReturnedItemController::class, 'export']);

    Route::get('/users/staff', [StaffUserController::class, 'index']);
    Route::get('/users/staff/create', [StaffUserController::class, 'create']);
    Route::post('/users/staff', [StaffUserController::class, 'store']);
    Route::get('/users/staff/{id}/edit', [StaffUserController::class, 'edit']);
    Route::put('/users/staff/{id}', [StaffUserController::class, 'update']);
    Route::delete('/users/staff/{id}', [StaffUserController::class, 'destroy']);
    Route::get('/users/staff/export', [StaffUserController::class, 'export']);
});
