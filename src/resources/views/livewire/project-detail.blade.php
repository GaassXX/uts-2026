<div class="pt-24 pb-20 px-6 sm:px-8 max-w-5xl mx-auto"
     x-data="{ modalOpen: false, modalSrc: '', modalAlt: '' }"
     @keydown.escape.window="modalOpen = false">

    {{-- Back Link --}}
    <a href="{{ route('projects') }}"
       wire:navigate
       class="inline-flex items-center gap-2 text-xs uppercase tracking-widest font-bold text-zinc-400 hover:text-white mb-8 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>{{ __('Back to Archive') }}</span>
    </a>

    {{-- Project Header --}}
    <div class="mb-10">
        <div class="flex flex-wrap items-center gap-2 mb-4">
            @if ($project->is_final_project)
                <span class="text-[11px] uppercase tracking-wider bg-white/10 border border-white/15 text-white px-3 py-1 rounded-full font-semibold">
                    {{ __('Final Project') }}
                </span>
            @endif
            <span class="text-[11px] uppercase tracking-wider font-semibold px-3 py-1 rounded-full
                {{ $project->status === 'completed' ? 'bg-emerald-950/80 text-emerald-300 border border-emerald-500/30' : ($project->status === 'planning' ? 'bg-amber-950/80 text-amber-300 border border-amber-500/30' : 'bg-indigo-950/80 text-indigo-300 border border-indigo-500/30') }}">
                {{ __($project->status === 'completed' ? 'Completed' : ($project->status === 'planning' ? 'Planning' : 'In Progress')) }}
            </span>
        </div>

        <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight mb-6">
            {{ $project->title }}
        </h1>

        <div class="flex items-center gap-4">
            <div class="flex-1 bg-[#14141c] rounded-full h-1.5 overflow-hidden">
                <div class="bg-white h-full rounded-full transition-all duration-700"
                     style="width: {{ $project->progress }}%"></div>
            </div>
            <span class="text-xs text-zinc-400 font-bold whitespace-nowrap">{{ $project->progress }}% {{ __('Finished') }}</span>
        </div>
    </div>

    {{-- Project Thumbnail --}}
    @if ($project->thumbnail)
        <div class="rounded-3xl border border-white/10 overflow-hidden mb-12 shadow-2xl bg-[#07070a]">
            <img src="{{ Storage::url($project->thumbnail) }}"
                 alt="{{ $project->title }}"
                 class="w-full max-h-[460px] object-cover">
        </div>
    @endif

    {{-- Sections Container --}}
    <div class="space-y-6">
        
        {{-- Description --}}
        @if ($project->description)
            <div class="rounded-3xl border border-white/10 bg-[#0d0d12]/60 p-8 sm:p-10">
                <h2 class="font-bold text-xl text-white tracking-tight mb-4">{{ __('Project Overview') }}</h2>
                <div class="text-zinc-300 text-base leading-relaxed font-normal">
                    {!! nl2br(e($project->description)) !!}
                </div>
            </div>
        @endif

        {{-- Solution --}}
        @if ($project->solution)
            <div class="rounded-3xl border border-white/10 bg-[#0d0d12]/60 p-8 sm:p-10">
                <h2 class="font-bold text-xl text-white tracking-tight mb-4">{{ __('Proposed Solution') }}</h2>
                <div class="text-zinc-300 text-base leading-relaxed font-normal">
                    {!! nl2br(e($project->solution)) !!}
                </div>
            </div>
        @endif

        {{-- Problem Analysis --}}
        @if ($project->problem_analysis)
            <div class="rounded-3xl border border-white/10 bg-[#0d0d12]/60 p-8 sm:p-10">
                <h2 class="font-bold text-xl text-white tracking-tight mb-4">{{ __('Problem Analysis & System Requirements') }}</h2>
                <div class="text-zinc-300 text-base leading-relaxed font-normal">
                    {!! nl2br(e($project->problem_analysis)) !!}
                </div>
            </div>
        @endif

        {{-- Features --}}
        @if ($project->features && count($project->features) > 0)
            <div class="rounded-3xl border border-white/10 bg-[#0d0d12]/60 p-8 sm:p-10">
                <h2 class="font-bold text-xl text-white tracking-tight mb-5">{{ __('Key Features') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($project->features as $feature)
                        <div class="flex items-center gap-3 p-4 rounded-2xl border border-white/5 bg-[#121218] text-sm text-zinc-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-white flex-shrink-0"></span>
                            <span>{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Tech Stack --}}
        @if ($project->tech_stack)
            <div class="rounded-3xl border border-white/10 bg-[#0d0d12]/60 p-8 sm:p-10">
                <h2 class="font-bold text-xl text-white tracking-tight mb-5">{{ __('Architecture & Tech Stack') }}</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ((array) $project->tech_stack as $tech)
                        <span class="text-xs uppercase tracking-wider bg-white/[0.04] border border-white/10 text-zinc-300 px-4 py-2 rounded-xl font-medium">
                            {{ $tech }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Diagrams: Flowchart, ERD, Use Case --}}
        @if ($project->flowchart || $project->erd_diagram || $project->use_case || $project->diagram)
            <div class="rounded-3xl border border-white/10 bg-[#0d0d12]/60 p-8 sm:p-10 space-y-7">
                <h2 class="font-bold text-xl text-white tracking-tight">{{ __('System Blueprints & Diagrams') }}</h2>

                @if ($project->flowchart)
                    <div>
                        <h3 class="text-xs uppercase tracking-wider font-semibold text-zinc-400 mb-3">{{ __('System Flowchart') }}</h3>
                        <img src="{{ Storage::url($project->flowchart) }}" alt="Flowchart" class="w-full rounded-2xl border border-white/10 cursor-pointer hover:opacity-90 transition" @click="modalSrc = '{{ Storage::url($project->flowchart) }}'; modalAlt = 'Flowchart'; modalOpen = true">
                    </div>
                @endif

                @if ($project->erd_diagram)
                    <div>
                        <h3 class="text-xs uppercase tracking-wider font-semibold text-zinc-400 mb-3">{{ __('Entity Relationship Diagram (ERD)') }}</h3>
                        <img src="{{ Storage::url($project->erd_diagram) }}" alt="ERD" class="w-full rounded-2xl border border-white/10 cursor-pointer hover:opacity-90 transition" @click="modalSrc = '{{ Storage::url($project->erd_diagram) }}'; modalAlt = 'ERD'; modalOpen = true">
                    </div>
                @endif

                @if ($project->use_case)
                    <div>
                        <h3 class="text-xs uppercase tracking-wider font-semibold text-zinc-400 mb-3">{{ __('Use Case Diagram') }}</h3>
                        <img src="{{ Storage::url($project->use_case) }}" alt="Use Case" class="w-full rounded-2xl border border-white/10 cursor-pointer hover:opacity-90 transition" @click="modalSrc = '{{ Storage::url($project->use_case) }}'; modalAlt = 'Use Case'; modalOpen = true">
                    </div>
                @endif

                @if ($project->diagram)
                    <div>
                        <h3 class="text-xs uppercase tracking-wider font-semibold text-zinc-400 mb-3">{{ __('Additional Diagram') }}</h3>
                        <img src="{{ Storage::url($project->diagram) }}" alt="Diagram" class="w-full rounded-2xl border border-white/10 cursor-pointer hover:opacity-90 transition" @click="modalSrc = '{{ Storage::url($project->diagram) }}'; modalAlt = 'Diagram'; modalOpen = true">
                    </div>
                @endif
            </div>
        @endif

        {{-- PDF Document --}}
        @if ($project->document)
            <div class="rounded-3xl border border-white/10 bg-[#0d0d12]/60 p-8 sm:p-10">
                <h2 class="font-bold text-xl text-white tracking-tight mb-4">{{ __('Official Documentation') }}</h2>
                <a href="{{ Storage::url($project->document) }}" target="_blank"
                   class="inline-flex items-center gap-3 px-6 py-4 rounded-2xl border border-white/10 bg-[#121218] hover:border-white/20 transition group">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-white">{{ __('View PDF Documentation') }}</p>
                        <p class="text-xs text-zinc-500">{{ __('Open complete report file') }}</p>
                    </div>
                </a>
            </div>
        @endif

        {{-- Action Links --}}
        @if ($project->github_url || $project->demo_url)
            <div class="flex flex-wrap gap-3 pt-3 text-xs uppercase tracking-wider font-bold">
                @if ($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full border border-white/10 bg-[#0e0e14] hover:bg-[#181822] text-white transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                        </svg>
                        <span>{{ __('GitHub Repository') }}</span>
                    </a>
                @endif

                @if ($project->demo_url)
                    <a href="{{ $project->demo_url }}" target="_blank"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white hover:bg-zinc-200 text-black transition shadow-lg shadow-white/5">
                        <span>{{ __('Launch Live Demo') }}</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                @endif
            </div>
        @endif

        {{-- Related Projects --}}
        @if ($relatedProjects->isNotEmpty())
            <div class="pt-10 border-t border-white/5">
                <h2 class="font-bold text-2xl text-white tracking-tight mb-6">{{ __('Related Projects') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($relatedProjects as $related)
                        <x-project-card :project="$related" :delay="$loop->index * 0.1" />
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    {{-- Modal Zoom Image (Alpine.js Lightbox) --}}
    <div x-show="modalOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/95 z-50 flex items-center justify-center p-6 backdrop-blur-md"
         @click="modalOpen = false">
        <button type="button"
                @click.stop="modalOpen = false"
                aria-label="{{ __('Close preview') }}"
                title="{{ __('Close preview') }}"
                style="top: 1.5rem; right: 1.5rem;"
                class="absolute w-10 h-10 rounded-full bg-white/10 hover:bg-white text-white hover:text-black flex items-center justify-center transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img :src="modalSrc"
             :alt="modalAlt"
             x-show="modalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             @click.stop
             class="max-w-full max-h-[90vh] rounded-2xl shadow-2xl border border-white/10">
    </div>

</div>
