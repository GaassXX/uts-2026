<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteProfile = \App\Models\Profile::first();
        $siteTitle = $siteProfile?->name ? $siteProfile->name . ' | Portfolio' : 'Portfolio | Full-Stack Developer';
    @endphp

    <title>{{ $siteTitle }}</title>
    <meta name="description" content="{{ app()->getLocale() === 'en' ? __('Full-Stack Developer building modern, fast, and scalable digital solutions.') : ($siteProfile?->bio ?? __('Full-Stack Developer building modern, fast, and scalable digital solutions.')) }}">

    {{-- Google Fonts: Inter (Sans) & Caveat (Handwriting) ala faliq-portfolio --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;600;700&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Devicon for Tech Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        /* Hero staggered entrance animations */
        @keyframes uiFadeUp {
            from { opacity: 0; transform: translate3d(0, 22px, 0); }
            to   { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes uiCardReveal {
            from { opacity: 0; transform: translate3d(0, 20px, 0) scale(0.96); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }
        .hero-enter {
            animation: uiFadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) both;
            will-change: transform, opacity;
        }
        .hero-card-enter {
            animation: uiCardReveal 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
            will-change: transform, opacity;
        }
        .hero-d1 { animation-delay: 0.05s; }
        .hero-d2 { animation-delay: 0.14s; }
        .hero-d3 { animation-delay: 0.24s; }
        .hero-d4 { animation-delay: 0.34s; }
        .hero-d5 { animation-delay: 0.44s; }

        /* Interactive Card hover lift */
        .interactive-card {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.3s ease,
                        box-shadow 0.3s ease,
                        background-color 0.3s ease;
        }
        .interactive-card:hover {
            transform: translateY(-4px);
            border-color: rgba(165, 180, 252, 0.25);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.7), 0 0 24px -8px rgba(99, 102, 241, 0.18);
        }

        /* Top Scroll Progress Bar */
        .scroll-progress-track {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            z-index: 60;
            pointer-events: none;
            background: transparent;
        }
        .scroll-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #6366f1, #c4b5fd);
            transition: width 0.08s linear;
        }

        /* Back to Top Floating Button */
        .back-to-top-btn {
            position: fixed;
            right: 1.5rem;
            bottom: 1.5rem;
            z-index: 45;
            width: 42px;
            height: 42px;
            border-radius: 9999px;
            background: rgba(18, 18, 24, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #e4e4e7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease, color 0.2s ease, opacity 0.25s ease;
        }
        .back-to-top-btn:hover {
            transform: translateY(-3px);
            background: #ffffff;
            color: #07070a;
        }
    </style>
</head>
<body class="bg-[#07070a] text-[#f3f4f6] font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-indigo-500/30 selection:text-white overflow-x-hidden relative"
      x-data="{
          scrollPct: 0,
          showTop: false,
          updateScroll() {
              const doc = document.documentElement;
              const max = doc.scrollHeight - doc.clientHeight;
              this.scrollPct = max > 0 ? Math.min(100, (window.scrollY / max) * 100) : 0;
              this.showTop = window.scrollY > 400;
          }
      }"
      x-init="updateScroll()"
      @scroll.window.passive="updateScroll()">

    {{-- Top Scroll Progress Bar --}}
    <div class="scroll-progress-track" aria-hidden="true">
        <div class="scroll-progress-fill" :style="`width: ${scrollPct}%`"></div>
    </div>

    {{-- Floating Pill Navigation --}}
    <x-navbar :profile="$siteProfile" />

    {{-- Main View Container --}}
    <main class="flex-1 w-full pt-16">
        {{ $slot }}
    </main>

    {{-- Signature Footer & Connect Callout --}}
    <x-footer :profile="$siteProfile" />

    {{-- Floating Back to Top Button --}}
    <button type="button"
            x-show="showTop"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            title="{{ __('Back to top') }}"
            aria-label="{{ __('Back to top') }}"
            class="back-to-top-btn">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    @livewireScripts
</body>
</html>
