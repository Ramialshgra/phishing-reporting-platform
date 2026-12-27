<?php

use App\Http\Controllers\ReportController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// 1. مسار تسجيل الدخول لإصدار الـ Token (للمسؤول Admin)
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'بيانات الدخول غير صحيحة'], 401);
    }

    $token = $user->createToken('admin-token')->plainTextToken;

    return response()->json([
        'message' => 'تم تسجيل الدخول بنجاح',
        'token' => $token,
    ]);
});

// 2. مسارات عامة (متاحة للجميع: عرض البلاغات وإرسال بلاغ جديد)
Route::get('/reports', [ReportController::class, 'index']);
Route::get('/reports/{report}', [ReportController::class, 'show']);
Route::post('/reports', [ReportController::class, 'store']);

// 3. مسارات محمية (مسموحة فقط لمن يحمل Token صالح: التعديل والحذف)
Route::middleware('auth:sanctum')->group(function () {
    Route::put('/reports/{report}', [ReportController::class, 'update']);
    Route::delete('/reports/{report}', [ReportController::class, 'destroy']);
});
