<div class="pt-24 pb-20 px-6 sm:px-8 max-w-5xl mx-auto">
    
    {{-- Header Section (ala faliq-portfolio /about) --}}
    <div data-reveal class="max-w-3xl mb-14">
        <span class="font-handwriting text-3xl sm:text-4xl text-[#c4b5fd] -rotate-1 inline-block mb-3 select-none">
            ~ {{ __('Every journey starts somewhere.') }} ✦
        </span>
        <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tight leading-tight mb-4">
            {{ __('About Me.') }}
        </h1>
        <p class="text-zinc-400 text-base sm:text-lg font-normal leading-relaxed">
            {{ __('From curiosity about how systems work behind the scenes, to building modern, scalable digital architectures with real impact.') }}
        </p>

        {{-- Origin Route Tag (ala faliq-portfolio: Gresik -> Ponorogo -> Malang) --}}
        <div class="mt-6 inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/10 bg-[#0d0d14] text-xs font-semibold text-zinc-300">
            <span>Jakarta</span>
            <span class="text-indigo-400">→</span>
            <span>{{ __('Esa Unggul University') }}</span>
            <span class="text-indigo-400">→</span>
            <span>{{ __('Global Developer Community') }}</span>
        </div>
    </div>

    {{-- Main Profile Overview Card --}}
    <div data-reveal class="rounded-3xl border border-white/10 bg-[#0d0d12]/70 p-8 sm:p-10 mb-16 shadow-2xl backdrop-blur-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            {{-- Left Photo & Stats --}}
            <div class="lg:col-span-5 flex flex-col items-center lg:items-start text-center lg:text-left">
                <div class="relative w-48 sm:w-56 aspect-[4/5] rounded-2xl overflow-hidden border border-white/10 bg-[#07070a] mb-6 shadow-2xl">
                    @if($profile?->photo)
                        <img src="{{ Storage::url($profile->photo) }}" class="w-full h-full object-cover object-top" alt="{{ $profile->name }}">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-[#12121a] to-[#1c1b29] flex items-center justify-center text-6xl font-extrabold text-white/20">
                            {{ strtoupper(substr($profile?->name ?? 'RB', 0, 2)) }}
                        </div>
                    @endif
                </div>

                <h2 class="font-bold text-2xl text-white mb-1">{{ $profile?->name }}</h2>
                <p class="text-xs uppercase tracking-widest text-zinc-400 mb-6">{{ $profile?->location ?? 'Indonesia' }}</p>

                {{-- Stats Grid --}}
                <div class="grid grid-cols-3 gap-2 w-full border-t border-white/5 pt-5 text-center">
                    <div class="bg-[#121218] border border-white/5 rounded-xl p-3">
                        <p class="text-lg font-extrabold text-white">{{ $profile?->years_experience ?? '1' }}+</p>
                        <p class="text-[10px] uppercase tracking-wider text-zinc-500 mt-0.5">{{ __('Years Exp') }}</p>
                    </div>
                    <div class="bg-[#121218] border border-white/5 rounded-xl p-3">
                        <p class="text-lg font-extrabold text-white">{{ $profile?->total_projects ?? '0' }}+</p>
                        <p class="text-[10px] uppercase tracking-wider text-zinc-500 mt-0.5">{{ __('Projects') }}</p>
                    </div>
                    <div class="bg-[#121218] border border-white/5 rounded-xl p-3">
                        <p class="text-lg font-extrabold text-emerald-400">100%</p>
                        <p class="text-[10px] uppercase tracking-wider text-zinc-500 mt-0.5">{{ __('Delivery') }}</p>
                    </div>
                </div>
            </div>

            {{-- Right Biography --}}
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-2xl text-white mb-5 tracking-tight">
                        {{ __('Crafting High-Performance') }} <span class="text-indigo-300">{{ __('Digital Solutions.') }}</span>
                    </h3>
                    <div class="text-zinc-400 text-base leading-relaxed font-normal space-y-4 mb-8">
                        @php
                            $aboutFallback = __('I am a Junior Full-Stack Developer and Informatics Engineering student at Esa Unggul University focusing on high-performance web architecture, workflow automation, and modern interface engineering.');
                            $aboutContent = $profile?->about_detail ?: (app()->getLocale() === 'en' ? $aboutFallback : ($profile?->bio ?? $aboutFallback));
                        @endphp
                        {!! nl2br(e($aboutContent)) !!}
                    </div>
                </div>

                @if($profile?->cv_url)
                    <div class="pt-6 border-t border-white/5">
                        <a href="{{ $profile->cv_url }}" target="_blank"
                           class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full bg-white hover:bg-zinc-200 text-black text-xs font-bold uppercase tracking-wider transition-all duration-200 shadow-lg shadow-white/5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>{{ __('Download Full Resume') }}</span>
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- SECTION: Education Milestones (ala faliq-portfolio: 01 University, 02 High School, etc.) --}}
    <div data-reveal class="mb-16">
        <div class="mb-8">
            <span class="font-handwriting text-2xl text-[#c4b5fd] -rotate-1 inline-block mb-1 select-none">
                ~ {{ __('Education & Foundations') }} ✦
            </span>
            <h2 class="text-2xl sm:text-4xl font-bold text-white tracking-tight">
                {{ __('Academic Background.') }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            
            {{-- 01 University --}}
            <div class="interactive-card rounded-2xl border border-white/10 bg-[#0d0d12]/60 p-6 sm:p-7 relative overflow-hidden group">
                <span class="absolute top-4 right-5 text-4xl font-black text-white/[0.04] group-hover:text-white/[0.08] transition-colors select-none">01</span>
                <span class="text-xs uppercase tracking-wider text-indigo-400 font-semibold mb-2 block">2024 — {{ __('Present') }}</span>
                <h3 class="text-xl font-bold text-white mb-1">{{ __('Esa Unggul University') }}</h3>
                <p class="text-sm text-zinc-300 font-medium mb-3">{{ __('Informatics Engineering (B.Sc.)') }}</p>
                <p class="text-xs text-zinc-400 leading-relaxed">
                    {{ __('Focusing on Web Programming, Software Engineering, Data Structures & Algorithms, Relational Databases, and Artificial Intelligence.') }}
                </p>
            </div>

            {{-- 02 High School --}}
            <div class="interactive-card rounded-2xl border border-white/10 bg-[#0d0d12]/60 p-6 sm:p-7 relative overflow-hidden group">
                <span class="absolute top-4 right-5 text-4xl font-black text-white/[0.04] group-hover:text-white/[0.08] transition-colors select-none">02</span>
                <span class="text-xs uppercase tracking-wider text-zinc-400 font-semibold mb-2 block">{{ __('Graduated') }}</span>
                <h3 class="text-xl font-bold text-white mb-1">{{ __('Senior High School') }}</h3>
                <p class="text-sm text-zinc-300 font-medium mb-3">{{ __('Science & Mathematics (MIPA)') }}</p>
                <p class="text-xs text-zinc-400 leading-relaxed">
                    {{ __('Built foundations in mathematical logic, computational analysis, and began early exploration into programming and digital technology.') }}
                </p>
            </div>

        </div>
    </div>

    {{-- SECTION: What I Learned / Core Pillars (ala faliq-portfolio) --}}
    <div data-reveal class="mb-16">
        <div class="mb-8">
            <span class="font-handwriting text-2xl text-[#c4b5fd] -rotate-1 inline-block mb-1 select-none">
                ~ {{ __('Core Competencies') }} ✦
            </span>
            <h2 class="text-2xl sm:text-4xl font-bold text-white tracking-tight">
                {{ __('What I Focus On.') }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="interactive-card rounded-2xl border border-white/10 bg-[#0d0d12]/60 p-6 hover:bg-[#121218]">
                <div class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 mb-4 text-xl">🌐</div>
                <h3 class="font-bold text-base text-white mb-2">{{ __('Web Development') }}</h3>
                <p class="text-xs text-zinc-400 leading-relaxed">{{ __('Full-stack modern apps using Laravel, Livewire, Filament, Tailwind, and RESTful APIs.') }}</p>
            </div>

            <div class="interactive-card rounded-2xl border border-white/10 bg-[#0d0d12]/60 p-6 hover:bg-[#121218]">
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center text-purple-400 mb-4 text-xl">⚡</div>
                <h3 class="font-bold text-base text-white mb-2">{{ __('AI & Automation') }}</h3>
                <p class="text-xs text-zinc-400 leading-relaxed">{{ __('Integration of intelligent language models, webhook pipelines, and seamless workflow automation.') }}</p>
            </div>

            <div class="interactive-card rounded-2xl border border-white/10 bg-[#0d0d12]/60 p-6 hover:bg-[#121218]">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-4 text-xl">📊</div>
                <h3 class="font-bold text-base text-white mb-2">{{ __('Data & Architecture') }}</h3>
                <p class="text-xs text-zinc-400 leading-relaxed">{{ __('Relational database schema design with MariaDB/MySQL, optimized queries, and structured ERDs.') }}</p>
            </div>

            <div class="interactive-card rounded-2xl border border-white/10 bg-[#0d0d12]/60 p-6 hover:bg-[#121218]">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-400 mb-4 text-xl">🎨</div>
                <h3 class="font-bold text-base text-white mb-2">{{ __('UI/UX Engineering') }}</h3>
                <p class="text-xs text-zinc-400 leading-relaxed">{{ __('Mobile-first responsive interfaces, smooth micro-interaction transitions, and spacious typographic layouts.') }}</p>
            </div>
        </div>
    </div>

    {{-- SECTION: Proof of the Journey / Certifications Grid (ala faliq-portfolio) --}}
    <div data-reveal class="mb-16">
        <div class="mb-8">
            <span class="font-handwriting text-2xl text-[#c4b5fd] -rotate-1 inline-block mb-1 select-none">
                ~ {{ __('Validations & Milestones') }} ✦
            </span>
            <h2 class="text-2xl sm:text-4xl font-bold text-white tracking-tight">
                {{ __('Proof of the Journey.') }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            @php
                $certifications = [
                    ['title' => 'The Complete Web Development Bootcamp', 'issuer' => 'Udemy & Angela Yu', 'year' => '2024', 'icon' => '💻'],
                    ['title' => 'Belajar Dasar Pemrograman Web', 'issuer' => 'Dicoding Indonesia', 'year' => '2024', 'icon' => '📜'],
                    ['title' => 'Belajar Membuat Aplikasi Web dengan React', 'issuer' => 'Dicoding Indonesia', 'year' => '2024', 'icon' => '⚛️'],
                    ['title' => 'Google Data Analytics Professional', 'issuer' => 'Google & Coursera', 'year' => '2024', 'icon' => '📈'],
                    ['title' => 'Database Design & Management with SQL', 'issuer' => 'Oracle Academy', 'year' => '2024', 'icon' => '🗄️'],
                    ['title' => 'Docker & Containerization Fundamentals', 'issuer' => 'DevOps Community', 'year' => '2025', 'icon' => '🐳'],
                ];
            @endphp

            @foreach($certifications as $cert)
                <div class="interactive-card p-5 rounded-2xl border border-white/10 bg-[#0d0d12]/60 hover:bg-[#121218] flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-2xl">{{ $cert['icon'] }}</span>
                            <span class="text-[10px] uppercase tracking-wider font-semibold px-2 py-0.5 rounded-full bg-white/5 border border-white/10 text-zinc-400">
                                {{ $cert['year'] }}
                            </span>
                        </div>
                        <h4 class="font-bold text-sm text-white group-hover:text-indigo-300 transition-colors mb-1 line-clamp-2">
                            {{ $cert['title'] }}
                        </h4>
                        <p class="text-xs text-zinc-400 font-medium">{{ $cert['issuer'] }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-white/5 flex items-center gap-1.5 text-[11px] text-emerald-400 font-semibold">
                        <span>✓ {{ __('Verified Certification') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Skill Percentages --}}
    @if($profile?->skill_percentages && count($profile->skill_percentages) > 0)
    <div data-reveal
         x-data="{ shown: false }"
         x-init="const obs = new IntersectionObserver((entries) => { if (entries[0].isIntersecting) { shown = true; obs.disconnect(); } }, { threshold: 0.2 }); obs.observe($el);"
         class="rounded-3xl border border-white/10 bg-[#0d0d12]/60 p-8 sm:p-10 mb-16 shadow-xl">
        <h3 class="font-bold text-2xl text-white tracking-tight mb-8">
            {{ __('Skills Breakdown.') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($profile->skill_percentages as $item)
                @php
                    $name = $item['name'] ?? 'Skill';
                    $percentage = (int) ($item['percentage'] ?? 0);
                @endphp
                <div class="space-y-2 group">
                    <div class="flex justify-between text-xs uppercase tracking-wider font-semibold">
                        <span class="text-zinc-300 group-hover:text-white transition-colors">{{ $name }}</span>
                        <span class="text-zinc-400 group-hover:text-indigo-300 transition-colors">{{ $percentage }}%</span>
                    </div>
                    <div class="w-full bg-[#161620] rounded-full h-1.5 overflow-hidden">
                        <div class="h-full rounded-full bg-white transition-all duration-1000 ease-out"
                             :style="`width: ${shown ? {{ $percentage }} : 0}%`"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
