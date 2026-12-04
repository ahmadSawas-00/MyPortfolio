<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CvProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $laravel = Technology::firstOrCreate(['name' => 'laravel'], ['category' => 'Framework']);
        $mysql = Technology::firstOrCreate(['name' => 'mysql'], ['category' => 'Database']);
        $phpunit = Technology::firstOrCreate(['name' => 'phpunit'], ['category' => 'Tool']);
        $websockets = Technology::firstOrCreate(['name' => 'websockets'], ['category' => 'Tool']);
        $cpp = Technology::firstOrCreate(['name' => 'c++'], ['category' => 'Language']);
        $python = Technology::firstOrCreate(['name' => 'python'], ['category' => 'Language']);

        $cvProjects = [
            [
                'slug' => Str::slug('E-Commerce Enterprise Platform'),
                'type' => 'Web System',
                'is_featured' => true,
                'github_url' => 'https://github.com/ahmadSawas-00',
                'title' => [
                    'en' => 'E-Commerce Enterprise Platform',
                    'ar' => 'منصة تجارة إلكترونية متكاملة',
                    'tr' => 'Kurumsal E-Ticaret Platformu',
                    'de' => 'Enterprise E-Commerce-Plattform',
                    'pt' => 'Plataforma Corporativa de E-Commerce',
                ],
                'brief' => [
                    'en' => 'Full-featured online store with admin dashboard, order tracking, and inventory management.',
                    'ar' => 'متجر إلكتروني متكامل مع لوحة تحكم، تتبع الطلبات، وإدارة المخزون.',
                    'tr' => 'Yönetici paneli, sipariş takibi ve envanter yönetimi içeren tam kapsamlı çevrimiçi mağaza.',
                    'de' => 'Vollständiger Online-Shop mit Admin-Dashboard, Auftragsverfolgung und Bestandsverwaltung.',
                    'pt' => 'Loja online completa com painel administrativo, rastreamento de pedidos e gestão de estoque.',
                ],
                'technical_challenge' => [
                    'en' => 'Designing a complex Database Schema with 15+ interconnected tables while maintaining fast query execution.',
                    'ar' => 'تصميم هيكلية قاعدة بيانات معقدة تتكون من أكثر من 15 جدولاً مترابطاً مع الحفاظ على سرعة الاستعلامات.',
                    'tr' => "Hızlı sorgu yürütmeyi korurken 15'ten fazla birbirine bağlı tabloya sahip karmaşık bir Veritabanı Şeması tasarlamak.",
                    'de' => 'Entwurf eines komplexen Datenbankschemas mit über 15 verknüpften Tabellen bei gleichzeitiger Sicherstellung schneller Abfragen.',
                    'pt' => 'Projetar um esquema de banco de dados complexo com mais de 15 tabelas interconectadas mantendo consultas rápidas.',
                ],
                'solution' => [
                    'en' => 'Leveraged Eloquent ORM relationships, optimized MySQL indexes, and wrote automated unit tests using PHPUnit.',
                    'ar' => 'استخدام علاقات Eloquent ORM، تحسين فهارس MySQL، وكتابة اختبارات وحدة آلية باستخدام PHPUnit.',
                    'tr' => 'Eloquent ORM ilişkilerinden yararlanıldı, MySQL indeksleri optimize edildi ve PHPUnit ile birim testleri yazıldı.',
                    'de' => 'Nutzung von Eloquent ORM-Beziehungen, Optimierung von MySQL-Indizes und Erstellung automatisierter Tests mit PHPUnit.',
                    'pt' => 'Uso de relacionamentos Eloquent ORM, otimização de índices MySQL e criação de testes unitários com PHPUnit.',
                ],
                'tech_ids' => [$laravel->id, $mysql->id, $phpunit->id],
            ],
            [
                'slug' => Str::slug('Task Management System'),
                'type' => 'API',
                'is_featured' => true,
                'github_url' => 'https://github.com/ahmadSawas-00',
                'title' => [
                    'en' => 'Collaborative Task Management System',
                    'ar' => 'نظام إدارة المهام التعاوني',
                    'tr' => 'İşbirlikçi Görev Yönetim Sistemi',
                    'de' => 'Kollaboratives Aufgabenverwaltungssystem',
                    'pt' => 'Sistema Colaborativo de Gestão de Tarefas',
                ],
                'brief' => [
                    'en' => 'Team collaboration platform with task assignment, deadline tracking, and real-time notifications.',
                    'ar' => 'منصة عمل جماعي لتوزيع المهام، تتبع المواعيد النهائية، وإرسال إشعارات لحظية.',
                    'tr' => 'Görev atama, son tarih takibi ve gerçek zamanlı bildirimler sunan ekip işbirliği platformu.',
                    'de' => 'Team-Kollaborationsplattform mit Aufgabenzuweisung, Fristverfolgung und Echtzeit-Benachrichtigungen.',
                    'pt' => 'Plataforma de colaboração em equipe com atribuição de tarefas, prazos e notificações em tempo real.',
                ],
                'technical_challenge' => [
                    'en' => 'Engineering granular Role-Based Access Control (Admin, Manager, User) alongside instant state updates.',
                    'ar' => 'هندسة نظام صلاحيات دقيق (مدير، مشرف، مستخدم) مع تحديثات فورية لحالة المهام.',
                    'tr' => 'Anlık durum güncellemeleriyle birlikte ayrıntılı Rol Tabanlı Erişim Kontrolü (Admin, Yönetici, Kullanıcı) geliştirmek.',
                    'de' => 'Entwicklung einer granularen rollenbasierten Zugriffskontrolle (Admin, Manager, Benutzer) mit Sofort-Updates.',
                    'pt' => 'Desenvolver controle de acesso baseado em funções (Admin, Gerente, Usuário) com atualizações instantâneas.',
                ],
                'solution' => [
                    'en' => 'Implemented Laravel Policies & Middlewares for authorization and integrated WebSockets for live notifications.',
                    'ar' => 'تطبيق Laravel Policies و Middlewares لإدارة الصلاحيات ودمج WebSockets للإشعارات الفورية.',
                    'tr' => "Yetkilendirme için Laravel Policies ve Middleware'ler uygulandı, canlı bildirimler için WebSockets entegre edildi.",
                    'de' => 'Implementierung von Laravel Policies & Middlewares zur Autorisierung und WebSockets für Live-Benachrichtigungen.',
                    'pt' => 'Implementação de Policies e Middlewares no Laravel para autorização e WebSockets para notificações ao vivo.',
                ],
                'tech_ids' => [$laravel->id, $mysql->id, $websockets->id],
            ],
            [
                'slug' => Str::slug('Competitive Programming & Algorithms'),
                'type' => 'Microservice',
                'is_featured' => true,
                'github_url' => 'https://github.com/ahmadSawas-00',
                'title' => [
                    'en' => 'Algorithmic Problem Solving (ICPC 2025)',
                    'ar' => 'حل المشكلات الخوارزمية (ICPC 2025)',
                    'tr' => 'Algoritmik Problem Çözme (ICPC 2025)',
                    'de' => 'Algorithmische Problemlösung (ICPC 2025)',
                    'pt' => 'Resolução de Problemas Algorítmicos (ICPC 2025)',
                ],
                'brief' => [
                    'en' => '200+ optimized algorithmic solutions on Codeforces & LeetCode; ICPC 2025 Honorable Mention.',
                    'ar' => 'أكثر من 200 حل خوارزمي محسن على Codeforces و LeetCode مع شهادة تقدير في ICPC 2025.',
                    'tr' => "Codeforces ve LeetCode üzerinde 200'den fazla optimize edilmiş algoritmik çözüm; ICPC 2025 Mansiyon Ödülü.",
                    'de' => 'Über 200 optimierte algorithmische Lösungen auf Codeforces & LeetCode; ICPC 2025 Honorable Mention.',
                    'pt' => 'Mais de 200 soluções algorítmicas otimizadas no Codeforces e LeetCode; Menção Honrosa no ICPC 2025.',
                ],
                'technical_challenge' => [
                    'en' => 'Solving complex graph, dynamic programming, and data structure problems under strict time and memory limits.',
                    'ar' => 'حل مسائل الرسوم البيانية والبرمجة الديناميكية وهياكل البيانات المعقدة ضمن قيود صارمة للوقت والذاكرة.',
                    'tr' => 'Katı zaman ve bellek sınırları altında karmaşık grafik, dinamik programlama ve veri yapısı problemlerini çözmek.',
                    'de' => 'Lösung komplexer Graphen-, dynamischer Programmierungs- und Datenstrukturprobleme unter strengen Zeit- und Speicherlimits.',
                    'pt' => 'Resolver problemas complexos de grafos, programação dinâmica e estruturas de dados sob limites rígidos de tempo e memória.',
                ],
                'solution' => [
                    'en' => 'Applied advanced time-complexity optimization (O(N log N)) using C++, Java, and Python.',
                    'ar' => 'تطبيق خوارزميات متقدمة لتقليل التعقيد الزمني باستخدام لغات C++ و Java و Python.',
                    'tr' => 'C++, Java ve Python kullanarak gelişmiş zaman karmaşıklığı optimizasyonu uygulandı.',
                    'de' => 'Anwendung fortgeschrittener Zeitkomplexitätsoptimierung mit C++, Java und Python.',
                    'pt' => 'Aplicação de otimização avançada de complexidade de tempo usando C++, Java e Python.',
                ],
                'tech_ids' => [$cpp->id, $python->id],
            ],
        ];

        foreach ($cvProjects as $data) {
            $techIds = $data['tech_ids'];
            unset($data['tech_ids']);

            $project = Project::updateOrCreate(['slug' => $data['slug']], $data);
            $project->technologies()->sync($techIds);
        }
    }
}