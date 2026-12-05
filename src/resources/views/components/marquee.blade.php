@props([
    'items' => [
        'FULL-STACK ARCHITECTURE',
        'LARAVEL & LIVEWIRE',
        'DATA SCIENCE & MACHINE LEARNING',
        'AI AUTOMATION & N8N',
        'RESPONSIVE UI/UX DESIGN',
        'AVAILABLE FOR WORK',
    ]
])

@once
    <style>
        .marquee-container {
            overflow: hidden;
            user-select: none;
            display: flex;
            width: 100%;
        }

        .marquee-track {
            display: flex;
            flex-shrink: 0;
            width: max-content;
            animation: marquee-scroll 28s linear infinite;
            will-change: transform;
        }

        .marquee-container:hover .marquee-track {
            animation-play-state: paused;
        }

        .marquee-group {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            gap: 2rem;
            padding-right: 2rem;
        }

        .marquee-fade-left,
        .marquee-fade-right {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 5rem;
            pointer-events: none;
            z-index: 10;
        }

        .marquee-fade-left {
            left: 0;
            background: linear-gradient(to right, #07070a, transparent);
        }

        .marquee-fade-right {
            right: 0;
            background: linear-gradient(to left, #07070a, transparent);
        }

        @keyframes marquee-scroll {
            0% {
                transform: translate3d(0, 0, 0);
            }
            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }
    </style>
@endonce

<div class="py-5 border-y border-white/5 bg-[#09090e]/60 overflow-hidden relative">
    <div class="marquee-fade-left"></div>
    <div class="marquee-fade-right"></div>

    <div class="marquee-container">
        <div class="marquee-track items-center text-xs sm:text-sm font-bold uppercase tracking-widest text-zinc-400">
            {{-- Set 1 --}}
            <div class="marquee-group">
                @foreach($items as $item)
                    <span class="inline-flex items-center gap-8 whitespace-nowrap">
                        <span class="hover:text-white transition-colors duration-200">{{ __($item) }}</span>
                        <span class="text-indigo-400 text-xs select-none">✦</span>
                    </span>
                @endforeach
            </div>

            {{-- Set 2 (Duplicate for seamless -50% loop) --}}
            <div class="marquee-group" aria-hidden="true">
                @foreach($items as $item)
                    <span class="inline-flex items-center gap-8 whitespace-nowrap">
                        <span class="hover:text-white transition-colors duration-200">{{ __($item) }}</span>
                        <span class="text-indigo-400 text-xs select-none">✦</span>
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</div>
