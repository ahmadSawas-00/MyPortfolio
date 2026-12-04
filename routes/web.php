<?php

use App\Models\Project;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // نجلب المشاريع مع التقنيات لعرضها في الواجهة
    $projects = Project::with('technologies')->where('is_featured', true)->latest()->get();
    return view('portfolio', compact('projects'));
});

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar', 'tr', 'de', 'pt'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
});