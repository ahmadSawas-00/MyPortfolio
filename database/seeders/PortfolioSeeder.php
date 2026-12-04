<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $techs = [
            'Laravel' => Technology::create(['name' => 'Laravel', 'category' => 'Framework']),
            'WebSockets' => Technology::create(['name' => 'WebSockets', 'category' => 'Tool']),
            'Redis' => Technology::create(['name' => 'Redis', 'category' => 'Database']),
            'AI Models' => Technology::create(['name' => 'AI Models', 'category' => 'AI']),
            'MySQL' => Technology::create(['name' => 'MySQL', 'category' => 'Database']),
        ];

        $projectsData = [
            [
                'title' => 'Realtime Notification System',
                'slug' => Str::slug('Realtime Notification System'),
                'type' => 'Microservice',
                'brief' => 'نظام إشعارات لحظي عالي الأداء.',
                'technical_challenge' => 'معالجة آلاف الإشعارات المتزامنة دون حظر السيرفر.',
                'solution' => 'استخدام Queues مع WebSockets لإرسال البيانات بالخلفية.',
                'is_featured' => true,
                'tech_keys' => ['Laravel', 'WebSockets', 'Redis']
            ],
            [
                'title' => 'AI Article Analyzer API',
                'slug' => Str::slug('AI Article Analyzer API'),
                'type' => 'API',
                'brief' => 'واجهة برمجية لتحليل المقالات باستخدام الذكاء الاصطناعي.',
                'technical_challenge' => 'هندسة الردود للتعامل مع بطء استجابة نماذج الذكاء الاصطناعي الخارجية.',
                'solution' => 'تطبيق نظام Asynchronous API واستخدام Webhooks لتسليم النتائج.',
                'is_featured' => true,
                'tech_keys' => ['Laravel', 'AI Models']
            ],
            [
                'title' => 'Peer-to-Peer Coding Battle Platform',
                'slug' => Str::slug('Peer-to-Peer Coding Battle Platform'),
                'type' => 'Web System',
                'brief' => 'منصة تفاعلية لتحديات البرمجة المباشرة بين المطورين.',
                'technical_challenge' => 'مزامنة الكود بين الطرفين بزمن انتقال (Latency) شبه معدوم ومعالجة تضارب البيانات.',
                'solution' => 'هندسة غرف معزولة عبر WebSockets مع تخزين مؤقت للحالة في Redis.',
                'is_featured' => true,
                'tech_keys' => ['Laravel', 'WebSockets', 'Redis', 'MySQL']
            ],
            [
                'title' => 'Building Inspection System',
                'slug' => Str::slug('Building Inspection System'),
                'type' => 'Web System',
                'brief' => 'نظام متكامل لإدارة عمليات التفتيش والمخاطر للمباني.',
                'technical_challenge' => 'هندسة قاعدة بيانات مرنة تدعم نماذج تفتيش ديناميكية وتعدد هائل في الصلاحيات.',
                'solution' => 'تطبيق نمط EAV لقواعد البيانات واستخدام نظام Polices معقد لإدارة الأدوار.',
                'is_featured' => false,
                'tech_keys' => ['Laravel', 'MySQL']
            ]
        ];

        foreach ($projectsData as $data) {
            $techKeys = $data['tech_keys'];
            unset($data['tech_keys']);
            
            $project = Project::create($data);
            
            $ids = array_map(fn($key) => $techs[$key]->id, $techKeys);
            $project->technologies()->sync($ids);
        }
    }
}