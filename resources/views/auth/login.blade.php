<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-[#f8fafc] px-4 py-12 relative overflow-hidden">
        
        <div class="absolute top-0 left-0 w-full h-64 bg-blue-600"></div>
        <div class="absolute top-48 left-0 w-full h-64 bg-[#f8fafc] -skew-y-3"></div>

        <div class="relative w-full max-w-[450px]">
            <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-100 overflow-hidden">
                
                <div class="pt-12 pb-6 px-10 text-center">
                    <div class="inline-flex items-center justify-center mb-6">
                        <img src="{{ asset('images/logo-sekolah.png') }}" 
                             alt="Logo SMKN 1 MAJA" 
                             class="w-24 h-24 object-contain drop-shadow-xl transform hover:scale-110 transition duration-300">
                    </div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Login Petugas</h2>
                    <p class="mt-2 text-sm text-slate-400 font-medium italic">SMKN 1 MAJA Monitoring System</p>
                </div>

                <div class="p-10 pt-4">
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <div>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-blue-600 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                                </span>
                                <input id="email" name="email" type="email" required autofocus
                                    class="block w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition duration-200 outline-none"
                                    placeholder="Alamat Email">
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-blue-600 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </span>
                                <input id="password" name="password" type="password" required
                                    class="block w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition duration-200 outline-none"
                                    placeholder="Kata Sandi">
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between px-1">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                                <span class="ml-2 text-xs font-bold text-slate-500 uppercase tracking-widest">Ingat Saya</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-bold text-blue-600 hover:underline uppercase tracking-widest">Lupa?</a>
                            @endif
                        </div>

                        <div class="pt-2">
                            <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all duration-300 transform active:scale-95 tracking-widest text-xs uppercase">
                                Masuk Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-8 text-center">
                <a href="/" class="group flex items-center justify-center space-x-2">
                    <span class="text-slate-400 group-hover:text-blue-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path></svg>
                    </span>
                    <span class="text-xs font-black text-slate-400 group-hover:text-blue-600 transition uppercase tracking-[0.2em]">Kembali Ke Beranda</span>
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>