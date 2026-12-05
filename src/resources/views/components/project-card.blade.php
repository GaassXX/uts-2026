@props(['project', 'delay' => 0])

<div data-reveal data-delay="{{ $delay }}"
     class="interactive-card group relative flex flex-col rounded-2xl border border-white/10 bg-[#0d0d12]/60 hover:bg-[#111118] overflow-hidden">
    
    {{-- Thumbnail Container --}}
    <div class="relative aspect-video w-full bg-[#07070a] overflow-hidden border-b border-white/5">
        @if ($project->thumbnail)
            <img src="{{ Storage::url($project->thumbnail) }}"
                 alt="{{ $project->title }}"
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
        @else
            <div class="w-full h-full bg-gradient-to-br from-[#0c0c12] to-[#161622] flex items-center justify-center p-6 text-center">
                <svg class="w-10 h-10 text-zinc-700 group-hover:text-zinc-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif

        {{-- Dark Overlay & Arrow Icon on Hover --}}
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center pointer-events-none">
            <span class="w-10 h-10 rounded-full bg-white text-black flex items-center justify-center shadow-lg transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </span>
        </div>

        {{-- Status Pill --}}
        <div class="absolute top-3 left-3">
            <span class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-wider font-semibold px-2.5 py-1 rounded-full backdrop-blur-md border border-white/10
                {{ $project->status === 'completed'
                    ? 'bg-emerald-950/80 text-emerald-300 border-emerald-500/20'
                    : ($project->status === 'planning'
                        ? 'bg-amber-950/80 text-amber-300 border-amber-500/20'
                        : 'bg-indigo-950/80 text-indigo-300 border-indigo-500/20') }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $project->status === 'completed' ? 'bg-emerald-400' : ($project->status === 'planning' ? 'bg-amber-400' : 'bg-indigo-400 animate-pulse') }}"></span>
                {{ __($project->status === 'completed' ? 'Completed' : ($project->status === 'planning' ? 'Planning' : 'In Progress')) }}
            </span>
        </div>

        {{-- Final Tag --}}
        @if ($project->is_final_project)
            <div class="absolute top-3 right-3">
                <span class="text-[10px] uppercase tracking-wider bg-white/10 border border-white/15 text-white px-2 py-0.5 rounded-md font-bold backdrop-blur-md">
                    {{ __('Final Project') }}
                </span>
            </div>
        @endif
    </div>

    {{-- Content Area --}}
    <div class="p-6 flex flex-col flex-1">
        
        {{-- Title --}}
        <h3 class="font-bold text-lg sm:text-xl text-white group-hover:text-indigo-300 transition-colors duration-200 line-clamp-1 mb-2">
            {{ $project->title }}
        </h3>

        {{-- Description --}}
        <p class="text-zinc-400 text-sm leading-relaxed mb-5 line-clamp-2 flex-1 font-normal">
            {{ \Illuminate\Support\Str::limit($project->description, 110) }}
        </p>

        {{-- Tech Stack Tags --}}
        @if ($project->tech_stack)
            <div class="flex flex-wrap gap-1.5 mb-6">
                @foreach (array_slice((array) $project->tech_stack, 0, 4) as $tech)
                    <span class="text-[11px] uppercase tracking-wider bg-white/[0.04] border border-white/10 text-zinc-300 px-2.5 py-1 rounded-md font-medium">
                        {{ $tech }}
                    </span>
                @endforeach
                @if (count((array) $project->tech_stack) > 4)
                    <span class="text-[11px] text-zinc-500 px-1 py-1 font-medium">
                        +{{ count((array) $project->tech_stack) - 4 }}
                    </span>
                @endif
            </div>
        @endif

        {{-- Bottom Actions --}}
        <div class="flex items-center gap-2 pt-4 border-t border-white/5 mt-auto">
            <a href="{{ route('projects.detail', $project) }}"
               wire:navigate
               class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-white/[0.05] hover:bg-white border border-white/10 hover:border-white text-zinc-200 hover:text-black text-xs uppercase tracking-wider font-semibold transition-all duration-200">
                <span>{{ __('View Details') }}</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>

            @if ($project->github_url)
                <a href="{{ $project->github_url }}" target="_blank"
                   title="{{ __('View Source on GitHub') }}"
                   class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-white/10 bg-white/[0.03] hover:bg-white/10 hover:text-white text-zinc-400 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                    </svg>
                </a>
            @endif
        </div>

    </div>
</div>
