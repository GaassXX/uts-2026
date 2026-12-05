@props(['profile' => null])

@php
    $location = $profile?->location ?? 'Jakarta, Indonesia';
    $mapsQuery = urlencode($location);
    $mapsUrl = "https://www.google.com/maps/search/?api=1&query={$mapsQuery}";
@endphp

<footer class="border-t border-white/5 bg-[#07070a] relative overflow-hidden mt-20">
    {{-- Ambient light behind callout --}}
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-indigo-600/5 rounded-full blur-[160px] pointer-events-none"></div>

    {{-- Main Callout Section (ala faliq-portfolio) --}}
    <div class="max-w-5xl mx-auto px-6 sm:px-8 py-20 sm:py-24 text-center">
        
        <span class="font-handwriting text-2xl sm:text-3xl text-[#c4b5fd] -rotate-1 inline-block mb-3 select-none">
            ~ {{ __("Let's work together") }} ✦
        </span>

        <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight max-w-2xl mx-auto mb-6">
            {{ __('Got a project idea or want to work together?') }}
        </h2>

        <p class="text-zinc-400 text-base sm:text-lg max-w-xl mx-auto mb-10 font-normal leading-relaxed">
            {{ __("Feel free to reach out — I'd love to connect and discuss how we can build something impactful!") }}
        </p>

        {{-- Direct CTA Button --}}
        <div class="flex justify-center mb-10">
            <a href="{{ route('contact') }}"
               wire:navigate
               class="inline-flex items-center gap-2.5 px-8 py-4 rounded-full bg-white hover:bg-zinc-200 text-black font-bold text-xs uppercase tracking-wider transition-all duration-300 hover:scale-[1.03] shadow-xl shadow-white/5">
                <span>{{ __('Start a Conversation') }}</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>

        {{-- Social Capsule Pills --}}
        <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 text-xs uppercase tracking-wider font-semibold mb-12">
            @if($profile?->email)
                <a href="mailto:{{ $profile->email }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full border border-white/10 bg-[#0e0e14] hover:bg-white hover:text-black text-zinc-300 transition-all duration-200">
                    <span>Email</span>
                    <svg class="w-3.5 h-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            @endif

            @if($profile?->github)
                <a href="{{ $profile->github }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full border border-white/10 bg-[#0e0e14] hover:bg-white hover:text-black text-zinc-300 transition-all duration-200">
                    <span>GitHub</span>
                    <svg class="w-3.5 h-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            @endif

            @if($profile?->linkedin)
                <a href="{{ $profile->linkedin }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full border border-white/10 bg-[#0e0e14] hover:bg-white hover:text-black text-zinc-300 transition-all duration-200">
                    <span>LinkedIn</span>
                    <svg class="w-3.5 h-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            @endif

            @if($profile?->instagram)
                <a href="https://instagram.com/{{ ltrim($profile->instagram, '@') }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full border border-white/10 bg-[#0e0e14] hover:bg-white hover:text-black text-zinc-300 transition-all duration-200">
                    <span>Instagram</span>
                    <svg class="w-3.5 h-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            @endif

            @if($profile?->cv_url)
                <a href="{{ $profile->cv_url }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full border border-white/10 bg-[#0e0e14] hover:bg-white hover:text-black text-zinc-300 transition-all duration-200">
                    <span>{{ __('Resume') }}</span>
                    <svg class="w-3.5 h-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                </a>
            @endif
        </div>

        {{-- Location Pin & Interactive Google Maps Preview Card (ala faliq-portfolio) --}}
        <div class="max-w-md mx-auto mb-10 text-left">
            <div class="rounded-2xl border border-white/10 bg-[#0d0d12]/80 p-4 shadow-xl backdrop-blur-sm">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2 text-xs font-semibold text-zinc-300">
                        <span class="text-rose-400">📍</span>
                        <span>{{ $location }}</span>
                    </div>
                    <a href="{{ $mapsUrl }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 hover:bg-white hover:text-black text-[11px] font-bold text-zinc-300 transition-colors">
                        <span>{{ __('Open in Google Maps') }}</span>
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                </div>

                {{-- Stylized Map Canvas Placeholder --}}
                <div class="relative w-full h-32 rounded-xl overflow-hidden border border-white/5 bg-[#09090f] flex items-center justify-center group">
                    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#6366f1_1px,transparent_1px)] [background-size:12px_12px]"></div>
                    <div class="relative flex flex-col items-center gap-1 text-center z-10">
                        <span class="w-8 h-8 rounded-full bg-indigo-500/20 border border-indigo-500/40 flex items-center justify-center text-indigo-300 animate-bounce">
                            📍
                        </span>
                        <p class="text-[11px] text-zinc-400 font-medium">{{ __('Active University & Residency') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Built with Tech Stack Badges (ala faliq-portfolio) --}}
        <div class="flex flex-wrap items-center justify-center gap-2 text-[11px] text-zinc-500 font-medium mb-6">
            <span class="text-zinc-600">{{ __('Built with') }}</span>
            <span class="px-2.5 py-0.5 rounded-full border border-white/5 bg-white/[0.02] text-zinc-400">Laravel 12</span>
            <span class="px-2.5 py-0.5 rounded-full border border-white/5 bg-white/[0.02] text-zinc-400">Livewire v3</span>
            <span class="px-2.5 py-0.5 rounded-full border border-white/5 bg-white/[0.02] text-zinc-400">Tailwind CSS</span>
            <span class="px-2.5 py-0.5 rounded-full border border-white/5 bg-white/[0.02] text-zinc-400">Alpine.js</span>
            <span class="px-2.5 py-0.5 rounded-full border border-white/5 bg-white/[0.02] text-zinc-400">Docker</span>
            <span class="px-2.5 py-0.5 rounded-full border border-white/5 bg-white/[0.02] text-zinc-400">MariaDB</span>
        </div>

    </div>

    {{-- Bottom Bar --}}
    <div class="border-t border-white/5 bg-[#050508] px-6 sm:px-8 py-7">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
            <div class="flex items-center gap-2">
                <span class="text-white font-bold">{{ $profile?->name ?? 'Portfolio' }}</span>
                <span>— &copy; {{ date('Y') }} {{ __('All rights reserved.') }}</span>
            </div>

            <p class="font-handwriting text-lg text-zinc-400 select-none">
                "{{ __('Designed with purpose. and Built with precision.') }}"
            </p>
        </div>
    </div>
</footer>
