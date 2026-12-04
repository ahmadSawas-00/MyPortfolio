<?php


use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;

Route::prefix('v1')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project:slug}', [ProjectController::class, 'show']);
    Route::post('/chat', [ChatbotController::class, 'chat']);
    
    // مسار سريع لجلب كل التقنيات لفلترتها في الواجهة الأمامية لاحقاً
    Route::get('/technologies', function () {
        return \App\Models\Technology::all();
    });
});
