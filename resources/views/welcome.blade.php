@extends('layouts.app')

@section('content')
    <div>
    <!-- Hero Section -->
    <!-- Hero Section -->
    <section class="relative min-h-screen bg-[#F8F8F8] overflow-hidden">
        <!-- Scanning Line -->
        <div class="scanning-line z-50"></div>
        
        <!-- Tech Decorations -->
        <div class="absolute top-10 left-10 data-readout">SYS_INIT: READY<br>LINK: STABLE</div>
        <div class="absolute top-10 right-10 data-readout text-right">LAT: -6.2088<br>LNG: 106.8456</div>

        <!-- Kanji Background -->
        <div class="absolute inset-0 flex items-center justify-center opacity-[0.02] select-none pointer-events-none">
            <span class="text-[45rem] font-bold leading-none tracking-tighter">輝朗</span>
        </div>

        <div class="container mx-auto px-6 min-h-screen flex flex-col justify-center py-20 lg:py-0">
            <div class="grid grid-cols-12 gap-8 items-center">
                <!-- Red Circle -->
                <div class="col-span-12 lg:col-span-3 mb-12 lg:mb-0 flex justify-center lg:block">
                    <div class="relative inline-block" data-aos="zoom-in" data-aos-delay="800">
                        <div class="w-48 h-48 md:w-64 md:h-64 rounded-full shadow-2xl relative overflow-hidden group flex items-center justify-center bg-white border-4 border-japanese-red/10">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-japanese-red/5 animate-pulse pointer-events-none"></div>
                        </div>
                        <!-- HUD Corners -->
                        <div class="absolute -top-4 -left-4 w-8 h-8 border-t-2 border-l-2 border-japanese-red"></div>
                        <div class="absolute -bottom-4 -right-4 w-8 h-8 border-b-2 border-r-2 border-japanese-red"></div>
                    </div>
                </div>

                <!-- Text Center -->
                <div class="col-span-12 lg:col-span-6 text-center lg:text-left lg:px-12 z-10">
                    <h1 class="flex flex-col items-center lg:items-start">
                        <span class="text-[8px] md:text-xs font-mono uppercase tracking-[0.8em] text-japanese-red mb-6 bg-japanese-red/5 px-4 py-1" x-text="t('hero_protocol')" data-aos="fade-down" data-aos-delay="1000"></span>
                        <span class="text-5xl md:text-7xl lg:text-9xl font-black text-japanese-black leading-none mb-2 glitch-hover cursor-default whitespace-nowrap" x-text="t('hero_title')" data-aos="fade-right" data-aos-delay="1200"></span>
                        <span class="text-5xl md:text-7xl lg:text-9xl font-black text-japanese-black leading-none tracking-tighter mb-8 glow-red glitch-hover cursor-default whitespace-nowrap relative z-20" x-text="t('hero_subtitle')" data-aos="fade-right" data-aos-delay="1400"></span>
                        <span class="text-xs md:text-sm font-mono uppercase tracking-[0.4em] text-gray-500 border-l-2 border-japanese-red pl-4" data-aos="fade-up" data-aos-delay="1600">GILANG YOGA PRATAMA</span>
                    </h1>
                </div>

                <!-- Profile Image -->
                <div class="col-span-12 lg:col-span-3 mt-12 lg:mt-0 flex justify-center lg:justify-end relative z-0" data-aos="fade-left">
                    <div class="relative tech-border p-2 group w-full max-w-[300px] md:max-w-[350px]">
                        <div class="overflow-hidden rounded-sm">
                            <img src="{{ asset('images/hero_red.jpg') }}" alt="Gilang Yoga Pratama" class="w-full h-[400px] md:h-[500px] object-cover object-top group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="absolute inset-0 border border-japanese-red/20 pointer-events-none"></div>
                        <div class="absolute bottom-4 left-4 data-readout bg-white/10 backdrop-blur-sm p-2">UNIT_01: ACTIVE</div>
                        <div class="absolute -top-10 right-0 data-readout text-right hidden lg:block">MISSION_DATA:<br>REDEFINING_INTERFACES</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-10 flex items-center space-x-6">
            <div class="flex flex-col space-y-1">
                <span class="w-12 h-[2px] bg-japanese-red"></span>
                <span class="w-8 h-[2px] bg-japanese-red/30"></span>
            </div>
            <span class="text-[10px] font-mono uppercase tracking-widest text-japanese-black">INIT_DATA_FLOW</span>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-32 bg-white relative">
        <div class="absolute top-20 left-0 w-full h-px bg-gray-100/50"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex items-center space-x-6 mb-16" data-aos="fade-up">
                <div class="w-14 h-14 rounded-full border-2 border-japanese-red p-1 flex items-center justify-center bg-white shadow-sm overflow-hidden group">
                    <img src="{{ asset('images/logo.png') }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500">
                </div>
                <h2 class="text-4xl md:text-5xl font-black uppercase tracking-tighter" x-text="t('about_title')"></h2>
            </div>
            
            <div class="grid grid-cols-12 gap-12 items-start">
                <!-- Image -->
                <div class="col-span-12 md:col-span-4" data-aos="zoom-in">
                    <div class="bg-japanese-red/5 p-1 rounded-sm tech-border group">
                        <div class="relative w-full aspect-square overflow-hidden rounded-sm">
                            <img src="{{ asset('images/about_jp.jpg') }}" alt="About Gilang" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute inset-0 border border-japanese-red/20 pointer-events-none"></div>
                        </div>
                    </div>
                </div>

                <!-- Text -->
                <div class="col-span-12 md:col-span-8" data-aos="fade-left">
                    <div class="space-y-8 text-japanese-black/80 leading-relaxed max-w-2xl font-medium">
                        <p class="text-xl" x-text="t('about_p1')" data-aos="fade-up" data-aos-delay="100"></p>
                        <p class="text-gray-500 text-justify whitespace-pre-line" x-text="t('about_p2')" data-aos="fade-up" data-aos-delay="200"></p>
                    </div>

                    <!-- Pill Buttons -->
                    <div class="flex flex-wrap gap-6 mt-12" data-aos="fade-up" data-aos-delay="300">
                        <button @click="showResumeOptions = true" class="px-8 py-3 rounded-sm border-2 border-japanese-black font-mono text-xs uppercase tracking-widest hover:bg-japanese-black hover:text-white transition-all tech-border" x-text="t('btn_resume')"></button>
                        <a href="#contact" class="px-8 py-3 rounded-sm bg-japanese-red text-white font-mono text-xs uppercase tracking-widest hover:bg-japanese-red/80 transition-all shadow-lg shadow-japanese-red/20" x-text="t('btn_connect')"></a>
                        <button @click="showProfile = true" class="px-8 py-3 rounded-sm border-2 border-japanese-red text-japanese-red font-mono text-xs uppercase tracking-widest hover:bg-japanese-red hover:text-white transition-all tech-border" x-text="t('btn_profile')"></button>
                    </div>
                    
                    <!-- Quick Info -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16 border-t-2 border-gray-100 pt-12">
                        <div class="flex flex-col" data-aos="fade-up" data-aos-delay="100">
                            <span class="data-readout mb-1" x-text="t('stat_exp')"></span>
                            <span class="text-japanese-red text-3xl font-black">05+</span>
                        </div>
                        <div class="flex flex-col" data-aos="fade-up" data-aos-delay="200">
                            <span class="data-readout mb-1" x-text="t('stat_proj')"></span>
                            <span class="text-japanese-red text-3xl font-black">40+</span>
                        </div>
                        <div class="flex flex-col" data-aos="fade-up" data-aos-delay="300">
                            <span class="data-readout mb-1" x-text="t('stat_nodes')"></span>
                            <span class="text-japanese-red text-3xl font-black">12+</span>
                        </div>
                        <div class="flex flex-col" data-aos="fade-up" data-aos-delay="400">
                            <span class="data-readout mb-1" x-text="t('stat_awards')"></span>
                            <span class="text-japanese-red text-3xl font-black">08+</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Work Section -->
    <section id="experience" class="py-32 bg-white overflow-hidden relative border-t border-gray-100">
        <div class="absolute inset-0 opacity-[0.03]">
            <div class="scanning-line"></div>
        </div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-16 gap-6" data-aos="fade-up">
                <div class="flex items-center space-x-6">
                    <div class="w-14 h-14 rounded-full border-2 border-japanese-red p-1 flex items-center justify-center bg-white shadow-sm overflow-hidden group">
                        <img src="{{ asset('images/logo.png') }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black uppercase tracking-tighter" x-text="t('exp_title')"></h2>
                </div>
                <div class="data-readout text-japanese-red">SECTION: EXP_01</div>
            </div>

            <div class="grid grid-cols-12 gap-16 items-center">
                <!-- Items -->
                <div class="col-span-12 md:col-span-7 space-y-24 relative before:content-[''] before:absolute before:left-[19px] before:top-4 before:bottom-4 before:w-px before:bg-gray-200">
                    @foreach($experiences as $exp)
                    <div class="relative group pl-12" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <!-- Node Point -->
                        <div class="absolute left-[15px] top-6 w-[9px] h-[9px] bg-white border-2 border-gray-300 rounded-full group-hover:border-japanese-red group-hover:bg-japanese-red transition-colors z-20"></div>
                        
                        <!-- Connecting Line Highlight (Hover) -->
                        <div class="absolute left-[19px] top-6 bottom-[-96px] w-px bg-japanese-red scale-y-0 origin-top group-hover:scale-y-100 transition-transform duration-500 z-10"></div>

                        <div class="tech-border bg-white p-12 group-hover:shadow-xl group-hover:border-japanese-red/50 transition-all duration-300 relative z-10" data-aos="{{ $loop->index % 2 == 0 ? 'fade-right' : 'fade-left' }}">
                            <!-- Background Number -->
                            <span class="absolute right-4 top-4 text-6xl font-black text-gray-50 opacity-0 group-hover:opacity-100 group-hover:text-japanese-red/5 transition-all duration-500 pointer-events-none">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            
                            <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center mb-6 gap-4">
                                <div data-aos="fade-up" data-aos-delay="100">
                                    <h3 class="text-2xl font-black text-japanese-black uppercase tracking-widest relative z-10" x-text="parseT({{ Js::from($exp->getTranslations('company')) }})">{{ $exp->company }}</h3>
                                    <p class="text-japanese-red text-xs mt-1 font-mono uppercase tracking-widest relative z-10" x-text="parseT({{ Js::from($exp->getTranslations('position')) }})">{{ $exp->position }}</p>
                                </div>
                                <div class="px-4 py-2 border border-gray-200 group-hover:border-japanese-red/30 bg-gray-50 group-hover:bg-japanese-red/5 transition-colors whitespace-nowrap" data-aos="zoom-in" data-aos-delay="200">
                                    <span class="text-[10px] font-mono text-gray-500 group-hover:text-japanese-red uppercase tracking-widest">{{ \Carbon\Carbon::parse($exp->start_date)->format('Y') }} — {!! $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('Y') : '<span x-text="t(\'exp_present\')"></span>' !!}</span>
                                </div>
                            </div>
                            <p class="text-gray-500 text-sm leading-relaxed relative z-10 font-medium" x-text="parseT({{ Js::from($exp->getTranslations('description')) }})" data-aos="fade-up" data-aos-delay="300">{{ $exp->description }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Koi Fish Illustration -->
                <div class="col-span-12 md:col-span-5 relative" data-aos="zoom-in">
                    <img src="{{ asset('images/koi_fish_illustration.png') }}" alt="Koi Fish" class="w-full opacity-80 mix-blend-multiply drop-shadow-2xl hover:scale-105 transition-transform duration-700">
                    <div class="absolute top-10 right-10 data-readout text-right hidden lg:block opacity-50">SYS_ART: KOI_01<br>FLOW: DYNAMIC</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Education & Awards Section -->
    <!-- Education & Awards Section -->
    <section id="education" class="py-32 bg-[#F8F8F8] relative border-y border-gray-100">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-16 gap-6" data-aos="fade-up">
                <div class="flex items-center space-x-6">
                    <div class="w-14 h-14 rounded-full border-2 border-japanese-red p-1 flex items-center justify-center bg-white shadow-sm overflow-hidden group">
                        <img src="{{ asset('images/logo.png') }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black uppercase tracking-tighter" x-text="t('edu_awards_title')"></h2>
                </div>
                <div class="data-readout text-japanese-red">SECTION: EDU_AWD_01</div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-stretch mt-12">
                <!-- Education (Left) -->
                <div class="flex flex-col md:flex-row items-stretch space-y-8 md:space-y-0 p-0 bg-white tech-border relative overflow-hidden group" data-aos="fade-right">
                    <!-- Left Accent Side -->
                    <div class="w-2 md:w-3 bg-japanese-red relative z-20"></div>
                    
                    <!-- Main Content -->
                    <div class="flex-grow p-10 relative z-10 flex flex-col md:flex-row gap-10">
                        <div class="absolute inset-0 bg-japanese-red/5 -translate-x-full group-hover:translate-x-0 transition-transform duration-[1500ms] ease-in-out"></div>
                        
                        <!-- Tech ID -->
                        <div class="flex-shrink-0">
                             <div class="w-20 h-20 border border-japanese-red/10 flex flex-col items-center justify-center bg-gray-50/50 relative group-hover:border-japanese-red transition-colors duration-500">
                                 <span class="text-[8px] font-mono text-japanese-red absolute top-1 left-1 opacity-50">ID:01</span>
                                 <span class="font-mono text-xs font-black text-japanese-black tracking-widest uppercase">EDU</span>
                                 <div class="w-8 h-px bg-japanese-red/30 mt-1"></div>
                                 <span class="font-mono text-[10px] text-gray-400 mt-1 uppercase">NODE</span>
                             </div>
                        </div>

                        <div class="flex-grow">
                            <div class="flex items-center space-x-3 mb-6">
                                <span class="px-2 py-0.5 bg-japanese-red text-white font-mono text-[9px] tracking-[0.2em] font-bold">ST_ACTIVE</span>
                                <span class="text-gray-400 font-mono text-[9px]">2021 — 2025</span>
                            </div>
                            <h3 class="text-xs font-mono text-japanese-red uppercase tracking-[0.4em] mb-3" x-text="t('edu_degree')" data-aos="fade-up" data-aos-delay="100"></h3>
                            <h4 class="text-3xl font-black text-japanese-black tracking-tighter leading-tight mb-8" x-text="t('edu_uni')" data-aos="fade-up" data-aos-delay="200"></h4>
                            <div class="w-full h-px bg-gray-100 mb-8 relative" data-aos="stretch-x">
                                <div class="absolute top-0 left-0 w-1/4 h-px bg-japanese-red"></div>
                            </div>
                            <p class="text-gray-500 text-sm leading-relaxed max-w-xl font-medium text-justify" x-text="t('edu_desc')" data-aos="fade-up" data-aos-delay="300"></p>
                        </div>
                    </div>
                    
                    <!-- HUD Decoration -->
                    <div class="absolute top-0 right-0 w-8 h-8 border-t border-r border-gray-100 opacity-50 group-hover:border-japanese-red group-hover:opacity-100 transition-all"></div>
                </div>

                <!-- Awards (Right) -->
                <div class="tech-border bg-white p-10 group hover:shadow-2xl hover:border-japanese-red transition-all duration-500 relative" data-aos="fade-left">
                    <div class="absolute top-4 right-4 data-readout opacity-30 group-hover:opacity-100 transition-opacity">SYS_AWARDS</div>
                    
                    <div class="flex items-center space-x-4 mb-10">
                        <div class="text-japanese-red w-8 h-8 flex items-center justify-center border border-japanese-red/20 group-hover:bg-japanese-red group-hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 15.228l-4.35 2.685.833-4.845-3.522-3.432 4.864-.707L12 4.5l2.175 4.429 4.864.707-3.522 3.432.833 4.845z"/></svg>
                        </div>
                        <h3 class="text-xl font-black text-japanese-black uppercase tracking-widest" x-text="t('edu_title')"></h3>
                    </div>

                    <div class="space-y-8">
                        <div class="relative pl-6 before:content-[''] before:absolute before:left-0 before:top-2 before:w-2 before:h-2 before:bg-japanese-red before:rounded-full after:content-[''] after:absolute after:left-[3px] after:top-5 after:w-px after:h-full after:bg-gray-200 last:after:hidden">
                            <h4 class="text-xs font-black text-japanese-black uppercase tracking-widest leading-relaxed group-hover:text-japanese-red transition-colors" x-text="t('award_1')"></h4>
                            <p class="text-[10px] text-gray-500 mt-2 font-mono uppercase tracking-widest" x-text="t('award_1_sub')"></p>
                        </div>
                        <div class="relative pl-6 before:content-[''] before:absolute before:left-0 before:top-2 before:w-2 before:h-2 before:bg-japanese-red before:rounded-full after:content-[''] after:absolute after:left-[3px] after:top-5 after:w-px after:h-full after:bg-gray-200 last:after:hidden">
                            <h4 class="text-xs font-black text-japanese-black uppercase tracking-widest leading-relaxed group-hover:text-japanese-red transition-colors" x-text="t('award_2')"></h4>
                            <p class="text-[10px] text-gray-500 mt-2 font-mono uppercase tracking-widest" x-text="t('award_2_sub')"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="py-32 bg-[#F8F8F8] border-y border-gray-100 relative">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-16 gap-8" data-aos="fade-up">
                <div class="flex items-center space-x-6">
                    <div class="w-14 h-14 rounded-full border-2 border-japanese-red p-1 flex items-center justify-center bg-white shadow-sm overflow-hidden group">
                        <img src="{{ asset('images/logo.png') }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black uppercase tracking-tighter" x-text="t('skills_title')"></h2>
                </div>
                <a href="https://drive.google.com/drive/folders/1KnoqeIeBqEzouj8UfELg3F-lLF3waHCd?hl=ID" target="_blank" class="px-8 py-3 bg-japanese-red text-white font-mono text-[10px] tracking-widest hover:bg-japanese-black transition-all shadow-lg shadow-japanese-red/20 group flex items-center" x-text="t('btn_certs')">
                    <svg class="w-4 h-4 ml-3 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 mb-20">
                <!-- Hard Skills -->
                <div data-aos="fade-right">
                    <span class="data-readout mb-6 block text-japanese-red" x-text="t('hard_skills')"></span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach(['skill_h1', 'skill_h2', 'skill_h3', 'skill_h4', 'skill_h5', 'skill_h6'] as $skillKey)
                        <div class="bg-white p-10 tech-border group hover:bg-japanese-black transition-all flex justify-between items-center h-24" data-aos="flip-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <span class="text-xs font-black uppercase group-hover:text-white tracking-[0.2em]" x-text="t('{{ $skillKey }}')"></span>
                            <div class="w-2 h-2 bg-japanese-red rounded-full group-hover:animate-ping"></div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Soft Skills -->
                <div data-aos="fade-left">
                    <span class="data-readout mb-6 block text-japanese-red" x-text="t('soft_skills')"></span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach(['skill_s1', 'skill_s2', 'skill_s3', 'skill_s4', 'skill_s5', 'skill_s6'] as $skillKey)
                        <div class="bg-white p-10 tech-border group hover:bg-japanese-red transition-all flex justify-between items-center h-24" data-aos="flip-down" data-aos-delay="{{ $loop->index * 100 }}">
                            <span class="text-xs font-black uppercase group-hover:text-white tracking-[0.2em]" x-text="t('{{ $skillKey }}')"></span>
                            <div class="w-2 h-2 bg-japanese-black group-hover:bg-white rounded-full"></div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Certifications (Now Below) -->
            <div class="mt-16 pt-16 border-t border-gray-100" data-aos="fade-up">
                <span class="data-readout mb-10 block text-japanese-red uppercase tracking-widest" x-text="t('cert_title')"></span>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @php
                        $certs = [
                            ['title' => 'cert_1_title', 'issuer' => 'cert_1_org', 'date' => 'cert_1_date'],
                            ['title' => 'cert_2_title', 'issuer' => 'cert_2_org', 'date' => 'cert_2_date'],
                            ['title' => 'cert_3_title', 'issuer' => 'cert_3_org', 'date' => 'cert_3_date'],
                            ['title' => 'cert_4_title', 'issuer' => 'cert_4_org', 'date' => 'cert_4_date']
                        ];
                    @endphp
                    @foreach($certs as $cert)
                    <div class="p-12 border border-gray-100 bg-white hover:border-japanese-red hover:shadow-xl transition-all relative group h-full flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div>
                            <div class="w-8 h-8 mb-6 border border-japanese-red/20 flex items-center justify-center text-japanese-red group-hover:bg-japanese-red group-hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                            </div>
                            <h4 class="text-[12px] font-black text-japanese-black uppercase tracking-widest mb-2 group-hover:text-japanese-red transition-colors leading-tight" x-text="t('{{ $cert['title'] }}')"></h4>
                            <p class="text-[9px] font-mono text-gray-400 uppercase tracking-widest" x-text="t('{{ $cert['issuer'] }}')"></p>
                        </div>
                        <div class="mt-8 pt-4 border-t border-gray-50 flex justify-between items-center">
                            <span class="text-xs font-mono text-gray-500 font-bold tracking-tight" x-text="t('{{ $cert['date'] }}')"></span>
                            <span class="text-[7px] font-mono text-japanese-red opacity-0 group-hover:opacity-100 transition-opacity tracking-[0.2em]" x-text="t('verified_node')"></span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Tools Horizontal Row -->
            <div class="mt-20 pt-12 border-t border-gray-200">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    @php
                        $tools = [
                            ['name' => 'Figma', 'icon' => 'figma', 'color' => 'F24E1E'],
                            ['name' => 'Adobe XD', 'icon' => 'adobexd', 'color' => 'FF61F6'],
                            ['name' => 'Illustrator', 'icon' => 'adobeillustrator', 'color' => 'FF9A00'],
                            ['name' => 'Canva', 'icon' => 'canva', 'color' => '00C4CC'],
                            ['name' => 'Jira', 'icon' => 'jira', 'color' => '0052CC'],
                            ['name' => 'Notion', 'icon' => 'notion', 'color' => '000000']
                        ];
                    @endphp
                    @foreach($tools as $tool)
                    <div class="bg-white py-8 px-10 flex flex-col items-center justify-center tech-border group hover:bg-japanese-black transition-all duration-500" data-aos="flip-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <div class="w-6 h-6 mb-3 filter grayscale group-hover:grayscale-0 transition-all duration-500">
                            <img src="https://cdn.simpleicons.org/{{ $tool['icon'] }}/{{ $tool['color'] }}" alt="{{ $tool['name'] }}" class="w-full h-full object-contain">
                        </div>
                        <span class="text-[8px] font-black uppercase tracking-widest group-hover:text-white transition-colors">{{ $tool['name'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Work Section -->
    <section id="work" class="py-32 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-20 gap-8" data-aos="fade-up">
                <div class="w-full md:w-auto flex items-center space-x-6">
                    <div class="w-14 h-14 rounded-full border-2 border-japanese-red p-1 flex items-center justify-center bg-white shadow-sm overflow-hidden group">
                        <img src="{{ asset('images/logo.png') }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <div>
                        <span class="text-japanese-red font-mono text-xs uppercase tracking-widest mb-1 block">PORTFOLIO_OUTPUTS</span>
                        <h2 class="text-4xl md:text-6xl font-black uppercase tracking-tighter" x-text="t('work_title')"></h2>
                    </div>
                </div>
                <a href="/projects" class="px-8 py-3 bg-japanese-black text-white font-mono text-xs tracking-widest hover:bg-japanese-red transition-all flex items-center">
                    <span x-text="t('btn_archive')"></span>
                    <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                @foreach($projects->take(4) as $project)
                <div class="group cursor-pointer tech-border p-4 bg-gray-50/50 hover:bg-white transition-all" data-aos="{{ $loop->index % 2 == 0 ? 'fade-right' : 'fade-left' }}">
                    <div class="overflow-hidden mb-6 relative">
                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" class="w-full aspect-video object-cover grayscale brightness-90 group-hover:grayscale-0 group-hover:brightness-100 transition-all duration-700">
                        <div class="absolute top-4 left-4 data-readout bg-japanese-black/80 text-white px-2 py-1">ID:_{{ str_pad($project->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-japanese-red font-mono text-[10px] uppercase tracking-widest mb-1 block" x-text="parseT({{ Js::from($project->getTranslations('category')) }})">{{ $project->category }}</span>
                            <h3 class="text-3xl font-black uppercase tracking-tighter" x-text="parseT({{ Js::from($project->getTranslations('title')) }})">{{ $project->title }}</h3>
                            <p class="text-gray-500 text-xs mt-3 line-clamp-2 font-medium leading-relaxed" x-text="parseT({{ Js::from($project->getTranslations('description')) }})">{{ $project->description }}</p>
                        </div>
                        <a href="{{ $project->project_url }}" target="_blank" class="w-12 h-12 flex items-center justify-center border border-gray-200 group-hover:border-japanese-red group-hover:text-japanese-red transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-32 bg-[#0A0A0A] text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="scanning-line"></div>
        </div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-12 gap-12 items-center">
                <div class="col-span-12 md:col-span-5" data-aos="fade-right">
                    <div class="space-y-6 max-w-md">
                        <span class="data-readout text-japanese-red block" x-text="t('comms_channel')"></span>
                        <h2 class="text-4xl md:text-5xl font-black uppercase tracking-tighter" x-text="t('contact_title')"></h2>
                        <p class="text-gray-500 font-medium leading-relaxed" x-text="t('comms_desc')"></p>
                        <div class="flex items-center space-x-4 mt-8 pt-8 border-t border-gray-200">
                            <div class="w-12 h-12 rounded-full border-2 border-japanese-red flex items-center justify-center animate-pulse">
                                <div class="w-2 h-2 bg-japanese-red rounded-full"></div>
                            </div>
                            <div>
                                <span class="data-readout !text-japanese-red block" x-text="t('enc_secure')"></span>
                                <span class="data-readout !text-white/60 block" x-text="t('status_awaiting')"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 md:col-span-7" data-aos="fade-left" x-data="{ 
                    submitting: false, 
                    success: false,
                    formData: { name: '', email: '', message: '' },
                    sendForm() {
                        this.submitting = true;
                        const form = this.$refs.contactForm;
                        this.formData.name = form.name.value;
                        this.formData.email = form.email.value;
                        this.formData.message = form.message.value;

                        const data = new FormData(form);
                        fetch('https://formsubmit.co/ajax/gilangy538@gmail.com', {
                            method: 'POST',
                            body: data
                        })
                        .then(response => response.json())
                        .then(data => {
                            this.submitting = false;
                            this.success = true;
                            form.reset();
                        })
                        .catch(error => {
                            this.submitting = false;
                            alert('Transmission failed. Please try again.');
                        });
                    },
                    downloadTicket() {
                        const ticket = document.getElementById('mission-ticket');
                        html2canvas(ticket, {
                            backgroundColor: '#0A0A0A',
                            scale: 2,
                            logging: false,
                            useCORS: true
                        }).then(canvas => {
                            const link = document.createElement('a');
                            link.download = `MISSION_CREDENTIALS_${this.formData.name.toUpperCase().replace(/\s+/g, '_')}.png`;
                            link.href = canvas.toDataURL('image/png');
                            link.click();
                        });
                    }
                }">
                    <form x-ref="contactForm" @submit.prevent="sendForm" class="space-y-8 bg-white/5 p-12 tech-border backdrop-blur-sm relative" data-aos="zoom-in-up">
                        <!-- FormSubmit Configuration -->
                        <input type="hidden" name="_subject" value="New Message from Portfolio!">
                        <input type="hidden" name="_template" value="table">
                        <input type="hidden" name="_captcha" value="false">
 
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="border-b border-white/20 focus-within:border-japanese-red transition-colors pb-4" data-aos="fade-right" data-aos-delay="200">
                                <label class="data-readout !text-white/40 block mb-2" x-text="t('ident_name')"></label>
                                <input name="name" type="text" class="w-full bg-transparent outline-none py-2 text-white font-mono placeholder:text-white/20" :placeholder="t('name_input')" required>
                            </div>
                            <div class="border-b border-white/20 focus-within:border-japanese-red transition-colors pb-4" data-aos="fade-left" data-aos-delay="400">
                                <label class="data-readout !text-white/40 block mb-2" x-text="t('ident_mail')"></label>
                                <input name="email" type="email" class="w-full bg-transparent outline-none py-2 text-white font-mono placeholder:text-white/20" :placeholder="t('addr_input')" required>
                            </div>
                        </div>
                        <div class="border-b border-white/20 focus-within:border-japanese-red transition-colors pb-4" data-aos="fade-up" data-aos-delay="600">
                            <label class="data-readout !text-white/40 block mb-2" x-text="t('payload_msg')"></label>
                            <textarea name="message" class="w-full bg-transparent outline-none py-2 text-white font-mono placeholder:text-white/20" rows="4" :placeholder="t('desc_mission')" required></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 font-mono text-xs tracking-[0.3em] uppercase transition-all duration-500 flex items-center justify-center space-x-4 border-2" 
                            :class="success ? 'bg-cyber-green border-cyber-green text-japanese-black' : 'bg-japanese-red border-japanese-red text-white'"
                            :disabled="submitting" data-aos="zoom-in" data-aos-delay="800">
                            <span x-show="!submitting && !success" x-text="t('btn_connect')"></span>
                            <span x-show="!submitting && success" class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                UPLINK_SUCCESS
                            </span>
                            <span x-show="submitting" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span x-text="t('uploading')"></span>
                            </span>
                        </button>
                    <                    <!-- Professional Sci-Fi Mission Pass Modal -->
                    <template x-teleport="body">
                        <div x-show="success" 
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="fixed inset-0 z-[100] flex flex-col items-center justify-center p-6 bg-japanese-black/98 backdrop-blur-xl"
                             style="display: none;">
                            
                            <div class="max-w-4xl w-full">
                                <!-- Top Modal Toolbar (Language Switcher) -->
                                <div class="flex justify-between items-center mb-8 bg-white/5 border border-white/10 p-4 backdrop-blur-sm">
                                    <div class="flex items-center space-x-6">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-1.5 h-1.5 bg-cyber-green rounded-full animate-pulse"></span>
                                            <span class="font-mono text-[10px] text-white/40 uppercase tracking-[0.3em]">SECURE_UPLINK</span>
                                        </div>
                                        <div class="h-4 w-px bg-white/10"></div>
                                        <div class="flex space-x-4">
                                            <template x-for="lang in ['EN', 'ID', 'JP']">
                                                <button 
                                                    @click="$dispatch('change-lang', lang)"
                                                    :class="{ 'text-japanese-red font-bold underline': currentLang === lang, 'text-white/40': currentLang !== lang }"
                                                    class="text-[10px] font-mono hover:text-white transition-colors"
                                                    x-text="lang"
                                                ></button>
                                            </template>
                                        </div>
                                    </div>
                                    <button @click="success = false" class="text-white/40 hover:text-japanese-red transition-colors p-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>

                                <!-- Ticket Container -->
                                <div id="mission-ticket" class="bg-white border-[1px] border-gray-200 relative overflow-hidden flex flex-col md:flex-row shadow-[0_40px_80px_-15px_rgba(0,0,0,0.5)]">
                                    <!-- Background Logo (20% Opacity) -->
                                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-[0.05] pointer-events-none z-0">
                                        <img src="{{ asset('images/logo.png') }}" class="w-[500px] h-[500px] object-contain">
                                    </div>

                                    <!-- HUD Accents -->
                                    <div class="absolute top-0 left-0 w-full h-1.5 bg-japanese-red z-20"></div>
                                    
                                    <!-- Main Part -->
                                    <div class="flex-grow p-12 border-b-2 md:border-b-0 md:border-r-2 border-dashed border-gray-100 relative z-10">
                                        <!-- Sci-Fi Header -->
                                        <div class="flex justify-between items-start mb-16">
                                            <div class="flex items-center space-x-5">
                                                <div class="w-14 h-14 bg-japanese-red flex items-center justify-center tech-border">
                                                    <img src="{{ asset('images/logo.png') }}" class="w-8 h-8 object-contain brightness-0 invert">
                                                </div>
                                                <div>
                                                    <p class="font-mono text-[8px] text-japanese-red tracking-[0.6em] mb-1 uppercase font-bold" x-text="t('hero_protocol')"></p>
                                                    <h2 class="text-3xl font-black text-japanese-black uppercase tracking-tighter leading-none" x-text="t('ticket_mission_title')"></h2>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-mono text-[8px] text-gray-400 uppercase tracking-widest mb-1" x-text="t('ticket_issue_date')"></p>
                                                <p class="font-mono text-xs text-japanese-black font-bold">{{ date('d_M_Y') }}</p>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-16 mb-16">
                                            <div class="space-y-2">
                                                <p class="font-mono text-[8px] text-gray-400 uppercase tracking-widest border-l-2 border-japanese-red pl-3" x-text="t('ticket_passenger')"></p>
                                                <div>
                                                    <p class="text-xl font-black text-japanese-black uppercase tracking-tight leading-tight" x-text="formData.name"></p>
                                                    <p class="font-mono text-[10px] text-gray-400 mt-1" x-text="formData.email"></p>
                                                </div>
                                            </div>
                                            <div class="space-y-2">
                                                <p class="font-mono text-[8px] text-gray-400 uppercase tracking-widest border-l-2 border-japanese-red pl-3" x-text="t('ticket_destination')"></p>
                                                <div>
                                                    <p class="text-xl font-black text-japanese-black uppercase tracking-tight leading-tight">GILANG YOGA P.</p>
                                                    <p class="font-mono text-[10px] text-gray-400 mt-1">gilangy538@gmail.com</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="space-y-3">
                                            <p class="font-mono text-[8px] text-gray-400 uppercase tracking-widest border-l-2 border-japanese-red pl-3" x-text="t('ticket_payload')"></p>
                                            <div class="bg-gray-50/80 backdrop-blur-sm p-6 border border-gray-100 relative group">
                                                <p class="text-xs text-japanese-black leading-relaxed font-mono italic" x-text="'&quot;' + formData.message + '&quot;'"></p>
                                                <div class="absolute top-0 right-0 w-4 h-4 border-t-2 border-r-2 border-gray-200 group-hover:border-japanese-red transition-colors"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Stub Part -->
                                    <div class="md:w-80 p-12 bg-gray-50/50 backdrop-blur-sm flex flex-col justify-between items-center text-center relative overflow-hidden z-10">
                                        <div class="w-full">
                                            <p class="font-mono text-[8px] text-cyber-green uppercase tracking-widest mb-8 font-bold" x-text="t('ticket_auth')"></p>
                                            
                                            <!-- Dynamic QR Code -->
                                            <div class="w-36 h-36 mx-auto bg-white p-3 border border-gray-200 mb-8 relative group">
                                                <img :src="`https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${window.location.origin}`" class="w-full h-full grayscale group-hover:grayscale-0 transition-all duration-700">
                                                <div class="absolute -top-2 -left-2 w-4 h-4 border-t-2 border-l-2 border-japanese-red opacity-0 group-hover:opacity-100 transition-all"></div>
                                                <div class="absolute -bottom-2 -right-2 w-4 h-4 border-b-2 border-r-2 border-japanese-red opacity-0 group-hover:opacity-100 transition-all"></div>
                                            </div>
                                            
                                            <p class="font-mono text-[10px] text-japanese-black font-black uppercase tracking-[0.4em]">VERIFIED_PASS</p>
                                            <div class="mt-3 flex justify-center space-x-1.5">
                                                <span class="w-1.5 h-1.5 bg-cyber-green rounded-full"></span>
                                                <span class="w-1.5 h-1.5 bg-gray-200 rounded-full"></span>
                                                <span class="w-1.5 h-1.5 bg-gray-200 rounded-full"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="w-full pt-8 border-t border-gray-200/50">
                                            <p class="font-mono text-[8px] text-gray-400 uppercase tracking-[0.3em] mb-2" x-text="t('ticket_status')"></p>
                                            <p class="text-3xl font-black text-cyber-green tracking-tighter" x-text="t('ticket_granted')"></p>
                                        </div>

                                        <!-- Decorative Perforation -->
                                        <div class="absolute top-0 left-0 w-5 h-full bg-[radial-gradient(circle_at_center,#ffffff_5px,transparent_5px)] bg-[length:100%_24px] -translate-x-1/2"></div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="mt-12 flex flex-col md:flex-row gap-6 justify-center">
                                    <button @click="downloadTicket()" class="px-12 py-5 bg-japanese-red text-white font-mono text-xs font-black uppercase tracking-[0.4em] hover:bg-japanese-black transition-all flex items-center shadow-2xl group">
                                        <svg class="w-4 h-4 mr-4 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <span x-text="t('btn_download_pass')"></span>
                                    </button>
                                    <button @click="success = false" class="px-12 py-5 border border-white/20 text-white/60 font-mono text-xs uppercase tracking-[0.4em] hover:border-japanese-red hover:text-white transition-all backdrop-blur-sm">
                                        <span x-text="t('btn_close_interface')"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>  </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quote Section -->
    <section class="py-32 bg-white relative overflow-hidden border-t border-gray-100">
        <!-- Background Kanji -->
        <div class="absolute inset-0 flex items-center justify-center opacity-[0.03] select-none pointer-events-none z-0">
            <span class="text-[25rem] font-black leading-none tracking-tighter">輝朗</span>
        </div>

        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="max-w-4xl mx-auto" data-aos="fade-up">
                <span class="text-japanese-red text-7xl font-serif leading-none opacity-20 select-none">“</span>
                <h3 class="text-3xl md:text-4xl lg:text-5xl font-black text-japanese-black uppercase tracking-tighter leading-tight mt-[-2.5rem]">
                    <span x-text="t('quote_p1')"></span><br class="hidden md:block"> 
                    <span x-text="t('quote_p2')"></span>
                </h3>
                <div class="flex items-center justify-center space-x-4 mt-12">
                    <span class="w-8 h-px bg-gray-200"></span>
                    <span class="text-[10px] font-mono text-japanese-red tracking-[0.4em] uppercase" x-text="t('system_philosophy')"></span>
                    <span class="w-8 h-px bg-gray-200"></span>
                </div>
            </div>
        </div>
    </section>

    </div>


    <!-- Resume Options Modal -->
    <template x-teleport="body">
        <div x-show="showResumeOptions" 
             x-cloak
             class="fixed inset-0 z-[200] bg-japanese-black/95 backdrop-blur-md flex items-center justify-center p-4"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div class="w-full max-w-md bg-white tech-border p-8 relative" @click.away="showResumeOptions = false">
                <!-- Close Button -->
                <button @click="showResumeOptions = false" class="absolute top-4 right-4 text-gray-400 hover:text-japanese-red transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <div class="mb-8">
                    <span class="data-readout text-japanese-red block mb-1">REQ_ACCESS: RESUME_P01</span>
                    <h3 class="text-3xl font-black uppercase tracking-tighter text-japanese-black">Select Version</h3>
                </div>

                <div class="space-y-4">
                    <!-- English Version -->
                    <a href="https://drive.google.com/file/d/1Ft7raBa5YMtjU_iDsn0DPqJ7UhP8wvgn/view?usp=sharing" 
                       target="_blank" 
                       class="group flex items-center justify-between p-4 border border-gray-100 hover:border-japanese-red bg-gray-50 hover:bg-japanese-red transition-all duration-300">
                        <div class="flex items-center space-x-4">
                            <span class="font-mono text-xs text-gray-400 group-hover:text-white/60">01_</span>
                            <span class="font-black uppercase tracking-widest text-sm group-hover:text-white">English Version</span>
                        </div>
                        <svg class="w-5 h-5 text-japanese-red group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M7 10l5 5m0 0l5-5m-5 5V3"></path></svg>
                    </a>

                    <!-- Indonesian Version -->
                    <a href="https://drive.google.com/file/d/1QnNa4dl7oegzZ5pYAZca3xSBJMG8bB3c/view?usp=sharing" 
                       target="_blank" 
                       class="group flex items-center justify-between p-4 border border-gray-100 hover:border-japanese-red bg-gray-50 hover:bg-japanese-red transition-all duration-300">
                        <div class="flex items-center space-x-4">
                            <span class="font-mono text-xs text-gray-400 group-hover:text-white/60">02_</span>
                            <span class="font-black uppercase tracking-widest text-sm group-hover:text-white">Bahasa Indonesia</span>
                        </div>
                        <svg class="w-5 h-5 text-japanese-red group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M7 10l5 5m0 0l5-5m-5 5V3"></path></svg>
                    </a>

                    <!-- Japanese Version (In Development) -->
                    <div class="group flex items-center justify-between p-4 border border-gray-100 bg-gray-50/50 opacity-60 cursor-not-allowed">
                        <div class="flex items-center space-x-4">
                            <span class="font-mono text-xs text-gray-400">03_</span>
                            <div>
                                <span class="font-black uppercase tracking-widest text-sm text-japanese-black">日本語版</span>
                                <span class="block text-[8px] font-mono text-japanese-red mt-0.5 tracking-widest uppercase">Under Development</span>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100">
                    <span class="text-[8px] font-mono text-gray-400 uppercase tracking-[0.4em]">SYSTEM_STABLE // READY_FOR_TRANSFER</span>
                </div>
            </div>
        </div>
    </template>
    <!-- Profile Document Modal -->
    <template x-teleport="body">
        <div x-show="showProfile" 
             x-cloak
             class="fixed inset-0 z-[150] bg-japanese-black/98 backdrop-blur-3xl flex items-center justify-center p-2 md:p-6"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-90">
            <div class="w-full max-w-6xl h-full flex flex-col relative">
                <!-- Modal Header / Controls -->
                <div class="bg-[#111111] px-6 py-4 flex justify-between items-center shrink-0 border border-white/10 rounded-t-sm">
                    <div class="flex items-center space-x-6">
                        <div class="flex bg-white/5 p-1 rounded-sm border border-white/10">
                            <template x-for="lang in ['EN', 'ID', 'JP']">
                                <button @click="currentLang = lang" 
                                        :class="currentLang === lang ? 'bg-japanese-red text-white' : 'text-white/40 hover:text-white'"
                                        class="px-4 py-2 font-mono text-[9px] transition-all uppercase tracking-widest"
                                        x-text="lang"></button>
                            </template>
                        </div>
                        <div class="hidden lg:block border-l border-white/10 pl-6">
                            <h4 class="text-white font-serif text-[10px] tracking-[0.2em] uppercase opacity-60" x-text="t('profile_title')"></h4>
                        </div>
                        <!-- Zoom Controls -->
                        <div class="flex items-center bg-white/5 p-0.5 rounded-sm border border-white/10 ml-4">
                            <button @click="zoomLevel = Math.max(0.5, zoomLevel - 0.1)" class="p-1.5 text-white/40 hover:text-white transition-all hover:bg-white/5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                            </button>
                            <span class="px-2 text-[8px] font-mono text-white/60 min-w-[45px] text-center" x-text="Math.round(zoomLevel * 100) + '%'"></span>
                            <button @click="zoomLevel = Math.min(2, zoomLevel + 0.1)" class="p-1.5 text-white/40 hover:text-white transition-all hover:bg-white/5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                            <button @click="zoomLevel = 1" class="ml-1 p-1.5 text-[8px] font-mono text-japanese-red hover:text-white transition-all uppercase border-l border-white/10">Reset</button>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <!-- PNG Export Button -->
                        <button @click="downloadProfilePNG()" class="px-4 py-2.5 bg-white/5 border border-white/10 text-white font-mono text-[9px] tracking-widest hover:bg-white/10 transition-all flex items-center shadow-lg">
                            <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M7 10l5 5m0 0l5-5m-5 5V3"></path></svg>
                            <span>PNG</span>
                        </button>
                        <!-- PDF Export Button -->
                        <button @click="downloadProfilePDF()" class="px-6 py-2.5 bg-japanese-red text-white font-mono text-[9px] tracking-widest hover:bg-japanese-red/90 transition-all flex items-center shadow-lg">
                            <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <span>PDF</span>
                        </button>
                        <button @click="showProfile = false" class="p-2 text-white/40 hover:text-white hover:bg-white/10 transition-all rounded-sm ml-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Document Scrollable Area -->
                <div class="flex-grow overflow-auto p-4 md:p-12 bg-[#080808] scrollbar-hide border-x border-white/10 relative">
                    <div id="profile-document-container" 
                         class="space-y-16 transition-all duration-300 ease-out origin-top mx-auto"
                         :style="`transform: scale(${zoomLevel}); width: fit-content; margin-bottom: ${(zoomLevel - 1) * 100}%`"
                    >
                        <!-- PAGE 1: CORE IDENTITY -->
                        <div id="profile-page-1" class="bg-white w-[210mm] mx-auto p-[10mm] shadow-2xl relative overflow-hidden text-japanese-black aspect-[210/297] font-serif text-[9px] leading-tight flex flex-col">
                            
                            <!-- Outer White Margin is inherent in the padding/inset -->
                            
                            <!-- Sci-Fi Gold Frame (Middle Layer) -->
                            <div class="absolute inset-4 border-2 border-[#D4AF37] opacity-40 pointer-events-none z-0"></div>
                            <div class="absolute inset-2 border border-[#D4AF37] opacity-10 pointer-events-none z-0"></div>
                            
                            <!-- Sci-Fi Corner Brackets (Gold) -->
                            <div class="absolute top-6 left-6 w-12 h-12 border-t-4 border-l-4 border-[#D4AF37] z-10"></div>
                            <div class="absolute top-6 right-6 w-12 h-12 border-t-4 border-r-4 border-[#D4AF37] z-10"></div>
                            <div class="absolute bottom-6 left-6 w-12 h-12 border-b-4 border-l-4 border-[#D4AF37] z-10"></div>
                            <div class="absolute bottom-6 right-6 w-12 h-12 border-b-4 border-r-4 border-[#D4AF37] z-10"></div>

                            <!-- Technical Side Markers -->
                            <div class="absolute top-1/2 left-4 -translate-y-1/2 w-1 h-32 bg-[#D4AF37] opacity-40 z-10"></div>
                            <div class="absolute top-1/2 right-4 -translate-y-1/2 w-1 h-32 bg-[#D4AF37] opacity-40 z-10"></div>

                            <!-- Logo Watermark -->
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-0 opacity-10">
                                <img src="{{ asset('images/logo.png') }}" class="w-2/3 grayscale brightness-50">
                            </div>
                            
                            <div class="relative z-20 flex-grow flex flex-col px-8 pt-8 pb-32">
                                <!-- Technical Metadata Header -->

                            <!-- Watermark REMOVED as requested -->

                            <!-- Technical Metadata Header -->
                            <div class="flex justify-between items-end mb-4 border-b-2 border-japanese-black pb-2 relative z-10 shrink-0">
                                <div class="flex items-center space-x-6">
                                    <img src="{{ asset('images/logo.png') }}" class="w-10 h-10 grayscale brightness-0">
                                    <div class="flex space-x-12">
                                        <div>
                                            <span class="text-[7px] text-gray-400 block uppercase" x-text="t('label_report_no')"></span>
                                            <span class="font-mono font-bold">04704 - {{ date('Ymd') }}</span>
                                        </div>
                                        <div>
                                            <span class="text-[7px] text-gray-400 block uppercase" x-text="t('label_reg_id')"></span>
                                            <span class="font-mono font-bold">3411023031209220</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <h1 class="text-2xl font-black tracking-tight"><span x-text="t('label_individual_profile')"></span></h1>
                                </div>
                            </div>

                            <!-- Main Grid Table -->
                            <div class="border-2 border-japanese-black relative z-10">
                                <!-- Row 1 -->
                                <div class="grid grid-cols-12 border-b-2 border-japanese-black shrink-0">
                                    <div class="col-span-3 border-r-2 border-japanese-black p-1.5">
                                        <span class="text-[6px] text-gray-400 block uppercase" x-text="t('label_recovery_id')"></span>
                                        <span class="font-bold">GILANG-D21D2B</span>
                                    </div>
                                    <div class="col-span-3 border-r-2 border-japanese-black p-1.5">
                                        <span class="text-[6px] text-gray-400 block uppercase" x-text="t('label_reg_date')"></span>
                                        <span class="font-bold">2026.05.11</span>
                                    </div>
                                    <div class="col-span-3 border-r-2 border-japanese-black p-1.5">
                                        <span class="text-[6px] text-gray-400 block uppercase" x-text="t('label_initial_clearance')"></span>
                                        <span class="font-bold">2023.03</span>
                                    </div>
                                    <div class="col-span-3 p-1.5">
                                        <span class="text-[6px] text-gray-400 block uppercase" x-text="t('label_approval_code')"></span>
                                        <span class="font-bold font-mono">SKE - 1234</span>
                                    </div>
                                </div>

                                <!-- Row 2: Owner Data -->
                                <div class="grid grid-cols-12 border-b-2 border-japanese-black h-56 shrink-0">
                                    <div class="col-span-3 border-r-2 border-japanese-black relative overflow-hidden bg-gray-100">
                                        <img src="{{ asset('images/about_jp.jpg') }}" class="absolute inset-0 w-full h-full object-cover object-top" onerror="this.src='{{ asset('images/logo.png') }}'">
                                        <!-- Identification Badge -->
                                        <div class="absolute top-0 left-0 w-8 h-8 bg-white border-r-2 border-b-2 border-japanese-black flex items-center justify-center z-10">
                                            <div class="w-4 h-4 bg-japanese-red rounded-full"></div>
                                        </div>
                                    </div>
                                    <div class="col-span-9 flex flex-col">
                                        <div class="grid grid-cols-2 flex-grow border-b-2 border-japanese-black">
                                            <div class="border-r-2 border-japanese-black p-2 bg-gray-50/30">
                                                <span class="text-[6px] text-gray-400 block uppercase" x-text="t('label_owner_name')"></span>
                                                <span class="text-2xl font-black uppercase mt-1 block tracking-tighter">Gilang Yoga Pratama</span>
                                            </div>
                                            <div class="p-2">
                                                <span class="text-[6px] text-gray-400 block uppercase" x-text="t('label_designation')"></span>
                                                <span class="text-lg font-black uppercase mt-1 block text-japanese-red tracking-tight" x-text="t('hero_title') + ' ' + t('hero_subtitle')"></span>
                                            </div>
                                        </div>
                                        <div class="p-2 flex-grow">
                                            <span class="text-[6px] text-gray-400 block uppercase" x-text="t('label_address')"></span>
                                            <span class="text-[10px] font-bold block mt-1 uppercase" x-text="t('label_address_val')"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Row 3: Biography -->
                                <div class="border-b-2 border-japanese-black p-2 bg-gray-50/20 shrink-0">
                                    <span class="text-[7px] text-japanese-red block font-bold uppercase mb-1" x-text="t('label_bio')"></span>
                                    <p class="text-[10px] leading-relaxed text-justify font-medium italic opacity-90" x-text="t('about_p2').substring(0, 550) + '...'"></p>
                                </div>

                                <!-- Skills Matrix -->
                                <div class="border-b-2 border-japanese-black shrink-0">
                                    <div class="bg-gray-100 p-1.5 border-b-2 border-japanese-black">
                                        <span class="text-[9px] font-black tracking-widest uppercase ml-2" x-text="t('label_skills')"></span>
                                    </div>
                                    <div class="grid grid-cols-3 bg-gray-50/30">
                                        @foreach(['skill_h1', 'skill_h2', 'skill_h3', 'skill_h4', 'skill_h5', 'skill_h6'] as $skill)
                                        <div class="border-r border-b border-japanese-black/20 p-2 flex justify-between items-center last:border-r-0 min-h-[32px]">
                                            <span class="text-[9px] font-bold uppercase leading-tight pr-1" x-text="t('{{ $skill }}')"></span>
                                            <span class="text-[8px] font-mono text-japanese-red font-black shrink-0">OK</span>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Row 5: Experience (Flexible to fill space) -->
                                <div class="flex-grow flex flex-col">
                                    <div class="bg-japanese-black text-white p-1.5 flex justify-between items-center shrink-0">
                                        <span class="text-[8px] font-black tracking-[0.2em] uppercase" x-text="t('label_exp')"></span>
                                        <span class="text-[6px] font-mono opacity-50" x-text="t('label_record')"></span>
                                    </div>
                                    <div class="flex-grow">
                                        @foreach($experiences->take(3) as $exp)
                                        <div class="border-b border-japanese-black/10 p-3 flex items-start space-x-6 last:border-b-0">
                                            <div class="shrink-0 w-28">
                                                <span class="text-[6px] text-gray-400 block uppercase" x-text="t('label_period')"></span>
                                                <span class="text-[9px] font-mono font-bold">{{ \Carbon\Carbon::parse($exp->start_date)->format('Y.m') }} — {{ $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('Y.m') : 'PRES' }}</span>
                                            </div>
                                            <div class="flex-grow">
                                                <div class="flex justify-between items-baseline mb-1">
                                                    <h4 class="text-[11px] font-black uppercase tracking-tight" x-text="parseT({{ Js::from($exp->getTranslations('company')) }})"></h4>
                                                    <span class="text-[9px] text-japanese-red font-bold uppercase tracking-widest" x-text="parseT({{ Js::from($exp->getTranslations('position')) }})"></span>
                                                </div>
                                                <p class="text-[9px] leading-relaxed text-gray-600 font-medium" x-text="parseT({{ Js::from($exp->getTranslations('description')) }})"></p>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Row 6: Certs & Awards -->
                                <div class="grid grid-cols-12 border-t-2 border-japanese-black shrink-0">
                                    <div class="col-span-6 border-r-2 border-japanese-black flex flex-col">
                                        <div class="border-b border-japanese-black p-1.5 bg-gray-100">
                                            <span class="text-[8px] font-black uppercase tracking-widest" x-text="t('label_certs')"></span>
                                        </div>
                                        <div class="p-2 space-y-1.5">
                                            @foreach(['cert_1', 'cert_2', 'cert_3', 'cert_4'] as $c)
                                            <div class="flex justify-between items-start text-[8px] border-b border-gray-50 pb-1">
                                                <span class="font-bold uppercase leading-tight pr-2" x-text="t('{{ $c }}_title')"></span>
                                                <div class="w-1.5 h-1.5 bg-japanese-red mt-1 shrink-0"></div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-span-6 flex flex-col">
                                        <div class="border-b border-japanese-black p-1.5 bg-gray-100">
                                            <span class="text-[8px] font-black uppercase tracking-widest" x-text="t('label_achievements')"></span>
                                        </div>
                                        <div class="p-2 space-y-2">
                                            <div class="text-[8px] border-b border-gray-50 pb-1">
                                                <p class="font-black uppercase leading-tight" x-text="t('award_1')"></p>
                                                <p class="text-[7px] text-japanese-red font-mono mt-0.5" x-text="t('award_1_sub')"></p>
                                            </div>
                                            <div class="text-[8px] border-b border-gray-50 pb-1">
                                                <p class="font-black uppercase leading-tight" x-text="t('award_2')"></p>
                                                <p class="text-[7px] text-japanese-red font-mono mt-0.5" x-text="t('award_2_sub')"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Formal Footer -->
                            <div class="mt-6 grid grid-cols-12 items-end relative z-10">
                                <div class="col-span-4">
                                    <div class="flex items-center space-x-3 mb-3 grayscale opacity-70">
                                        <div class="w-10 h-10 bg-black flex items-center justify-center p-1">
                                            <div class="w-full h-full border border-white flex flex-wrap content-start">
                                                @for($i=0; $i<16; $i++) <div class="w-1/4 h-1/4 border-[0.5px] border-white/20"></div> @endfor
                                            </div>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[6px] font-mono leading-none" x-text="t('label_scan')"></span>
                                            <span class="text-[8px] font-black mt-1" x-text="t('label_node')"></span>
                                        </div>
                                    </div>
                                    <div class="font-mono text-[7px] text-gray-400 uppercase tracking-tighter leading-tight">
                                        <span x-text="t('label_checksum')"></span>: {{ strtoupper(bin2hex(random_bytes(8))) }}<br>
                                        <span x-text="t('label_timestamp')"></span>: {{ date('Y.m.d_H:i:s') }}
                                    </div>
                                </div>
                                <div class="col-span-4 text-center px-2">
                                    <p class="text-[7px] leading-tight text-gray-400 mb-4 px-4 italic" x-text="t('label_disclaimer')">
                                    </p>
                                    <div class="flex flex-col items-center">
                                        <img src="{{ asset('images/logo.png') }}" class="w-10 h-10 grayscale opacity-30 mb-1">
                                        <span class="text-[9px] font-black tracking-[0.3em] uppercase opacity-60" x-text="t('label_ministry')"></span>
                                    </div>
                                </div>
                                <div class="col-span-4 flex flex-col items-end">
                                    <!-- Square Hanko Seal (Safe Sizing for Export) -->
                                    <div class="w-20 h-20 border-4 border-japanese-red flex items-center justify-center p-3 bg-white shadow-sm mb-2 mr-2">
                                        <div class="w-full h-full border-2 border-japanese-red flex flex-col items-center justify-center font-black text-xl text-japanese-red leading-none text-center font-serif">
                                            <span>輝</span>
                                            <span class="mt-0.5">朗</span>
                                        </div>
                                    </div>
                                    <div class="text-right border-t-2 border-japanese-black pt-1 w-full">
                                        <span class="text-[7px] font-mono block text-gray-400 uppercase" x-text="t('label_auth_signature')"></span>
                                        <span class="text-[11px] font-black uppercase tracking-widest block mt-1">/ G.Y_PRATAMA /</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                        <!-- PAGE 2: ASSET ANNEX -->
                        <div id="profile-page-2" class="bg-white w-[210mm] mx-auto p-[10mm] shadow-2xl relative overflow-hidden text-japanese-black aspect-[210/297] font-serif text-[9px] leading-tight flex flex-col">
                            
                            <!-- Sci-Fi Gold Frame (Middle Layer) -->
                            <div class="absolute inset-4 border-2 border-[#D4AF37] opacity-40 pointer-events-none z-0"></div>
                            <div class="absolute inset-2 border border-[#D4AF37] opacity-10 pointer-events-none z-0"></div>
                            
                            <!-- Sci-Fi Corner Brackets (Gold) -->
                            <div class="absolute top-6 left-6 w-12 h-12 border-t-4 border-l-4 border-[#D4AF37] z-10"></div>
                            <div class="absolute top-6 right-6 w-12 h-12 border-t-4 border-r-4 border-[#D4AF37] z-10"></div>
                            <div class="absolute bottom-6 left-6 w-12 h-12 border-b-4 border-l-4 border-[#D4AF37] z-10"></div>
                            <div class="absolute bottom-6 right-6 w-12 h-12 border-b-4 border-r-4 border-[#D4AF37] z-10"></div>

                            <!-- Logo Watermark -->
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-0 opacity-10">
                                <img src="{{ asset('images/logo.png') }}" class="w-2/3 grayscale brightness-50">
                            </div>
                            
                            <div class="relative z-20 flex-grow flex flex-col px-8 pt-8 pb-32">
                                <div class="flex justify-between items-center mb-6 border-b-4 border-japanese-black pb-2 shrink-0">
                                    <h2 class="text-2xl font-black uppercase tracking-widest" x-text="t('label_projects')"></h2>
                                    <span class="text-[10px] font-mono text-japanese-red font-black" x-text="t('label_annex') + ' // ' + t('label_project_assets')"></span>
                                </div>

                            <div class="grid grid-cols-2 border-2 border-japanese-black relative z-10 flex-grow content-start">
                                @foreach($projects as $project)
                                <div class="border-b border-r border-japanese-black/20 p-3 flex flex-col justify-center group bg-gray-50/10 last:border-b-0">
                                    <div class="flex items-center justify-between mb-1">
                                        <div class="flex items-center space-x-6">
                                            <span class="text-[10px] font-mono text-japanese-red font-bold">#{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            <div>
                                                <h4 class="text-[11px] font-black uppercase leading-tight" x-text="parseT({{ Js::from($project->getTranslations('title')) }})"></h4>
                                                <p class="text-[8px] font-mono text-gray-400 uppercase mt-1" x-text="parseT({{ Js::from($project->getTranslations('category')) }})"></p>
                                            </div>
                                        </div>
                                        <div class="w-4 h-4 border border-japanese-black flex items-center justify-center bg-white transform rotate-45">
                                            <div class="w-2 h-2 bg-japanese-black"></div>
                                        </div>
                                    </div>
                                    <div class="pl-14 mt-1">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-[7px] font-mono text-gray-400">URL:</span>
                                            @if($project->link)
                                            <a href="{{ $project->link }}" target="_blank" class="text-[9px] font-mono text-japanese-red hover:underline break-all font-bold">
                                                {{ str_replace(['http://', 'https://', 'www.'], '', $project->link) }}
                                            </a>
                                            @else
                                            <span class="text-[8px] font-mono text-gray-300 italic uppercase" x-text="t('label_pending')"></span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="mt-8 grid grid-cols-12 items-end relative z-10 shrink-0">
                                <div class="col-span-8">
                                    <div class="bg-gray-100 p-6 border-l-8 border-japanese-black border-2 border-japanese-black">
                                        <h3 class="text-[11px] font-black uppercase mb-3 tracking-widest text-japanese-red" x-text="t('label_footnote')"></h3>
                                        <p class="text-[10px] leading-relaxed text-gray-600 font-medium text-justify" x-text="t('label_footnote_text')">
                                        </p>
                                    </div>
                                    <div class="mt-4 flex justify-between items-end border-t border-japanese-black/20 pt-4">
                                        <div class="font-mono text-[9px] uppercase tracking-widest"><span x-text="t('label_doc_ref')"></span>: G-PRATAMA-{{ date('Y') }}</div>
                                        <div class="text-right">
                                            <p class="text-[11px] font-black tracking-[0.5em] text-japanese-red" x-text="t('label_status') + ': VERIFIED'"></p>
                                            <p class="text-[9px] font-mono mt-1 opacity-50"><span x-text="t('label_ministry')"></span> &copy; {{ date('Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-4 flex flex-col items-end">
                                    <!-- Square Hanko Seal on Page 2 (Safe Sizing) -->
                                    <div class="w-16 h-16 border-4 border-japanese-red flex items-center justify-center p-2.5 bg-white shadow-sm mb-1 mr-2">
                                        <div class="w-full h-full border-2 border-japanese-red flex flex-col items-center justify-center font-black text-base text-japanese-red leading-none text-center font-serif">
                                            <span>輝</span>
                                            <span class="mt-0.5">朗</span>
                                        </div>
                                    </div>
                                    <span class="text-[7px] font-mono text-gray-400 uppercase pr-2" x-text="t('label_auth_signature')"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                
                <!-- Modal Footer -->
                <div class="bg-[#111111] px-6 py-4 border border-white/10 rounded-b-sm flex justify-between items-center shrink-0">
                    <span class="text-white/20 font-mono text-[8px] tracking-[1em] uppercase">SYSTEM_STABLE // DATA_PROTECTED</span>
                    <div class="flex items-center space-x-3">
                        <div class="w-1.5 h-1.5 bg-cyber-green rounded-full shadow-[0_0_8px_#00FF41]"></div>
                        <span class="text-cyber-green font-mono text-[8px] tracking-widest uppercase">ENCRYPTION_ACTIVE</span>
                    </div>
                </div>
            </div>
        </div>
    </template>

    </div>
    <script>
        async function downloadProfilePNG() {
            const page1 = document.getElementById('profile-page-1');
            const page2 = document.getElementById('profile-page-2');
            
            const options = {
                scale: 3,
                useCORS: true,
                backgroundColor: '#FFFFFF',
                logging: false,
            };

            const canvas1 = await html2canvas(page1, options);
            const link1 = document.createElement('a');
            link1.download = `GILANG_YOGA_IDENTITY_P01.png`;
            link1.href = canvas1.toDataURL('image/png', 1.0);
            link1.click();

            const canvas2 = await html2canvas(page2, options);
            const link2 = document.createElement('a');
            link2.download = `GILANG_YOGA_IDENTITY_P02.png`;
            link2.href = canvas2.toDataURL('image/png', 1.0);
            link2.click();
        }

        async function downloadProfilePDF() {
            const { jsPDF } = window.jspdf;
            const page1 = document.getElementById('profile-page-1');
            const page2 = document.getElementById('profile-page-2');
            
            const options = {
                scale: 3,
                useCORS: true,
                backgroundColor: '#FFFFFF',
                logging: false,
            };

            const pdf = new jsPDF('p', 'mm', 'a4');
            const imgWidth = 210;
            const imgHeight = 297;

            const canvas1 = await html2canvas(page1, options);
            const imgData1 = canvas1.toDataURL('image/jpeg', 0.95);
            pdf.addImage(imgData1, 'JPEG', 0, 0, imgWidth, imgHeight);

            pdf.addPage();
            const canvas2 = await html2canvas(page2, options);
            const imgData2 = canvas2.toDataURL('image/jpeg', 0.95);
            pdf.addImage(imgData2, 'JPEG', 0, 0, imgWidth, imgHeight);

            pdf.save(`GILANG_YOGA_IDENTITY_REPORT.pdf`);
        }
    </script>
@endsection
