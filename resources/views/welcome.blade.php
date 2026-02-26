<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 1 MAJA - Monitoring Kebersihan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <nav class="sticky top-0 z-50 glass border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo SMKN 1 MAJA" class="h-10 w-auto object-contain drop-shadow-sm">
                <div class="flex flex-col leading-none">
                    <span class="font-extrabold text-xl tracking-tight text-slate-800 uppercase">SMKN 1 MAJA</span>
                    <span class="text-[9px] font-bold text-blue-600 tracking-[0.2em] uppercase">Monitoring Kebersihan</span>
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-8 text-sm font-semibold tracking-wide uppercase">
                <a href="/" class="text-blue-600">Beranda</a>
                <a href="{{ route('publik.kelas') }}" class="text-slate-500 hover:text-blue-600 transition">Data Kelas</a>
                <a href="{{ route('login') }}" class="px-5 py-2.5 bg-slate-900 text-white rounded-full hover:bg-blue-600 transition shadow-lg shadow-slate-200">Login Petugas</a>
            </div>
        </div>
    </nav>

    <header class="bg-white pt-16 pb-32">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <span class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-xs font-bold uppercase tracking-widest mb-6 inline-block">Sistem Monitoring Terpadu</span>
            <h1 class="text-5xl md:text-6xl font-black text-slate-900 mb-6 leading-tight">Sekolah <span class="text-blue-600 italic">Bersih & Nyaman.</span></h1>
            <p class="text-slate-500 text-lg italic mb-12 max-w-2xl mx-auto">"{{ $randomQuote }}"</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 p-8 rounded-[2.5rem] shadow-xl shadow-emerald-100 text-white text-left relative overflow-hidden group transition-transform hover:-translate-y-1">
                    <div class="relative z-10">
                        <span class="bg-white/20 px-3 py-1 rounded-full text-[10px] font-bold uppercase mb-4 inline-block tracking-widest">🏆 Peringkat Tertinggi</span>
                        <h3 class="text-4xl font-black mb-1 tracking-tight">{{ $terbersih->nama_kelas ?? '-' }}</h3>
                        <p class="opacity-80 font-medium">Skor Kebersihan: {{ $terbersih->skor_akhir ?? 0 }}/100</p>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-rose-500 to-red-600 p-8 rounded-[2.5rem] shadow-xl shadow-rose-100 text-white text-left relative overflow-hidden group transition-transform hover:-translate-y-1">
                    <div class="relative z-10">
                        <span class="bg-white/20 px-3 py-1 rounded-full text-[10px] font-bold uppercase mb-4 inline-block tracking-widest">📢 Perlu Perhatian</span>
                        <h3 class="text-4xl font-black mb-1 tracking-tight">{{ $terkotor->nama_kelas ?? '-' }}</h3>
                        <p class="opacity-80 font-medium">Skor Kebersihan: {{ $terkotor->skor_akhir ?? 0 }}/100</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 -mt-16 pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-7 bg-white p-8 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="font-extrabold text-slate-800 tracking-tight">Visualisasi Tren Skor</h3>
                    <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full">Data Realtime</span>
                </div>
                <div class="h-80">
                    <canvas id="mainChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-5 bg-white p-8 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                <h3 class="font-extrabold text-slate-800 mb-8 tracking-tight text-xl flex items-center">
                    <span class="w-1.5 h-6 bg-green-500 rounded-full mr-3"></span>
                    Leaderboard
                </h3>
                <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                    @forelse($rankings as $index => $r)
                    <div class="flex items-center justify-between p-4 rounded-2xl transition duration-300 {{ $index == 0 ? 'bg-blue-50 border border-blue-100' : 'bg-slate-50 hover:bg-slate-100' }}">
                        <div class="flex items-center space-x-4">
                            <span class="text-lg font-black {{ $index == 0 ? 'text-blue-600' : 'text-slate-300' }}">#{{ $index + 1 }}</span>
                            <span class="font-bold text-slate-700">{{ $r->nama_kelas }}</span>
                        </div>
                        <span class="font-black text-slate-800 bg-white px-3 py-1 rounded-lg shadow-sm border border-slate-100">{{ $r->skor_akhir }}</span>
                    </div>
                    @empty
                    <p class="text-center text-slate-400 py-10 italic font-medium uppercase tracking-widest text-xs">Belum ada data nilai</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <footer class="py-12 text-center border-t border-slate-200">
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em]">&copy; 2026 SMKN 1 MAJA • Daffa Islamy Fasha</p>
    </footer>

    <script>
        const ctx = document.getElementById('mainChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Skor Kebersihan',
                    data: @json($chartData),
                    borderColor: '#2563eb',
                    borderWidth: 4,
                    backgroundColor: 'rgba(37, 99, 235, 0.05)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 3
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>