<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeoStudio | Backend Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #0b0f1a; color: white; }
        
        .mesh-bg {
            background-image: 
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(236, 72, 153, 0.1) 0px, transparent 50%);
            min-height: 100vh;
        }

        .glass-panel {
            background: rgba(22, 27, 44, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .input-premium {
            background: rgba(11, 15, 26, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }

        .input-premium:focus {
            border-color: #6366f1;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.2);
            outline: none;
        }
    </style>
</head>
<body class="mesh-bg font-sans antialiased py-12 px-4">

    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
            <div>
                <h2 class="text-4xl font-[800] tracking-tighter uppercase italic">
                    Control <span class="text-indigo-500">Center.</span>
                </h2>
                <p class="text-gray-500 font-medium mt-1 uppercase tracking-widest text-[10px]">Manage your dynamic content assets</p>
            </div>
            <a href="/" class="flex items-center gap-2 px-6 py-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl transition-all text-sm font-bold uppercase tracking-widest group">
                <i data-lucide="external-link" class="w-4 h-4 group-hover:text-indigo-400"></i>
                Live Site
            </a>
        </div>
        
        @if(session('success'))
            <div class="bg-indigo-500/20 border border-indigo-500/50 text-indigo-300 p-4 rounded-2xl mb-8 flex items-center gap-3 animate-pulse font-bold text-sm">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-4">
                <div class="glass-panel p-8 rounded-[32px] sticky top-10">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i data-lucide="plus-circle" class="text-white w-5 h-5"></i>
                        </div>
                        <h3 class="text-lg font-extrabold uppercase tracking-tight">Add New Asset</h3>
                    </div>

                    <form action="{{ route('admin.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-500 tracking-[0.2em] mb-2">Service Title</label>
                            <input type="text" name="title" class="w-full input-premium p-4 rounded-2xl text-sm" placeholder="e.g. Web Architecture" required>
                        </div>
                        
                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-500 tracking-[0.2em] mb-2">Lucide Icon Name</label>
                            <input type="text" name="icon" class="w-full input-premium p-4 rounded-2xl text-sm" placeholder="zap, cpu, monitor, globe..." required>
                            <div class="flex items-center gap-1 mt-2 text-gray-600">
                                <i data-lucide="help-circle" class="w-3 h-3"></i>
                                <span class="text-[9px] font-bold italic uppercase">Find icons at lucide.dev</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-500 tracking-[0.2em] mb-2">Strategic Description</label>
                            <textarea name="description" rows="4" class="w-full input-premium p-4 rounded-2xl text-sm resize-none" placeholder="Explain the core value..." required></textarea>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white py-4 rounded-2xl font-black uppercase tracking-widest text-[11px] transition-all shadow-xl shadow-indigo-600/20 active:scale-95">
                            Update Engine
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="glass-panel rounded-[32px] overflow-hidden">
                    <div class="p-8 border-b border-white/5 bg-white/[0.02]">
                        <h3 class="text-sm font-black uppercase tracking-[0.3em] text-gray-400 italic">Active Database Records</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b border-white/5">
                                    <th class="p-6 text-[10px] font-black uppercase text-gray-500 tracking-[0.2em]">Asset Visual</th>
                                    <th class="p-6 text-[10px] font-black uppercase text-gray-500 tracking-[0.2em]">Title & Intelligence</th>
                                    <th class="p-6 text-[10px] font-black uppercase text-gray-500 tracking-[0.2em] text-right">Operations</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @forelse($services as $service)
                                <tr class="hover:bg-white/[0.02] transition-colors group">
                                    <td class="p-6">
                                        <div class="w-12 h-12 bg-white/5 border border-white/10 rounded-xl flex items-center justify-center group-hover:border-indigo-500/50 transition-all">
                                            <i data-lucide="{{ $service->icon ?? 'zap' }}" class="w-5 h-5 text-indigo-400"></i>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <div class="font-bold text-white uppercase tracking-tight text-sm mb-1">{{ $service->title }}</div>
                                        <div class="text-xs text-gray-500 max-w-xs line-clamp-1 italic font-medium">{{ $service->description }}</div>
                                    </td>
                                    <td class="p-6 text-right">
                                        <form action="{{ route('admin.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Initiate record deletion?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="w-10 h-10 rounded-full border border-red-500/30 flex items-center justify-center mx-auto hover:bg-red-500 hover:text-white transition-all group">
                                                <i data-lucide="trash-2" class="w-4 h-4 text-red-500 group-hover:text-white"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="p-20 text-center">
                                        <div class="flex flex-col items-center gap-4">
                                            <i data-lucide="database-zap" class="w-12 h-12 text-gray-800"></i>
                                            <p class="text-gray-600 font-bold uppercase tracking-widest text-xs italic">System Memory Empty</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>