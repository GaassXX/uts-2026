@php
    $location = $profile?->location ?? 'Jakarta, Indonesia';
    $mapsQuery = urlencode($location);
    $mapsUrl = "https://www.google.com/maps/search/?api=1&query={$mapsQuery}";
@endphp

<div class="pt-24 pb-20 px-6 sm:px-8 max-w-5xl mx-auto">

    {{-- Header Section (ala faliq-portfolio /contact) --}}
    <div data-reveal class="max-w-3xl mb-14">
        <span class="font-handwriting text-3xl text-[#c4b5fd] -rotate-1 inline-block mb-2 select-none">
            ~ {{ __('Get In Touch') }} ✦
        </span>
        <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tight leading-tight mb-4">
            {{ __('Connect.') }}
        </h1>
        <p class="text-zinc-400 text-base sm:text-lg font-normal leading-relaxed">
            {{ __("Have a question, project, or want to discuss further? I'd love to hear from you.") }}
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Left Info Column --}}
        <div class="lg:col-span-5 space-y-4">
            <div class="rounded-3xl border border-white/10 bg-[#0d0d12]/70 p-7 sm:p-8 space-y-3.5 shadow-2xl backdrop-blur-sm">
                
                <div class="flex items-center justify-between mb-2">
                    <h2 class="font-bold text-lg text-white tracking-tight">{{ __('Direct Channels') }}</h2>
                    <span class="text-[11px] font-semibold text-emerald-400 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ __('Available') }}
                    </span>
                </div>

                {{-- Response Time Guarantee (ala faliq-portfolio) --}}
                <div class="p-3.5 rounded-2xl bg-white/[0.03] border border-white/5 text-xs text-zinc-400 leading-relaxed">
                    ⏱️ <span class="text-zinc-300 font-medium">{{ __('Fast Turnaround:') }}</span> {{ __('I usually respond within 1–2 business days.') }}
                </div>

                {{-- Email --}}
                @if($profile?->email)
                    <div x-data="{ copied: false }"
                         class="flex items-center gap-3 p-4 rounded-2xl border border-white/5 bg-[#121218] hover:bg-[#181822] hover:border-white/15 transition group">
                        <a href="mailto:{{ $profile->email }}" class="flex items-center gap-4 min-w-0 flex-1">
                            <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-white flex-shrink-0 group-hover:scale-105 transition-transform">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-[10px] uppercase tracking-wider text-zinc-500 font-semibold">{{ __('Email Address') }}</p>
                                <p class="text-sm font-medium text-white truncate">{{ $profile->email }}</p>
                            </div>
                        </a>
                        <button type="button"
                                @click="navigator.clipboard?.writeText({{ \Illuminate\Support\Js::from($profile->email) }}); copied = true; setTimeout(() => copied = false, 2000)"
                                title="{{ __('Copy email') }}"
                                :class="copied ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400' : 'bg-white/5 border-white/10 text-zinc-300 hover:bg-white hover:text-black'"
                                class="px-3 py-1.5 rounded-full border text-[11px] font-semibold uppercase tracking-wider transition flex-shrink-0">
                            <span x-show="!copied">{{ __('Copy') }}</span>
                            <span x-show="copied" x-cloak>{{ __('Copied!') }}</span>
                        </button>
                    </div>
                @endif

                {{-- WhatsApp --}}
                @if($profile?->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->whatsapp) }}" target="_blank"
                       class="flex items-center gap-4 p-4 rounded-2xl border border-white/5 bg-[#121218] hover:bg-[#181822] hover:border-white/15 transition group">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 flex-shrink-0 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] uppercase tracking-wider text-zinc-500 font-semibold">WhatsApp</p>
                            <p class="text-sm font-medium text-white truncate">{{ $profile->whatsapp }}</p>
                        </div>
                    </a>
                @endif

                {{-- Location & Google Maps Card --}}
                <div class="p-4 rounded-2xl border border-white/5 bg-[#121218] space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs font-semibold text-zinc-300">
                            <span class="text-rose-400">📍</span>
                            <span>{{ $location }}</span>
                        </div>
                        <a href="{{ $mapsUrl }}" target="_blank"
                           class="text-[11px] font-bold text-indigo-400 hover:text-white transition">
                            {{ __('Maps') }} ↗
                        </a>
                    </div>
                    <div class="relative w-full h-24 rounded-xl overflow-hidden border border-white/5 bg-[#09090f] flex items-center justify-center">
                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#6366f1_1px,transparent_1px)] [background-size:10px_10px]"></div>
                        <span class="text-xs text-zinc-400 font-medium z-10 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            {{ __('Esa Unggul University, Jakarta') }}
                        </span>
                    </div>
                </div>

            </div>
        </div>

        {{-- Right Form Column --}}
        <div class="lg:col-span-7">
            <div class="rounded-3xl border border-white/10 bg-[#0d0d12]/70 p-8 sm:p-10 shadow-2xl backdrop-blur-sm">
                
                <h2 class="font-bold text-xl text-white tracking-tight mb-2">{{ __('Send a Message') }}</h2>
                <p class="text-xs text-zinc-400 mb-6">{{ __('Fill out the form below, and I will get back to you as soon as possible.') }}</p>

                @if(session('success'))
                    <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-5 py-4 rounded-2xl mb-6 text-xs uppercase tracking-wider font-semibold">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form wire:submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-zinc-400 uppercase tracking-wider mb-2 font-semibold">{{ __('Your Name') }}</label>
                            <input wire:model="name" type="text" placeholder="John Doe"
                                   class="w-full bg-[#121218] border border-white/10 focus:border-white/30 rounded-2xl px-4 py-3.5 text-sm text-white placeholder-zinc-600 outline-none transition">
                            @error('name') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs text-zinc-400 uppercase tracking-wider mb-2 font-semibold">{{ __('Email Address') }}</label>
                            <input wire:model="email" type="email" placeholder="john@example.com"
                                   class="w-full bg-[#121218] border border-white/10 focus:border-white/30 rounded-2xl px-4 py-3.5 text-sm text-white placeholder-zinc-600 outline-none transition">
                            @error('email') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs text-zinc-400 uppercase tracking-wider mb-2 font-semibold">{{ __('Subject') }}</label>
                        <input wire:model="subject" type="text" placeholder="{{ __('Project Inquiry / Job Opportunity') }}"
                               class="w-full bg-[#121218] border border-white/10 focus:border-white/30 rounded-2xl px-4 py-3.5 text-sm text-white placeholder-zinc-600 outline-none transition">
                        @error('subject') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs text-zinc-400 uppercase tracking-wider mb-2 font-semibold">{{ __('Message') }}</label>
                        <textarea wire:model="message" rows="5" placeholder="{{ __('Write your message or project requirements...') }}"
                                  class="w-full bg-[#121218] border border-white/10 focus:border-white/30 rounded-2xl px-4 py-3.5 text-sm text-white placeholder-zinc-600 outline-none transition resize-none"></textarea>
                        @error('message') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-4 rounded-full bg-white hover:bg-zinc-200 text-black font-bold text-xs uppercase tracking-widest transition-all duration-300 hover:scale-[1.01] flex items-center justify-center gap-2 mt-2 shadow-lg shadow-white/5">
                        <span wire:loading.remove>{{ __('Send Message') }}</span>
                        <span wire:loading>{{ __('Sending...') }}</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </form>

            </div>
        </div>

    </div>

</div>
