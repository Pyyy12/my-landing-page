<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeoStudio | Digital Innovation Peak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; cursor: default; }
        .mesh-bg {
            background-color: #0b0f1a;
            background-image: 
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.1) 0px, transparent 50%);
        }
        .glass-nav {
            background: rgba(11, 15, 26, 0.75);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* --- Perbaikan Kotak Ikon: Glowing Glass Effect --- */
        .icon-box {
            position: relative;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(236, 72, 153, 0.2));
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Efek cahaya di belakang ikon */
        .icon-box::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, rgba(99, 102, 241, 0.4) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .group:hover .icon-box {
            transform: scale(1.1) rotate(12deg);
            border-color: rgba(99, 102, 241, 0.6);
            box-shadow: 0 0 30px rgba(79, 70, 229, 0.4);
        }
        
        .group:hover .icon-box::after {
            opacity: 1;
        }

        /* --- Hover Card --- */
        .card-premium {
            background: linear-gradient(145deg, rgba(22, 27, 44, 0.8), rgba(15, 20, 35, 0.9));
            border-radius: 32px;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .card-premium:hover { transform: translateY(-12px); border-color: rgba(99, 102, 241, 0.4); }

        /* Modal Animation */
        .modal-hidden { display: none; }
        .modal-active { display: flex; animation: fadeIn 0.3s forwards; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .reveal-item { opacity: 0; transform: translateY(30px); transition: all 0.9s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-item.active { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="mesh-bg text-white selection:bg-indigo-500 overflow-x-hidden">

    <div id="cursor" class="fixed w-[400px] h-[400px] bg-indigo-500/10 rounded-full pointer-events-none blur-[100px] -translate-x-1/2 -translate-y-1/2 z-0"></div>

    <div id="global-modal" class="modal-hidden fixed inset-0 z-[100] items-center justify-center p-6 bg-black/80 backdrop-blur-md">
        <div class="bg-[#161b2c] border border-white/10 w-full max-w-2xl rounded-[40px] p-10 relative shadow-2xl">
            <button onclick="closeModal()" class="absolute top-6 right-6 p-2 hover:bg-white/10 rounded-full transition">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <div id="modal-content" class="text-center"></div>
        </div>
    </div>

    <nav class="fixed top-0 w-full z-50 glass-nav">
        <div class="container mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-3 group cursor-pointer" onclick="window.location.reload()">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg group-hover:rotate-6 transition-transform">
                    <i data-lucide="component" class="text-white w-5 h-5"></i>
                </div>
                <span class="text-xl font-bold tracking-tighter">NEO<span class="text-indigo-500">STUDIO.</span></span>
            </div>
            
            <div class="flex items-center gap-8 text-[11px] font-bold uppercase tracking-widest">
                <div class="hidden md:flex gap-8 text-gray-400">
                    <a href="#services" class="hover:text-white transition-colors">Services</a>
                    <a href="#portfolio" class="hover:text-white transition-colors">Portfolio</a>
                </div>
                <a href="/admin" class="px-6 py-2.5 bg-white text-black rounded-full hover:bg-indigo-600 hover:text-white transition-all shadow-lg active:scale-95">
                    Admin Panel
                </a>
            </div>
        </div>
    </nav>

    <section class="relative pt-60 pb-32 px-6">
        <div class="container mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full bg-white/5 border border-white/10 text-gray-300 text-[10px] font-bold uppercase tracking-widest mb-10 reveal-item active">
                Visionary Web Solutions 2026
            </div>
            
            <h1 class="text-6xl md:text-9xl font-extrabold mb-10 tracking-tight leading-[0.8] reveal-item active" style="transition-delay: 100ms">
                Design the <br> <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 italic">Unimagined.</span>
            </h1>
            
            <p class="text-gray-400 text-lg md:text-xl max-w-2xl mx-auto mb-16 font-medium reveal-item active" style="transition-delay: 200ms">
                Kami mengubah kode statis Laravel menjadi pengalaman visual yang bernafas. Platform dinamis dengan kendali penuh di tangan Anda.
            </p>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-5 reveal-item active" style="transition-delay: 300ms">
                <a href="#services" class="min-w-[200px] px-10 py-4 bg-indigo-600 text-white text-sm font-bold rounded-2xl transition-all hover:shadow-indigo-500/20 active:scale-95">
                    Start Exploration
                </a>
                <button onclick="openVideo()" class="min-w-[200px] flex items-center justify-center gap-3 px-10 py-4 bg-white/5 border border-white/10 rounded-2xl backdrop-blur-sm hover:bg-white/10 transition-all active:scale-95 group">
                    <i data-lucide="play" class="text-indigo-400 w-4 h-4 fill-current"></i>
                    <span class="text-sm font-bold uppercase tracking-widest">Watch Reel</span>
                </button>
            </div>
        </div>
    </section>
<section id="portfolio" class="container mx-auto px-6 py-32 border-t border-white/5">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6 reveal-item">
            <div>
                <h2 class="text-5xl font-extrabold tracking-tight mb-4 uppercase">Latest Projects.</h2>
                <p class="text-gray-400">Pekerjaan pilihan yang menunjukkan detail artistik kami.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div class="group relative card-premium overflow-hidden reveal-item">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" alt="Work" class="w-full h-[400px] object-cover opacity-50 group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0b0f1a] to-transparent p-10 flex flex-col justify-end">
                    <h4 class="text-2xl font-bold">E-Commerce Redesign</h4>
                    <p class="text-gray-400 text-sm">Web Application / UI/UX</p>
                </div>
            </div>
            <div class="group relative card-premium overflow-hidden reveal-item" style="transition-delay: 200ms">
                <img src="https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&w=800&q=80" alt="Work" class="w-full h-[400px] object-cover opacity-50 group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0b0f1a] to-transparent p-10 flex flex-col justify-end">
                    <h4 class="text-2xl font-bold">Fintech Dashboard</h4>
                    <p class="text-gray-400 text-sm">Dashboard / SaaS</p>
                </div>
            </div>
        </div>
    </section>
    <section id="services" class="container mx-auto px-6 pb-52">
        <div class="flex items-center gap-4 mb-20 reveal-item">
            <h2 class="text-4xl font-extrabold tracking-tight uppercase">Our Expertise.</h2>
            <div class="h-px flex-grow bg-white/10"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @forelse($services as $service)
            <div class="group card-premium h-full reveal-item p-10 flex flex-col justify-between">
                <div>
                    <div class="icon-box w-20 h-20 rounded-3xl mb-12">
                        <i data-lucide="{{ $service->icon }}" class="text-white group-hover:text-white w-9 h-9 relative z-10 transition-colors"></i>
                    </div>

                    <h3 class="text-3xl font-bold mb-6 tracking-tight text-white/90 group-hover:text-indigo-400 transition-colors uppercase">
                        {{ $service->title }}
                    </h3>
                    <p class="text-gray-500 leading-relaxed font-medium mb-10 line-clamp-3">
                        {{ $service->description }}
                    </p>
                </div>
                
                <button onclick="openLearnMore('{{ $service->title }}', '{{ $service->description }}', '{{ $service->icon }}')" class="flex items-center gap-4 text-xs font-black uppercase tracking-[0.2em] text-indigo-400 hover:text-white transition-all group/btn">
                    Learn More 
                    <div class="w-10 h-10 rounded-full border border-indigo-500/30 flex items-center justify-center group-hover/btn:bg-indigo-600 group-hover/btn:border-indigo-600 transition-all">
                        <i data-lucide="chevron-right" class="w-4 h-4 text-white"></i>
                    </div>
                </button>
            </div>
            @empty
            <div class="col-span-3 text-center py-20 bg-white/2 border border-dashed border-white/10 rounded-[40px]">
                <p class="text-gray-500 font-bold uppercase">No data found. Visit Admin Panel.</p>
            </div>
            @endforelse
        </div>
    </section>

    <script>
        lucide.createIcons();

        // Modal Logic
        const modal = document.getElementById('global-modal');
        const modalContent = document.getElementById('modal-content');

        function openLearnMore(title, desc, icon) {
            modalContent.innerHTML = `
                <div class="w-24 h-24 bg-indigo-600 rounded-[32px] flex items-center justify-center mx-auto mb-10 shadow-2xl">
                    <i data-lucide="${icon}" class="text-white w-12 h-12"></i>
                </div>
                <h2 class="text-5xl font-black mb-8 tracking-tighter text-center uppercase">${title}</h2>
                <p class="text-gray-400 text-xl leading-relaxed font-medium text-center italic">"${desc}"</p>
                <div class="mt-12 text-center">
                    <button onclick="closeModal()" class="px-12 py-4 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition">Close Detail</button>
                </div>
            `;
            modal.classList.remove('modal-hidden');
            modal.classList.add('modal-active');
            lucide.createIcons();
        }

        function openVideo() {
            modalContent.innerHTML = `
                <div class="aspect-video w-full rounded-3xl overflow-hidden bg-black shadow-2xl">
                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                </div>
                <h3 class="text-2xl font-bold mt-8 text-center uppercase tracking-widest">NeoStudio Showreel 2026</h3>
            `;
            modal.classList.remove('modal-hidden');
            modal.classList.add('modal-active');
        }

        function closeModal() {
            modal.classList.remove('modal-active');
            modal.classList.add('modal-hidden');
            modalContent.innerHTML = '';
        }

        window.onclick = function(event) { if (event.target == modal) closeModal(); }

        // Cursor Glow
        const cursor = document.getElementById('cursor');
        document.addEventListener('mousemove', e => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
        });

        // Scroll Reveal
        function reveal() {
            const reveals = document.querySelectorAll(".reveal-item");
            reveals.forEach(el => {
                const windowHeight = window.innerHeight;
                const elementTop = el.getBoundingClientRect().top;
                if (elementTop < windowHeight - 100) el.classList.add("active");
            });
        }
        window.addEventListener("scroll", reveal);
        window.addEventListener("load", reveal);
    </script>
</body>
</html>