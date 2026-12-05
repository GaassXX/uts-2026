@props(['profile' => null])

@php
    $name = $profile?->name ?? 'Rizqi Bagas Wicaksono';
    // Append period if not present
    if (!str_ends_with($name, '.')) {
        $name .= '.';
    }
@endphp

<section class="relative min-h-[92vh] flex items-center justify-center pt-24 pb-20 px-6 sm:px-8 overflow-hidden">
    {{-- Ambient Obsidian Glows --}}
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[650px] h-[360px] bg-indigo-600/10 rounded-full blur-[150px] pointer-events-none -z-10"></div>
    <div class="absolute -top-12 right-12 w-80 h-80 bg-violet-600/5 rounded-full blur-[120px] pointer-events-none -z-10"></div>

    <div class="max-w-6xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
        
        {{-- Left: Typography & Hero Content --}}
        <div class="lg:col-span-7 flex flex-col justify-center text-left">
            
            {{-- Available for Work Status Badge --}}
            <div class="hero-enter hero-d1 inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full border border-white/10 bg-[#101017]/80 backdrop-blur-md w-fit mb-6 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-xs font-semibold tracking-wider uppercase text-zinc-300">
                    {{ __($profile?->availability ?? 'Available for work') }}
                </span>
            </div>

            {{-- Big Clean Heading with Period --}}
            <div class="hero-enter hero-d2 mb-4">
                <h1 class="text-5xl sm:text-7xl lg:text-[5.2rem] font-black tracking-tight leading-[1] text-white">
                    {{ $name }}
                </h1>
            </div>

            {{-- Handwritten Caveat Annotation --}}
            <div class="hero-enter hero-d3 flex items-center gap-2 mb-6">
                <span class="font-handwriting text-2xl sm:text-3xl text-[#c4b5fd] -rotate-1 select-none">
                    ~ {{ app()->getLocale() === 'en' ? 'Full-Stack Developer & AI Automation Engineer' : ($profile?->tagline ?? 'Pengembang Full-Stack & Rekayasa AI') }} ✦
                </span>
            </div>

            {{-- Bio Description --}}
            <p class="hero-enter hero-d4 text-zinc-400 text-base sm:text-lg leading-relaxed font-normal max-w-xl mb-10">
                {{ app()->getLocale() === 'en' ? 'Crafting high-impact web apps, autonomous AI workflows, and modern cloud architectures with clean code and minimalist design.' : ($profile?->bio ?? 'Membangun solusi digital modern, terotomasi, dan berkinerja tinggi yang memberikan dampak nyata dengan arsitektur web terkini.') }}
            </p>

            {{-- Action Buttons --}}
            <div class="hero-enter hero-d5 flex flex-wrap items-center gap-3 sm:gap-4">
                <a href="{{ route('contact') }}"
                   wire:navigate
                   class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full bg-white hover:bg-zinc-200 text-black font-bold text-xs uppercase tracking-wider transition-all duration-300 hover:scale-[1.02] shadow-xl shadow-white/5 group">
                    <span>{{ __('Contact Me') }}</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>

                <a href="#projects"
                   class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full border border-white/10 bg-[#121218]/60 hover:bg-[#1a1a24] hover:border-white/20 text-zinc-300 hover:text-white font-semibold text-xs uppercase tracking-wider transition-all duration-300">
                    <span>{{ __('View Projects') }}</span>
                    <svg class="w-3.5 h-3.5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </a>

                @if($profile?->cv_url)
                    <a href="{{ $profile->cv_url }}" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-3.5 text-zinc-400 hover:text-white font-medium text-xs uppercase tracking-wider transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>{{ __('Resume') }}</span>
                    </a>
                @endif
            </div>

        </div>

        {{-- Right: Profile Card --}}
        <div class="lg:col-span-5 flex justify-center lg:justify-end">
            <div class="hero-card-enter relative w-full max-w-sm">
                
                {{-- Glow Backing --}}
                <div class="absolute -inset-1 bg-gradient-to-b from-indigo-500/20 via-purple-500/5 to-transparent rounded-3xl blur-xl opacity-75"></div>

                <div class="relative rounded-3xl border border-white/10 bg-[#0e0e14]/90 p-4 shadow-2xl backdrop-blur-sm">
                    <div class="relative w-full aspect-[4/5] rounded-2xl overflow-hidden bg-[#07070a] border border-white/5">
                        @if($profile?->photo)
                            <img src="{{ Storage::url($profile->photo) }}"
                                 alt="{{ $profile->name }}"
                                 class="w-full h-full object-cover object-top hover:scale-105 transition-transform duration-700">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-[#12121a] to-[#1c1b29] flex flex-col items-center justify-center p-6 text-center">
                                <span class="font-extrabold text-7xl text-white/20 mb-2">
                                    {{ strtoupper(substr($profile?->name ?? 'RB', 0, 2)) }}
                                </span>
                                <span class="text-xs uppercase tracking-widest text-zinc-500">{{ __('Developer Profile') }}</span>
                            </div>
                        @endif

                        {{-- Status Pill --}}
                        <div class="absolute top-3 left-3 px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/10 text-[11px] font-medium text-zinc-300 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            {{ __('Online') }}
                        </div>
                    </div>

                    {{-- Stats Summary --}}
                    <div class="grid grid-cols-3 gap-2 mt-4 pt-4 border-t border-white/5 text-center">
                        <div class="px-2">
                            <p class="text-xl font-extrabold text-white">{{ $profile?->years_experience ?? '1' }}+</p>
                            <p class="text-[10px] uppercase tracking-wider text-zinc-500 mt-0.5">{{ __('Years Exp') }}</p>
                        </div>
                        <div class="px-2 border-x border-white/5">
                            <p class="text-xl font-extrabold text-white">{{ $profile?->total_projects ?? '0' }}+</p>
                            <p class="text-[10px] uppercase tracking-wider text-zinc-500 mt-0.5">{{ __('Projects') }}</p>
                        </div>
                        <div class="px-2">
                            <p class="text-xl font-extrabold text-emerald-400">100%</p>
                            <p class="text-[10px] uppercase tracking-wider text-zinc-500 mt-0.5">{{ __('Committed') }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
