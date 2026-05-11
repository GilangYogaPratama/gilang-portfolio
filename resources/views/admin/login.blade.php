<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TERMINAL_LOGIN // SYSTEM_ROOT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #0A0A0A; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .japanese-red { color: #BC002D; }
        .bg-japanese-red { background-color: #BC002D; }
        .glow { text-shadow: 0 0 10px rgba(188, 0, 45, 0.5); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
    <!-- Animated BG -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-japanese-red/20 via-transparent to-transparent"></div>
    </div>

    <div class="w-full max-w-md relative z-10">
        <div class="bg-white/5 border border-white/10 p-10 backdrop-blur-xl">
            <!-- Header -->
            <div class="mb-12 text-center">
                <div class="w-16 h-16 bg-japanese-red mx-auto mb-6 flex items-center justify-center shadow-[0_0_30px_rgba(188,0,45,0.3)]">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h1 class="text-white text-2xl font-black uppercase tracking-tighter glow">System_Access</h1>
                <p class="text-japanese-red font-mono text-[10px] tracking-[0.3em] mt-2">ENCRYPTION_LAYER_01</p>
            </div>

            @if($errors->any())
            <div class="bg-japanese-red/10 border border-japanese-red p-4 mb-8">
                <p class="text-japanese-red text-xs font-mono uppercase tracking-widest">{{ $errors->first() }}</p>
            </div>
            @endif

            <form action="{{ route('admin.login') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="text-japanese-red text-[10px] font-mono block mb-2 uppercase tracking-widest">Operator_Email</label>
                    <input type="email" name="email" value="gilangy538@gmail.com" class="w-full bg-white/5 border border-white/10 p-4 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm" required>
                </div>
                <div>
                    <label class="text-japanese-red text-[10px] font-mono block mb-2 uppercase tracking-widest">Access_Key</label>
                    <input type="password" name="password" class="w-full bg-white/5 border border-white/10 p-4 text-white outline-none focus:border-japanese-red transition-all font-mono text-sm" required autofocus>
                </div>
                
                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-japanese-red text-white font-black uppercase tracking-[0.4em] hover:bg-white hover:text-japanese-black transition-all shadow-lg shadow-japanese-red/20">Authorize_Entry</button>
                </div>
            </form>

            <div class="mt-12 pt-8 border-t border-white/5 flex justify-between items-center opacity-30">
                <span class="text-white font-mono text-[8px] uppercase tracking-widest">Status: Waiting</span>
                <span class="text-white font-mono text-[8px] uppercase tracking-widest">Loc: Shirasagi_Hime</span>
            </div>
        </div>
    </div>
</body>
</html>
