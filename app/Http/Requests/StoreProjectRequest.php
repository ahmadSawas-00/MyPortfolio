<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        // هنا يمكن لاحقاً ربطها بصلاحيات الـ Admin Panel
        return true; 
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:projects,title',
            'slug' => 'required|string|max:255|unique:projects,slug',
            'type' => 'required|in:API,Web System,Mobile Backend,Microservice',
            'brief' => 'required|string|max:500',
            'technical_challenge' => 'required|string',
            'solution' => 'required|string',
            'github_url' => 'nullable|url',
            'is_featured' => 'boolean',
            'metrics' => 'nullable|array',
        ];
    }
}