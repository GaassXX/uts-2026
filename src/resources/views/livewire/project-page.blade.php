<div class="pt-24 pb-20 px-6 sm:px-8 max-w-6xl mx-auto">

    {{-- Header Section --}}
    <div data-reveal class="max-w-3xl mb-12">
        <span class="font-handwriting text-3xl text-[#c4b5fd] -rotate-1 inline-block mb-2 select-none">
            ~ {{ __('All Works Archive') }} ✦
        </span>
        <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tight leading-tight mb-4">
            {{ __('Projects.') }}
        </h1>
        <p class="text-zinc-400 text-base sm:text-lg font-normal leading-relaxed">
            {{ __('A complete collection of web applications, intelligent system automations, and software projects I have built.') }}
        </p>
    </div>

    {{-- Filter & Search Controls --}}
    @php
        $statusLabels = [
            '' => __('All Status'),
            'planning' => __('Planning'),
            'in_progress' => __('In Progress'),
            'completed' => __('Completed'),
        ];
        $currentStatusLabel = $statusLabels[$filterStatus] ?? __('All Status');
    @endphp
    <div data-reveal class="flex flex-col sm:flex-row gap-3.5 mb-12">
        
        {{-- Status Filter Dropdown --}}
        <div class="relative" x-data="{ open: false, selected: {{ \Illuminate\Support\Js::from($currentStatusLabel) }} }">
            <button @click="open = !open"
                    type="button"
                    class="flex items-center justify-between gap-4 w-full sm:w-48 bg-[#0d0d12] border border-white/10 hover:border-white/20 rounded-full px-5 py-3 text-xs uppercase tracking-wider font-semibold text-zinc-300 transition">
                <span x-text="selected">{{ $currentStatusLabel }}</span>
                <svg class="w-3.5 h-3.5 text-zinc-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="open"
                 x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 @click.outside="open = false"
                 class="absolute top-full mt-2 left-0 w-48 bg-[#0e0e14] border border-white/10 rounded-2xl shadow-2xl z-50 overflow-hidden text-xs uppercase tracking-wider font-semibold p-1">
                @foreach($statusLabels as $val => $label)
                    <button wire:click="$set('filterStatus', '{{ $val }}')"
                            @click="selected = {{ \Illuminate\Support\Js::from($label) }}; open = false"
                            type="button"
                            class="flex items-center gap-2.5 w-full px-4 py-2.5 text-left rounded-xl text-zinc-400 hover:text-white hover:bg-white/10 transition">
                        <span class="w-1.5 h-1.5 rounded-full {{ $val === 'completed' ? 'bg-emerald-400' : ($val === 'in_progress' ? 'bg-indigo-400' : ($val === 'planning' ? 'bg-amber-400' : 'bg-zinc-500')) }}"></span>
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Search Input --}}
        <div class="relative flex-1">
            <svg class="w-4 h-4 text-zinc-500 absolute left-5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input wire:model.live.debounce.300ms="search"
                   type="text"
                   placeholder="{{ __('Search by title or tech stack...') }}"
                   class="w-full bg-[#0d0d12] border border-white/10 focus:border-white/30 rounded-full pl-12 pr-6 py-3 text-sm text-white placeholder-zinc-500 outline-none transition font-normal">
        </div>

    </div>

    {{-- Livewire Loading Bar --}}
    <div wire:loading.flex wire:target="search,filterStatus"
         class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 items-center justify-center">
        <div class="bg-[#121218] border border-white/10 rounded-full px-6 py-3 flex items-center gap-3 shadow-2xl text-xs uppercase tracking-wider text-zinc-300 font-semibold">
            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
            <span>{{ __('Loading Archive...') }}</span>
        </div>
    </div>

    {{-- Projects Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
        @forelse ($projects as $project)
            <x-project-card :project="$project" :delay="$loop->index * 0.06" />
        @empty
            <div class="col-span-full text-center py-24 border border-white/5 rounded-2xl bg-[#0a0a0e]/40">
                <p class="font-bold text-lg text-white mb-1">{{ __('No matching projects found') }}</p>
                <p class="text-zinc-500 text-sm">{{ __('Try different search keywords.') }}</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if ($projects->hasPages())
        <div class="mt-14 flex justify-center">
            {{ $projects->links() }}
        </div>
    @endif

</div>
