<?php

namespace App\Jobs;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnalyzeProjectWithAI implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Project $project;
    public string $githubUsername;
    public string $repoName;

    public function __construct(Project $project, string $githubUsername, string $repoName)
    {
        $this->project = $project;
        $this->githubUsername = $githubUsername;
        $this->repoName = $repoName;
    }

    public function handle(): void
    {
        $readmeResponse = Http::withoutVerifying()
            ->withHeaders(['Accept' => 'application/vnd.github.v3+json'])
            ->get("https://api.github.com/repos/{$this->githubUsername}/{$this->repoName}/readme");

        if ($readmeResponse->failed()) {
            return;
        }

        $readmeContent = base64_decode($readmeResponse->json('content'));
        if (empty(trim($readmeContent))) {
            return;
        }

        $prompt = "You are a Senior Backend Architect. Read this project README and produce a concise summary in 5 languages: English (en), Arabic (ar), Turkish (tr), German (de), and Portuguese (pt).
Return ONLY valid JSON with this exact structure:
{
  \"brief\": {\"en\": \"...\", \"ar\": \"...\", \"tr\": \"...\", \"de\": \"...\", \"pt\": \"...\"},
  \"challenge\": {\"en\": \"...\", \"ar\": \"...\", \"tr\": \"...\", \"de\": \"...\", \"pt\": \"...\"},
  \"solution\": {\"en\": \"...\", \"ar\": \"...\", \"tr\": \"...\", \"de\": \"...\", \"pt\": \"...\"}
}
README content: " . mb_substr($readmeContent, 0, 4000);

        $aiResponse = Http::withoutVerifying()
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . env('GEMINI_API_KEY'), [
                'contents' => [['parts' => [['text' => $prompt]]]],
            ]);

        if ($aiResponse->successful()) {
            try {
                $text = $aiResponse->json('candidates.0.content.parts.0.text');
                $text = str_replace(['```json', '```'], '', $text);
                $result = json_decode(trim($text), true);

                if (isset($result['challenge']['en']) && isset($result['solution']['en'])) {
                    $langs = ['en', 'ar', 'tr', 'de', 'pt'];
                    $brief = $this->project->brief ?? [];
                    $challenge = $this->project->technical_challenge ?? [];
                    $solution = $this->project->solution ?? [];

                    foreach ($langs as $lang) {
                        if (!empty($result['brief'][$lang])) {
                            $brief[$lang] = $result['brief'][$lang];
                        }
                        if (!empty($result['challenge'][$lang])) {
                            $challenge[$lang] = $result['challenge'][$lang];
                        }
                        if (!empty($result['solution'][$lang])) {
                            $solution[$lang] = $result['solution'][$lang];
                        }
                    }

                    $this->project->update([
                        'brief' => $brief,
                        'technical_challenge' => $challenge,
                        'solution' => $solution,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error("AI Parsing Error for {$this->repoName}: " . $e->getMessage());
            }
        }
    }
}