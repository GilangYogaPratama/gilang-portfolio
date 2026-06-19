@extends('layouts.app')

@section('content')
    <div id="projects-container" class="pt-40 pb-32 bg-[#F8F8F8]">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-20 gap-8" data-aos="fade-up">
                <div>
                    <a href="/" class="text-japanese-red font-mono text-[10px] uppercase tracking-widest mb-6 inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        <span x-text="t('projects_back')"></span>
                    </a>
                    <h1 class="text-4xl md:text-7xl font-black uppercase tracking-tighter" x-text="t('projects_title')"></h1>
                </div>
                <div class="data-readout">TOTAL_ENTRIES: {{ $projects->count() }}<br><span x-text="t('status_accessed')"></span></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projects as $project)
                <div class="group cursor-pointer tech-border p-4 bg-white hover:shadow-2xl transition-all" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                    <div class="overflow-hidden mb-6 relative">
                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" class="w-full aspect-video object-cover grayscale brightness-90 group-hover:grayscale-0 group-hover:brightness-100 transition-all duration-700">
                        <div class="absolute top-4 left-4 data-readout bg-japanese-black/80 text-white px-2 py-1">ID:_{{ str_pad($project->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div>
                        <span class="text-japanese-red font-mono text-[10px] uppercase tracking-widest mb-1 block" x-text="parseT({{ Js::from($project->getTranslations('category')) }})">{{ $project->category }}</span>
                        <h3 class="text-2xl font-black uppercase tracking-tighter mb-4" x-text="parseT({{ Js::from($project->getTranslations('title')) }})">{{ $project->title }}</h3>
                        <p class="text-gray-500 text-sm line-clamp-2 mb-6" x-text="parseT({{ Js::from($project->getTranslations('description')) }})">{{ $project->description }}</p>
                        <a href="{{ $project->link }}" target="_blank" class="text-xs font-black uppercase tracking-widest border-b-2 border-japanese-black hover:border-japanese-red transition-all inline-block pb-1 project-view-link" x-text="t('projects_view')"></a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
