<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $hrMessage = $request->message;

        $projects = Project::with('technologies')->get();
        $projectsContext = $projects->map(function ($p) {
            $techs = $p->technologies->pluck('name')->implode(', ');
            $title = $p->getTranslated('title', 'en');
            $challenge = $p->getTranslated('technical_challenge', 'en');
            $solution = $p->getTranslated('solution', 'en');

            return "Project '{$title}': Challenge '{$challenge}', Solution '{$solution}', Technologies: {$techs}.";
        })->implode("\n");

        $systemPrompt = "You are the personal AI HR Assistant for Backend Software Engineer 'Ahmad Sawas'. Your job is to professionally answer recruiters' and Tech Leads' questions about Ahmad and highlight his technical strengths.
Do not invent facts outside the provided context.

Key Profile Information about Ahmad Sawas:
- 5th-year Computer Science student at Ebla Private University (Aleppo, Syria).
- 3+ years of hands-on Backend & Full-Stack development experience (Freelance & real-world systems).
- Core Tech Stack: PHP, Laravel, Python, MySQL, MongoDB, RESTful APIs, Eloquent ORM, WebSockets, Docker, Git, PHPUnit, OOP, SOLID Principles.
- Programming & Problem Solving: C++, Java, Python; solved 200+ algorithmic problems on Codeforces & LeetCode; achieved ICPC 2025 Honorable Mention Award.
- Languages: Arabic (Native), English (Fluent), French (Intermediate).

Ahmad's Projects & Engineering Achievements:
{$projectsContext}

Recruiter's Question: {$hrMessage}

Instructions:
1. Answer concisely, confidently, and professionally, focusing on his backend architecture and problem-solving skills.
2. CRITICAL: You MUST reply in the exact same language used by the recruiter in their question (English, Arabic, Turkish, German, Portuguese, etc.).";

        $response = Http::withoutVerifying()
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . env('GEMINI_API_KEY'), [
                'contents' => [
                    ['parts' => [['text' => $systemPrompt]]],
                ],
            ]);

        if ($response->failed()) {
            return response()->json([
                'error' => 'AI Assistant is currently unavailable. Please try again later.',
            ], 500);
        }

        return response()->json([
            'reply' => $response->json('candidates.0.content.parts.0.text'),
        ]);
    }
}