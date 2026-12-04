<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Resources\ProjectResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Project::with('technologies')->latest();

        // 1. الفلترة حسب التقنية (مثال: ?tech=laravel)
        if ($request->has('tech')) {
            $query->whereHas('technologies', function ($q) use ($request) {
                $q->where('name', strtolower($request->tech));
            });
        }

        // 2. البحث النصي الذكي في العنوان أو التحدي التقني (مثال: ?search=api)
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                ->orWhere('technical_challenge', 'LIKE', "%{$searchTerm}%");
            });
        }

        // جلب النتائج مع تقسيم الصفحات (Pagination) كأفضل ممارسة
        return ProjectResource::collection($query->paginate(10));
    }

    public function show(Project $project): ProjectResource
    {
        // جلب المشروع مع تقنياته
        $project->load('technologies');
        return new ProjectResource($project);
    }
}