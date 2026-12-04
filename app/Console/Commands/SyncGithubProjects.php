<?php

namespace App\Console\Commands;

use App\Jobs\AnalyzeProjectWithAI;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SyncGithubProjects extends Command
{
    protected $signature = 'portfolio:sync-github {username}';
    protected $description = 'Fetch repositories from GitHub and store multilingual project data';

    public function handle(): void
    {
        $username = $this->argument('username');
        $this->info("Fetching projects for {$username}...");

        $response = Http::withoutVerifying()->withHeaders([
            'Accept' => 'application/vnd.github.v3+json',
        ])->get("https://api.github.com/users/{$username}/repos", [
            'sort' => 'updated',
            'per_page' => 20,
        ]);

        if ($response->failed()) {
            $this->error('Failed to connect to GitHub API.');
            return;
        }

        $repos = $response->json();

        foreach ($repos as $repo) {
            if ($repo['fork']) {
                continue;
            }

            $cleanTitle = ucwords(str_replace(['-', '_'], ' ', $repo['name']));
            $enBrief = $repo['description'] ?: 'Backend repository engineered and maintained on GitHub.';

            $project = Project::updateOrCreate(
                ['slug' => Str::slug($repo['name'])],
                [
                    'title' => [
                        'en' => $cleanTitle,
                        'ar' => $cleanTitle,
                        'tr' => $cleanTitle,
                        'de' => $cleanTitle,
                        'pt' => $cleanTitle,
                    ],
                    'type' => str_contains(strtolower($repo['name']), 'api') ? 'API' : 'Web System',
                    'brief' => [
                        'en' => $enBrief,
                        'ar' => $repo['description'] ?: 'مستودع برمجي مطور ومرفوع على GitHub.',
                        'tr' => $repo['description'] ?: 'GitHub üzerinde geliştirilen yazılım projesi.',
                        'de' => $repo['description'] ?: 'Auf GitHub entwickeltes Software-Repository.',
                        'pt' => $repo['description'] ?: 'Repositório de software desenvolvido no GitHub.',
                    ],
                    'technical_challenge' => [
                        'en' => 'Structuring clean, scalable backend architecture and reliable data flow.',
                        'ar' => 'هندسة بنية خلفية نظيفة وقابلة للتوسع مع ضمان موثوقية تدفق البيانات.',
                        'tr' => 'Temiz, ölçeklenebilir arka uç mimarisi ve güvenilir veri akışı yapılandırmak.',
                        'de' => 'Strukturierung einer sauberen, skalierbaren Backend-Architektur und eines zuverlässigen Datenflusses.',
                        'pt' => 'Estruturar uma arquitetura backend limpa, escalável e com fluxo de dados confiável.',
                    ],
                    'solution' => [
                        'en' => 'Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.',
                        'ar' => 'تطبيق معمارية MVC نظيفة، بناء نقاط اتصال REST منظمة، وتحسين استعلامات قاعدة البيانات.',
                        'tr' => 'Modüler MVC desenleri, temiz REST uç noktaları ve optimize edilmiş veritabanı sorguları uygulandı.',
                        'de' => 'Implementierung modularer MVC-Muster, sauberer REST-Endpunkte und optimierter Datenbankabfragen.',
                        'pt' => 'Implementação de padrões MVC modulares, endpoints REST limpos e consultas otimizadas.',
                    ],
                    'github_url' => $repo['html_url'],
                    'is_featured' => true,
                ]
            );

            $techNames = array_filter(array_merge([$repo['language']], $repo['topics'] ?? []));
            $techIds = [];
            foreach (array_unique($techNames) as $techName) {
                if (empty($techName)) {
                    continue;
                }
                $tech = Technology::firstOrCreate(['name' => strtolower($techName)], ['category' => 'Tool']);
                $techIds[] = $tech->id;
            }
            $project->technologies()->sync($techIds);

            $this->line("Synced: {$repo['name']}");

            AnalyzeProjectWithAI::dispatch($project, $username, $repo['name']);
        }

        $this->info('Sync completed successfully!');
    }
}