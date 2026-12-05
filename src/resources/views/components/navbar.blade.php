@props(['profile' => null])

@php
    $logoText = 'RB';
    if ($profile?->name) {
        $parts = explode(' ', trim($profile->name));
        $logoText = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }
@endphp

<div class="pill-nav-container" x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 40">
    <nav class="pill-nav-wrapper">
        
        {{-- Circular Rotating Logo --}}
        <a href="{{ route('home') }}" wire:navigate class="pill-logo-btn group" title="{{ $profile?->name ?? 'Home' }}">
            @if($profile?->photo)
                <img src="{{ Storage::url($profile->photo) }}" alt="Logo" class="w-full h-full object-cover">
            @else
                <span class="font-extrabold tracking-tighter">{{ $logoText }}</span>
            @endif
        </a>

        {{-- Desktop Navigation Items (Pills with Rolling Label Stack) --}}
        <div class="hidden md:flex items-center gap-1">
            
            {{-- HOME --}}
            <a href="{{ route('home') }}"
               wire:navigate
               class="pill-item group {{ request()->routeIs('home') ? 'is-active' : '' }}">
                <span class="hover-circle"></span>
                <span class="label-stack">
                    <span class="pill-label">{{ strtoupper(__('Home')) }}</span>
                    <span class="pill-label-hover">{{ strtoupper(__('Home')) }}</span>
                </span>
            </a>

            {{-- ABOUT --}}
            <a href="{{ route('about') }}"
               wire:navigate
               class="pill-item group {{ request()->routeIs('about') ? 'is-active' : '' }}">
                <span class="hover-circle"></span>
                <span class="label-stack">
                    <span class="pill-label">{{ strtoupper(__('About')) }}</span>
                    <span class="pill-label-hover">{{ strtoupper(__('About')) }}</span>
                </span>
            </a>

            {{-- PROJECTS --}}
            <a href="{{ route('projects') }}"
               wire:navigate
               class="pill-item group {{ request()->routeIs('projects*') ? 'is-active' : '' }}">
                <span class="hover-circle"></span>
                <span class="label-stack">
                    <span class="pill-label">{{ strtoupper(__('Projects')) }}</span>
                    <span class="pill-label-hover">{{ strtoupper(__('Projects')) }}</span>
                </span>
            </a>

            {{-- EXPERIENCE (Dedicated Page) --}}
            <a href="{{ route('experience') }}"
               wire:navigate
               class="pill-item group {{ request()->routeIs('experience') ? 'is-active' : '' }}">
                <span class="hover-circle"></span>
                <span class="label-stack">
                    <span class="pill-label">{{ strtoupper(__('Experience')) }}</span>
                    <span class="pill-label-hover">{{ strtoupper(__('Experience')) }}</span>
                </span>
            </a>

            {{-- CONTACT --}}
            <a href="{{ route('contact') }}"
               wire:navigate
               class="pill-item group {{ request()->routeIs('contact') ? 'is-active' : '' }}">
                <span class="hover-circle"></span>
                <span class="label-stack">
                    <span class="pill-label">{{ strtoupper(__('Contact')) }}</span>
                    <span class="pill-label-hover">{{ strtoupper(__('Contact')) }}</span>
                </span>
            </a>

            {{-- Language Switcher Capsule --}}
            <div class="flex items-center ml-1.5 pl-2 border-l border-white/10 text-[11px] font-mono tracking-wider gap-0.5">
                <a href="{{ route('lang.switch', 'en') }}"
                   class="px-2 py-1 rounded-full transition-all duration-200 {{ app()->getLocale() === 'en' ? 'bg-white text-black font-bold shadow-sm' : 'text-zinc-400 hover:text-white' }}"
                   title="English">
                    EN
                </a>
                <span class="text-zinc-600 text-[10px]">/</span>
                <a href="{{ route('lang.switch', 'id') }}"
                   class="px-2 py-1 rounded-full transition-all duration-200 {{ app()->getLocale() === 'id' ? 'bg-white text-black font-bold shadow-sm' : 'text-zinc-400 hover:text-white' }}"
                   title="Bahasa Indonesia">
                    ID
                </a>
            </div>

        </div>

        {{-- Mobile Hamburger Toggle Button + Mobile Lang indicator --}}
        <div class="md:hidden flex items-center gap-2">
            <div class="flex items-center bg-[#121218] border border-white/10 rounded-full p-0.5 text-[10px] font-mono">
                <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-0.5 rounded-full {{ app()->getLocale() === 'en' ? 'bg-white text-black font-bold' : 'text-zinc-400' }}">EN</a>
                <a href="{{ route('lang.switch', 'id') }}" class="px-2 py-0.5 rounded-full {{ app()->getLocale() === 'id' ? 'bg-white text-black font-bold' : 'text-zinc-400' }}">ID</a>
            </div>
            <button @click="open = !open"
                    type="button"
                    aria-label="Toggle navigation"
                    class="w-[38px] h-[38px] rounded-full bg-[#121218] border border-white/10 flex flex-col items-center justify-center gap-1 text-white hover:bg-white hover:text-black transition-colors focus:outline-none">
                <span class="w-3.5 h-0.5 bg-current rounded-full transition-transform duration-200" :class="open ? 'rotate-45 translate-y-[3px]' : ''"></span>
                <span class="w-3.5 h-0.5 bg-current rounded-full transition-transform duration-200" :class="open ? '-rotate-45 -translate-y-[3px]' : ''"></span>
            </button>
        </div>

    </nav>

    {{-- Mobile Popover Menu --}}
    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-3 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-3 scale-95"
         @click.outside="open = false"
         class="mobile-pill-popover md:hidden pointer-events-auto">
        <div class="flex flex-col gap-1 text-xs uppercase tracking-wider font-bold">
            <a href="{{ route('home') }}"
               wire:navigate
               @click="open = false"
               class="px-4 py-3 rounded-full transition {{ request()->routeIs('home') ? 'bg-white text-black' : 'text-zinc-300 hover:bg-white/10' }}">
                {{ strtoupper(__('Home')) }}
            </a>
            <a href="{{ route('about') }}"
               wire:navigate
               @click="open = false"
               class="px-4 py-3 rounded-full transition {{ request()->routeIs('about') ? 'bg-white text-black' : 'text-zinc-300 hover:bg-white/10' }}">
                {{ strtoupper(__('About')) }}
            </a>
            <a href="{{ route('projects') }}"
               wire:navigate
               @click="open = false"
               class="px-4 py-3 rounded-full transition {{ request()->routeIs('projects*') ? 'bg-white text-black' : 'text-zinc-300 hover:bg-white/10' }}">
                {{ strtoupper(__('Projects')) }}
            </a>
            <a href="{{ route('experience') }}"
               wire:navigate
               @click="open = false"
               class="px-4 py-3 rounded-full transition {{ request()->routeIs('experience') ? 'bg-white text-black' : 'text-zinc-300 hover:bg-white/10' }}">
                {{ strtoupper(__('Experience')) }}
            </a>
            <a href="{{ route('contact') }}"
               wire:navigate
               @click="open = false"
               class="px-4 py-3 rounded-full transition {{ request()->routeIs('contact') ? 'bg-white text-black' : 'text-zinc-300 hover:bg-white/10' }}">
                {{ strtoupper(__('Contact')) }}
            </a>
        </div>
    </div>
</div>
