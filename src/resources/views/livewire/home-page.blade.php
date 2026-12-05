<div class="relative w-full">

    {{-- Hero Section --}}
    <x-hero :profile="$profile" />

    {{-- Rolling Continuous Marquee --}}
    <x-marquee />

    {{-- ===== FEATURED PROJECTS SECTION ===== --}}
    <section id="projects" class="py-24 sm:py-32 px-6 sm:px-8 border-b border-white/5 relative">
        <div class="max-w-6xl mx-auto">
            
            {{-- Section Heading --}}
            <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
                <div>
                    <span class="font-handwriting text-2xl text-[#c4b5fd] -rotate-1 inline-block mb-1 select-none">
                        ~ {{ __('Featured Works') }} ✦
                    </span>
                    <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                        {{ __('Selected Projects.') }}
                    </h2>
                </div>

                <a href="{{ route('projects') }}"
                   wire:navigate
                   class="inline-flex items-center gap-2 text-xs uppercase tracking-wider font-bold text-zinc-300 hover:text-white px-5 py-3 rounded-full border border-white/10 bg-[#0e0e14] hover:bg-[#161620] transition-all self-start md:self-auto group">
                    <span>{{ __('Explore All Archive') }}</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>

            {{-- Projects Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
                @forelse($projects as $project)
                    <x-project-card :project="$project" :delay="$loop->index * 0.1" />
                @empty
                    <div class="col-span-full text-center py-20 border border-white/5 rounded-2xl bg-[#0a0a0e]/40">
                        <p class="text-zinc-500 text-sm">{{ __('No projects added yet.') }}</p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    {{-- ===== EXPERIENCE SECTION ===== --}}
    @if($experiences->count() > 0)
    <section id="experience" class="py-24 sm:py-32 px-6 sm:px-8 border-b border-white/5 relative">
        <div class="max-w-6xl mx-auto">
            
            {{-- Section Heading --}}
            <div data-reveal class="max-w-2xl mb-14">
                <span class="font-handwriting text-2xl text-[#c4b5fd] -rotate-1 inline-block mb-1 select-none">
                    ~ {{ __('Career & Education') }} ✦
                </span>
                <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                    {{ __('Work Experience.') }}
                </h2>
            </div>

            {{-- Timeline Container --}}
            <div class="relative max-w-3xl pl-2 sm:pl-4">
                {{-- Continuous Line --}}
                <div class="absolute left-[9px] sm:left-[17px] top-3 bottom-3 w-px bg-gradient-to-b from-white/30 via-white/10 to-transparent"></div>

                <div class="space-y-6 sm:space-y-7">
                    @foreach($experiences as $experience)
                        <x-experience-item :experience="$experience" :index="$loop->index" />
                    @endforeach
                </div>
            </div>

        </div>
    </section>
    @endif

    {{-- ===== SKILLS GRID ===== --}}
    @if($profile?->skills && count($profile->skills) > 0)
    <section class="py-24 sm:py-32 px-6 sm:px-8 relative border-b border-white/5">
        <div class="max-w-6xl mx-auto">
            
            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <span class="font-handwriting text-2xl text-[#c4b5fd] -rotate-1 inline-block mb-1 select-none">
                    ~ {{ __('Tech Stack & Tools') }} ✦
                </span>
                <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                    {{ __('Technologies I Use.') }}
                </h2>
            </div>

            @php
                $iconMap = [
                    'php'         => 'devicon-php-plain colored',
                    'laravel'     => 'devicon-laravel-plain colored',
                    'livewire'    => 'devicon-livewire-original colored',
                    'filament'    => 'devicon-php-plain colored',
                    'html'        => 'devicon-html5-plain colored',
                    'css'         => 'devicon-css3-plain colored',
                    'javascript'  => 'devicon-javascript-plain colored',
                    'js'          => 'devicon-javascript-plain colored',
                    'typescript'  => 'devicon-typescript-plain colored',
                    'vue'         => 'devicon-vuejs-plain colored',
                    'react'       => 'devicon-react-original colored',
                    'mysql'       => 'devicon-mysql-plain colored',
                    'mariadb'     => 'devicon-mariadb-plain colored',
                    'docker'      => 'devicon-docker-plain colored',
                    'git'         => 'devicon-git-plain colored',
                    'github'      => 'devicon-github-original',
                    'tailwind'    => 'devicon-tailwindcss-plain colored',
                    'tailwindcss' => 'devicon-tailwindcss-plain colored',
                    'bootstrap'   => 'devicon-bootstrap-plain colored',
                    'python'      => 'devicon-python-plain colored',
                    'nodejs'      => 'devicon-nodejs-plain colored',
                    'node'        => 'devicon-nodejs-plain colored',
                    'nginx'       => 'devicon-nginx-original colored',
                    'alpine'      => 'devicon-alpinejs-plain colored',
                    'alpinejs'    => 'devicon-alpinejs-plain colored',
                    'redis'       => 'devicon-redis-plain colored',
                    'linux'       => 'devicon-linux-plain',
                ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3.5">
                @foreach($profile->skills as $skill)
                    @php
                        $key = strtolower(str_replace([' ', '.', '#'], '', $skill));
                        $iconClass = $iconMap[$key] ?? null;
                    @endphp
                    <div data-reveal data-delay="{{ $loop->index * 0.03 }}"
                         class="interactive-card flex flex-col items-center justify-center p-4 rounded-2xl border border-white/10 bg-[#0d0d12]/50 hover:bg-[#13131c] group">
                        @if($iconClass)
                            <i class="{{ $iconClass }} text-3xl group-hover:scale-110 transition-transform duration-200 mb-2.5"></i>
                        @else
                            <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-zinc-300 mb-2.5">
                                <span class="font-bold text-xs">{{ strtoupper(substr($skill, 0, 2)) }}</span>
                            </div>
                        @endif
                        <span class="text-xs uppercase tracking-wider text-zinc-400 group-hover:text-white transition-colors text-center font-medium">
                            {{ $skill }}
                        </span>
                    </div>
                @endforeach
            </div>

        </div>
    </section>
    @endif

</div>
