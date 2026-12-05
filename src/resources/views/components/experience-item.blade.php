@props(['experience', 'index' => 0])

<div data-reveal data-delay="{{ $index * 0.1 }}"
     class="relative pl-10 sm:pl-12 group">
    
    {{-- Node Dot --}}
    <div class="absolute left-0 top-2 w-5 h-5 rounded-full border border-white/20 bg-[#07070a] flex items-center justify-center group-hover:border-white group-hover:scale-110 transition-all duration-300">
        <div class="w-1.5 h-1.5 rounded-full bg-white group-hover:bg-indigo-300"></div>
    </div>

    {{-- Card Body --}}
    <div class="interactive-card rounded-2xl border border-white/10 bg-[#0d0d12]/50 hover:bg-[#111118] p-6 sm:p-7 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 mb-2">
            <h3 class="font-bold text-lg sm:text-xl text-white group-hover:text-indigo-300 transition-colors">
                {{ $experience->title }}
            </h3>
            <span class="text-xs uppercase tracking-wider text-zinc-400 bg-white/[0.04] border border-white/10 px-3 py-1 rounded-full whitespace-nowrap self-start sm:self-auto font-medium">
                {{ str_replace(['Sekarang', 'Present'], [__('Present'), __('Present')], $experience->period) }}
            </span>
        </div>

        @if($experience->company)
            <p class="text-sm text-zinc-300 font-medium mb-3">
                <span class="text-indigo-400">@</span> {{ $experience->company }}
            </p>
        @endif

        @if($experience->description)
            <p class="text-zinc-400 text-sm leading-relaxed font-normal">
                {{ $experience->description }}
            </p>
        @endif
    </div>
</div>
