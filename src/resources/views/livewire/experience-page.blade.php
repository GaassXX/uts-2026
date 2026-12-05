<div class="pt-24 pb-20 px-6 sm:px-8 max-w-5xl mx-auto">
    
    {{-- Header Section (ala faliq-portfolio /experience) --}}
    <div data-reveal class="max-w-3xl mb-14">
        <span class="font-handwriting text-3xl sm:text-4xl text-[#c4b5fd] -rotate-1 inline-block mb-3 select-none">
            ~ {{ __('Career, Internships & Leadership') }} ✦
        </span>
        <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tight leading-tight mb-4">
            {{ __('My Experience.') }}
        </h1>
        <p class="text-zinc-400 text-base sm:text-lg font-normal leading-relaxed">
            {{ __('Professional journey, industry internships, laboratory assistantships, and tech organization leadership that have shaped my expertise.') }}
        </p>
    </div>

    {{-- Interactive Category Filter (Alpine.js) --}}
    <div data-reveal x-data="{ tab: 'all' }" class="space-y-12">
        
        {{-- Category Pills --}}
        <div class="flex flex-wrap items-center gap-2 text-xs uppercase tracking-wider font-semibold">
            <button @click="tab = 'all'"
                    type="button"
                    :class="tab === 'all' ? 'bg-white text-black' : 'bg-[#0d0d12] text-zinc-400 hover:text-white border border-white/10'"
                    class="px-5 py-2.5 rounded-full transition-all duration-200">
                {{ __('All Experiences') }}
            </button>
            <button @click="tab = 'work'"
                    type="button"
                    :class="tab === 'work' ? 'bg-white text-black' : 'bg-[#0d0d12] text-zinc-400 hover:text-white border border-white/10'"
                    class="px-5 py-2.5 rounded-full transition-all duration-200">
                {{ __('Work & Internships') }}
            </button>
            <button @click="tab = 'academic'"
                    type="button"
                    :class="tab === 'academic' ? 'bg-white text-black' : 'bg-[#0d0d12] text-zinc-400 hover:text-white border border-white/10'"
                    class="px-5 py-2.5 rounded-full transition-all duration-200">
                {{ __('Academic & Leadership') }}
            </button>
        </div>

        {{-- Timeline Container --}}
        <div class="relative pl-2 sm:pl-4">
            {{-- Continuous Timeline Line --}}
            <div class="absolute left-[9px] sm:left-[17px] top-4 bottom-4 w-px bg-gradient-to-b from-white/30 via-white/10 to-transparent"></div>

            <div class="space-y-8">
                
                {{-- 1. Dynamic Experiences from Database --}}
                @foreach($experiences as $experience)
                    <div x-show="tab === 'all' || tab === 'work'"
                         x-transition
                         class="relative pl-10 sm:pl-12 group">
                        
                        {{-- Node Dot --}}
                        <div class="absolute left-0 top-2 w-5 h-5 rounded-full border border-white/20 bg-[#07070a] flex items-center justify-center group-hover:border-white group-hover:scale-110 transition-all duration-300">
                            <div class="w-1.5 h-1.5 rounded-full bg-white group-hover:bg-indigo-300"></div>
                        </div>

                        {{-- Card Body --}}
                        <div class="interactive-card rounded-3xl border border-white/10 bg-[#0d0d12]/60 hover:bg-[#12121a] p-6 sm:p-8 shadow-xl">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                                <div class="flex items-center gap-3">
                                    <h3 class="font-bold text-xl sm:text-2xl text-white group-hover:text-indigo-300 transition-colors">
                                        {{ $experience->title }}
                                    </h3>
                                    <span class="text-[10px] uppercase tracking-wider font-bold px-2.5 py-0.5 rounded-full bg-emerald-950/80 border border-emerald-500/30 text-emerald-400">
                                        {{ __('Active') }}
                                    </span>
                                </div>
                                <span class="text-xs uppercase tracking-wider text-zinc-400 bg-white/[0.04] border border-white/10 px-3 py-1 rounded-full whitespace-nowrap self-start sm:self-auto font-medium">
                                    {{ str_replace(['Sekarang', 'Present'], [__('Present'), __('Present')], $experience->period) }}
                                </span>
                            </div>

                            @if($experience->company)
                                <p class="text-sm text-indigo-300 font-semibold mb-4">
                                    <span>@</span> {{ $experience->company }}
                                </p>
                            @endif

                            @if($experience->description)
                                <p class="text-zinc-400 text-sm sm:text-base leading-relaxed font-normal">
                                    {{ $experience->description }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach

                {{-- 2. Additional Rich Milestone Experiences (Hardcoded seperti Faliq) --}}
                
                {{-- Teaching Assistant / Lab Assistant --}}
                <div x-show="tab === 'all' || tab === 'academic'"
                     x-transition
                     class="relative pl-10 sm:pl-12 group">
                    <div class="absolute left-0 top-2 w-5 h-5 rounded-full border border-white/20 bg-[#07070a] flex items-center justify-center group-hover:border-white group-hover:scale-110 transition-all duration-300">
                        <div class="w-1.5 h-1.5 rounded-full bg-indigo-400"></div>
                    </div>
                    <div class="interactive-card rounded-3xl border border-white/10 bg-[#0d0d12]/60 hover:bg-[#12121a] p-6 sm:p-8 shadow-xl">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-3">
                                <h3 class="font-bold text-xl sm:text-2xl text-white group-hover:text-indigo-300 transition-colors">
                                    {{ __('Teaching Assistant — Web Programming') }}
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider font-bold px-2.5 py-0.5 rounded-full bg-indigo-950/80 border border-indigo-500/30 text-indigo-400">
                                    {{ __('Academic') }}
                                </span>
                            </div>
                            <span class="text-xs uppercase tracking-wider text-zinc-400 bg-white/[0.04] border border-white/10 px-3 py-1 rounded-full whitespace-nowrap font-medium">
                                2024 — 2025
                            </span>
                        </div>
                        <p class="text-sm text-indigo-300 font-semibold mb-4">
                            <span>@</span> {{ __('University Computing Laboratory') }}
                        </p>
                        <p class="text-zinc-400 text-sm sm:text-base leading-relaxed font-normal">
                            {{ __('Guided students in web programming practicums using PHP, Laravel, relational database architecture, and Git version control. Graded programming assignments and assisted with live code troubleshooting.') }}
                        </p>
                    </div>
                </div>

                {{-- IT Support & Infrastructure --}}
                <div x-show="tab === 'all' || tab === 'work'"
                     x-transition
                     class="relative pl-10 sm:pl-12 group">
                    <div class="absolute left-0 top-2 w-5 h-5 rounded-full border border-white/20 bg-[#07070a] flex items-center justify-center group-hover:border-white group-hover:scale-110 transition-all duration-300">
                        <div class="w-1.5 h-1.5 rounded-full bg-purple-400"></div>
                    </div>
                    <div class="interactive-card rounded-3xl border border-white/10 bg-[#0d0d12]/60 hover:bg-[#12121a] p-6 sm:p-8 shadow-xl">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-3">
                                <h3 class="font-bold text-xl sm:text-2xl text-white group-hover:text-indigo-300 transition-colors">
                                    {{ __('IT Support & Systems Administrator') }}
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider font-bold px-2.5 py-0.5 rounded-full bg-purple-950/80 border border-purple-500/30 text-purple-300">
                                    {{ __('Project') }}
                                </span>
                            </div>
                            <span class="text-xs uppercase tracking-wider text-zinc-400 bg-white/[0.04] border border-white/10 px-3 py-1 rounded-full whitespace-nowrap font-medium">
                                2024
                            </span>
                        </div>
                        <p class="text-sm text-indigo-300 font-semibold mb-4">
                            <span>@</span> {{ __('Campus & Tech Operations') }}
                        </p>
                        <p class="text-zinc-400 text-sm sm:text-base leading-relaxed font-normal">
                            {{ __('Managed local network maintenance (LAN/WLAN), Linux-based server configuration, Docker container setup for internal deployments, and ensured reliability of online lecture systems.') }}
                        </p>
                    </div>
                </div>

                {{-- Campus Community / Student Organization --}}
                <div x-show="tab === 'all' || tab === 'academic'"
                     x-transition
                     class="relative pl-10 sm:pl-12 group">
                    <div class="absolute left-0 top-2 w-5 h-5 rounded-full border border-white/20 bg-[#07070a] flex items-center justify-center group-hover:border-white group-hover:scale-110 transition-all duration-300">
                        <div class="w-1.5 h-1.5 rounded-full bg-amber-400"></div>
                    </div>
                    <div class="interactive-card rounded-3xl border border-white/10 bg-[#0d0d12]/60 hover:bg-[#12121a] p-6 sm:p-8 shadow-xl">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-3">
                                <h3 class="font-bold text-xl sm:text-2xl text-white group-hover:text-indigo-300 transition-colors">
                                    {{ __('Technology & Information Division — Student Association') }}
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider font-bold px-2.5 py-0.5 rounded-full bg-amber-950/80 border border-amber-500/30 text-amber-300">
                                    {{ __('Leadership') }}
                                </span>
                            </div>
                            <span class="text-xs uppercase tracking-wider text-zinc-400 bg-white/[0.04] border border-white/10 px-3 py-1 rounded-full whitespace-nowrap font-medium">
                                2024
                            </span>
                        </div>
                        <p class="text-sm text-indigo-300 font-semibold mb-4">
                            <span>@</span> {{ __('Informatics Engineering Student Association (HMTI)') }}
                        </p>
                        <p class="text-zinc-400 text-sm sm:text-base leading-relaxed font-normal">
                            {{ __('Responsible for developing the official organization activity website, student event digital ticketing, and publishing educational workshop materials on software engineering.') }}
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>
