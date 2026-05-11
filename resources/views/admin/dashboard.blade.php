<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD // SYSTEM_ROOT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #0A0A0A; color: white; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .japanese-red { color: #BC002D; }
        .bg-japanese-red { background-color: #BC002D; }
        .tech-border { border: 1px solid rgba(255,255,255,0.1); position: relative; }
        .tech-border::before { content: ''; position: absolute; top: -1px; left: -1px; width: 4px; height: 4px; border-top: 2px solid #BC002D; border-left: 2px solid #BC002D; }
        .tech-border::after { content: ''; position: absolute; bottom: -1px; right: -1px; width: 4px; height: 4px; border-bottom: 2px solid #BC002D; border-right: 2px solid #BC002D; }
    </style>
</head>
<body x-data="{ activeTab: 'experience', editingItem: null }">
    <!-- Header -->
    <header class="bg-black/50 border-b border-white/10 sticky top-0 z-50 backdrop-blur-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-japanese-red flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                </div>
                <div>
                    <h1 class="font-black uppercase tracking-tighter text-xl">System_Root</h1>
                    <p class="japanese-red font-mono text-[9px] tracking-[0.3em]">OPERATOR: GILANG_Y538</p>
                </div>
            </div>
            <div class="flex items-center space-x-6">
                <a href="/" target="_blank" class="text-[10px] font-mono uppercase tracking-widest text-gray-400 hover:text-white transition-colors">View_Live_Site</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[10px] font-mono uppercase tracking-widest text-japanese-red hover:text-white transition-colors">Terminate_Session</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-12">
        <!-- Main Tabs -->
        <div class="flex space-x-12 mb-12 border-b border-white/5">
            <button @click="activeTab = 'experience'; editingItem = null" :class="activeTab === 'experience' ? 'border-japanese-red text-white' : 'border-transparent text-gray-500'" class="pb-6 border-b-2 font-mono text-xs uppercase tracking-widest transition-all">Experience_Registry</button>
            <button @click="activeTab = 'project'; editingItem = null" :class="activeTab === 'project' ? 'border-japanese-red text-white' : 'border-transparent text-gray-500'" class="pb-6 border-b-2 font-mono text-xs uppercase tracking-widest transition-all">Project_Assets</button>
        </div>

        @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 mb-8 font-mono text-xs uppercase tracking-widest">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-japanese-red/10 border border-japanese-red p-4 mb-8 font-mono text-xs uppercase tracking-widest text-japanese-red">
            <p class="font-bold mb-2">ERROR_REPORT:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Experience Content -->
        <div x-show="activeTab === 'experience'" class="grid grid-cols-12 gap-12">
            <!-- Form -->
            <div class="col-span-12 lg:col-span-5">
                <div class="bg-white/5 p-8 tech-border">
                    <h3 class="font-bold mb-8 uppercase tracking-widest text-japanese-red" x-text="editingItem ? 'Update_Experience' : 'Add_New_Node'"></h3>
                    <form action="{{ route('admin.experience.save') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="id" :value="editingItem?.id">
                        
                        <!-- Lang Tabs -->
                        <div x-data="{ langTab: 'en' }">
                            <div class="flex space-x-2 mb-6">
                                <template x-for="l in ['en', 'id', 'jp']">
                                    <button type="button" @click="langTab = l" :class="langTab === l ? 'bg-japanese-red text-white' : 'bg-white/10 text-gray-500'" class="px-4 py-1 text-[9px] font-mono uppercase tracking-widest transition-all" x-text="l"></button>
                                </template>
                            </div>

                            <template x-for="l in ['en', 'id', 'jp']">
                                <div x-show="langTab === l" class="space-y-6">
                                    <div>
                                        <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest" x-text="'Company_Name_' + l"></label>
                                        <input type="text" :name="'company['+l+']'" :value="editingItem?.company?.[l] || ''" class="w-full bg-black/30 border border-white/10 p-3 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest" x-text="'Position_' + l"></label>
                                        <input type="text" :name="'position['+l+']'" :value="editingItem?.position?.[l] || ''" class="w-full bg-black/30 border border-white/10 p-3 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest" x-text="'Description_' + l"></label>
                                        <textarea :name="'description['+l+']'" x-text="editingItem?.description?.[l] || ''" rows="5" class="w-full bg-black/30 border border-white/10 p-3 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm"></textarea>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest">Start_Date</label>
                                <input type="date" name="start_date" :value="editingItem?.start_date?.split(' ')[0]" class="w-full bg-black/30 border border-white/10 p-3 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm" required>
                            </div>
                            <div>
                                <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest">End_Date</label>
                                <input type="date" name="end_date" :value="editingItem?.end_date?.split(' ')[0]" class="w-full bg-black/30 border border-white/10 p-3 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm">
                            </div>
                        </div>

                        <div class="pt-8">
                            <button type="submit" class="w-full py-4 bg-japanese-red text-white font-black uppercase tracking-[0.4em] hover:bg-white hover:text-japanese-black transition-all">Execute_Sync</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- List -->
            <div class="col-span-12 lg:col-span-7 space-y-4">
                <h3 class="text-gray-500 font-bold mb-4 uppercase tracking-widest text-xs">Registered_Experience_Nodes</h3>
                @foreach($experiences as $exp)
                <div class="bg-white/5 p-6 border border-white/5 flex justify-between items-center group hover:bg-white/10 transition-all">
                    <div>
                        <h4 class="text-white font-bold uppercase tracking-widest">{{ $exp->getTranslation('company', 'en') }}</h4>
                        <p class="text-japanese-red text-[10px] font-mono uppercase tracking-widest">{{ $exp->getTranslation('position', 'en') }}</p>
                    </div>
                    <div class="flex items-center space-x-6">
                        <button @click="editingItem = {{ Js::from($exp->getTranslations()) }}; editingItem.id = {{ $exp->id }}; editingItem.start_date = '{{ $exp->start_date }}'; editingItem.end_date = '{{ $exp->end_date }}'" class="text-[10px] font-mono text-gray-400 hover:text-white uppercase tracking-widest">Edit</button>
                        <form action="{{ route('admin.experience.delete', $exp) }}" method="POST" onsubmit="return confirm('Terminate this node?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-[10px] font-mono text-japanese-red/50 hover:text-japanese-red uppercase tracking-widest">Delete</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Project Content -->
        <div x-show="activeTab === 'project'" class="grid grid-cols-12 gap-12">
            <!-- Form -->
            <div class="col-span-12 lg:col-span-5">
                <div class="bg-white/5 p-8 tech-border">
                    <h3 class="font-bold mb-8 uppercase tracking-widest text-japanese-red" x-text="editingItem ? 'Update_Project' : 'Register_Asset'"></h3>
                    <form action="{{ route('admin.project.save') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <input type="hidden" name="id" :value="editingItem?.id">
                        
                        <!-- Lang Tabs -->
                        <div x-data="{ langTab: 'en' }">
                            <div class="flex space-x-2 mb-6">
                                <template x-for="l in ['en', 'id', 'jp']">
                                    <button type="button" @click="langTab = l" :class="langTab === l ? 'bg-japanese-red text-white' : 'bg-white/10 text-gray-500'" class="px-4 py-1 text-[9px] font-mono uppercase tracking-widest transition-all" x-text="l"></button>
                                </template>
                            </div>

                            <template x-for="l in ['en', 'id', 'jp']">
                                <div x-show="langTab === l" class="space-y-6">
                                    <div>
                                        <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest" x-text="'Project_Title_' + l"></label>
                                        <input type="text" :name="'title['+l+']'" :value="editingItem?.title?.[l] || ''" class="w-full bg-black/30 border border-white/10 p-3 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest" x-text="'Category_' + l"></label>
                                        <input type="text" :name="'category['+l+']'" :value="editingItem?.category?.[l] || ''" class="w-full bg-black/30 border border-white/10 p-3 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm">
                                    </div>
                                    <div>
                                        <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest" x-text="'Description_' + l"></label>
                                        <textarea :name="'description['+l+']'" x-text="editingItem?.description?.[l] || ''" rows="5" class="w-full bg-black/30 border border-white/10 p-3 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm"></textarea>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div>
                            <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest">External_Link</label>
                            <input type="url" name="link" :value="editingItem?.link || ''" class="w-full bg-black/30 border border-white/10 p-3 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm">
                        </div>

                        <div>
                            <label class="text-[9px] font-mono text-gray-500 block mb-2 uppercase tracking-widest">Media_Upload (Payload)</label>
                            <input type="file" name="image" class="text-xs font-mono text-gray-400">
                            <template x-if="editingItem?.image">
                                <img :src="editingItem.image" class="mt-4 w-32 aspect-video object-cover border border-white/10">
                            </template>
                        </div>

                        <div class="pt-8">
                            <button type="submit" class="w-full py-4 bg-japanese-red text-white font-black uppercase tracking-[0.4em] hover:bg-white hover:text-japanese-black transition-all">Upload_Asset</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- List -->
            <div class="col-span-12 lg:col-span-7 space-y-4">
                <h3 class="text-gray-500 font-bold mb-4 uppercase tracking-widest text-xs">Asset_Database_Status</h3>
                @foreach($projects as $proj)
                <div class="bg-white/5 p-6 border border-white/5 flex justify-between items-center group hover:bg-white/10 transition-all">
                    <div class="flex items-center space-x-6">
                        <img src="{{ $proj->image }}" class="w-16 aspect-video object-cover border border-white/5">
                        <div>
                            <h4 class="text-white font-bold uppercase tracking-widest">{{ $proj->getTranslation('title', 'en') }}</h4>
                            <p class="text-japanese-red text-[10px] font-mono uppercase tracking-widest">{{ $proj->getTranslation('category', 'en') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6">
                        <button @click="editingItem = {{ Js::from($proj->getTranslations()) }}; editingItem.id = {{ $proj->id }}; editingItem.image = '{{ $proj->image }}'; editingItem.link = '{{ $proj->link }}'" class="text-[10px] font-mono text-gray-400 hover:text-white uppercase tracking-widest">Edit</button>
                        <form action="{{ route('admin.project.delete', $proj) }}" method="POST" onsubmit="return confirm('Purge this asset?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-[10px] font-mono text-japanese-red/50 hover:text-japanese-red uppercase tracking-widest">Delete</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>
</body>
</html>
