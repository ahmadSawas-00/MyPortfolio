<!DOCTYPE html>
<html lang="{{ App::getLocale() }}" dir="{{ App::getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ahmad Sawas | Backend Engineer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Tajawal:wght@400;500;700&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: {{ App::getLocale() == 'ar' ? "'Tajawal'" : "'Inter'" }}, sans-serif; }
        .font-code { font-family: 'Fira Code', monospace; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
    </style>
</head>
<body class="bg-slate-900 text-slate-300 min-h-screen relative">

    <!-- أزرار تبديل اللغة مع صور الأعلام -->
    <div class="fixed top-4 {{ App::getLocale() == 'ar' ? 'left-6' : 'right-6' }} z-[60] flex items-center gap-3 bg-slate-800/90 backdrop-blur-sm px-4 py-2.5 rounded-xl border border-slate-700 shadow-lg">
        <a href="/lang/en" class="hover:scale-110 transition-transform {{ App::getLocale() == 'en' ? 'ring-2 ring-emerald-500 rounded-sm' : 'opacity-50 hover:opacity-100' }}" title="English">
            <img src="https://flagcdn.com/w40/gb.png" width="24" alt="English">
        </a>
        <a href="/lang/ar" class="hover:scale-110 transition-transform {{ App::getLocale() == 'ar' ? 'ring-2 ring-emerald-500 rounded-sm' : 'opacity-50 hover:opacity-100' }}" title="العربية">
            <img src="https://flagcdn.com/w40/sy.png" width="24" alt="Arabic">
        </a>
        <a href="/lang/tr" class="hover:scale-110 transition-transform {{ App::getLocale() == 'tr' ? 'ring-2 ring-emerald-500 rounded-sm' : 'opacity-50 hover:opacity-100' }}" title="Türkçe">
            <img src="https://flagcdn.com/w40/tr.png" width="24" alt="Turkish">
        </a>
        <a href="/lang/de" class="hover:scale-110 transition-transform {{ App::getLocale() == 'de' ? 'ring-2 ring-emerald-500 rounded-sm' : 'opacity-50 hover:opacity-100' }}" title="Deutsch">
            <img src="https://flagcdn.com/w40/de.png" width="24" alt="German">
        </a>
        <a href="/lang/pt" class="hover:scale-110 transition-transform {{ App::getLocale() == 'pt' ? 'ring-2 ring-emerald-500 rounded-sm' : 'opacity-50 hover:opacity-100' }}" title="Português">
            <img src="https://flagcdn.com/w40/pt.png" width="24" alt="Portuguese">
        </a>
    </div>

    <!-- قسم الهوية -->
    <header class="border-b border-slate-800 bg-slate-900/50 backdrop-blur-md">
        <div class="max-w-6xl mx-auto px-6 py-14 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">Ahmad Sawas</h1>
            <p class="text-emerald-400 font-code text-lg md:text-xl mb-6">&gt; _ {{ __('Backend Engineer & API Architect') }}</p>
            <p class="max-w-2xl mx-auto text-slate-400 leading-relaxed mb-8">
                {{ __('intro_text') }}
            </p>
            
            <div class="flex justify-center gap-4 flex-wrap">
                <a href="https://www.linkedin.com/in/ahmad-sawas-168129454" target="_blank" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg transition-colors font-medium">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    LinkedIn
                </a>
                <a href="https://github.com/ahmadSawas-00" target="_blank" class="flex items-center gap-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white px-5 py-2.5 rounded-lg transition-colors font-medium">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    GitHub
                </a>
                <a href="/docs" target="_blank" class="flex items-center gap-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-emerald-400 px-5 py-2.5 rounded-lg transition-colors font-code text-sm">
                    { API_Docs }
                </a>
            </div>
        </div>
    </header>

    <!-- قسم التقنيات -->
    <section class="max-w-6xl mx-auto px-6 py-8 border-b border-slate-800">
        <div class="bg-slate-800/30 rounded-xl p-6 border border-slate-700">
            <h3 class="text-slate-300 font-semibold text-base mb-4 flex items-center gap-2">
                <span class="text-emerald-400 font-code">&gt;</span> {{ __('Technical_Arsenal') }}
            </h3>
            <div class="flex flex-wrap gap-3">
                <span class="bg-blue-900/30 text-blue-400 border border-blue-800/50 px-3 py-1.5 rounded-md font-code text-sm">PHP &amp; Laravel</span>
                <span class="bg-emerald-900/30 text-emerald-400 border border-emerald-800/50 px-3 py-1.5 rounded-md font-code text-sm">RESTful APIs</span>
                <span class="bg-orange-900/30 text-orange-400 border border-orange-800/50 px-3 py-1.5 rounded-md font-code text-sm">MySQL &amp; MongoDB</span>
                <span class="bg-yellow-900/30 text-yellow-400 border border-yellow-800/50 px-3 py-1.5 rounded-md font-code text-sm">Python</span>
                <span class="bg-slate-700/50 text-slate-300 border border-slate-600/50 px-3 py-1.5 rounded-md font-code text-sm">Docker &amp; Git</span>
                <span class="bg-purple-900/30 text-purple-400 border border-purple-800/50 px-3 py-1.5 rounded-md font-code text-sm">C++ &amp; Java</span>
                <span class="bg-red-900/30 text-red-400 border border-red-800/50 px-3 py-1.5 rounded-md font-code text-sm">PHPUnit</span>
            </div>
        </div>
    </section>

    <!-- قسم المشاريع -->
    <main class="max-w-6xl mx-auto px-6 py-16">
        <div class="flex items-center gap-3 mb-10">
            <div class="h-px bg-slate-700 flex-1"></div>
            <h2 class="text-2xl font-bold text-white font-code"><span class="text-emerald-500">#</span> {{ __('Featured_Projects') }}</h2>
            <div class="h-px bg-slate-700 flex-1"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($projects as $project)
            <div class="bg-slate-800/50 border border-slate-700 rounded-xl p-6 hover:border-emerald-500/50 hover:bg-slate-800 transition-all duration-300 group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start gap-3 mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-white group-hover:text-emerald-400 transition-colors">
                                {{ $project->getTranslated('title') }}
                            </h3>
                            <p class="text-slate-400 text-sm mt-2">
                                {{ $project->getTranslated('brief') }}
                            </p>
                        </div>
                        <span class="bg-slate-900 border border-slate-700 text-emerald-400 text-xs px-2.5 py-1 rounded font-code shrink-0">
                            {{ $project->type }}
                        </span>
                    </div>

                    <div class="bg-slate-900 rounded-lg p-4 mb-5 border-{{ App::getLocale() == 'ar' ? 'r' : 'l' }}-2 border-emerald-500 text-sm">
                        <div class="mb-2">
                            <span class="text-slate-500 font-code text-xs">// {{ __('Technical_Challenge') }}:</span>
                            <p class="text-slate-300 mt-1">{{ $project->getTranslated('technical_challenge') }}</p>
                        </div>
                        <div class="h-px bg-slate-800 my-2"></div>
                        <div>
                            <span class="text-slate-500 font-code text-xs">// {{ __('Architecture_Solution') }}:</span>
                            <p class="text-slate-300 mt-1">{{ $project->getTranslated('solution') }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($project->technologies as $tech)
                            <span class="bg-slate-700/50 text-slate-300 text-xs px-2 py-1 rounded-md">{{ $tech->name }}</span>
                        @endforeach
                    </div>

                    @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" class="inline-flex items-center text-sm font-medium text-emerald-400 hover:text-emerald-300">
                        {{ __('View Repository') }} <span class="mx-1">{{ App::getLocale() == 'ar' ? '←' : '→' }}</span>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </main>

</body>
</html>