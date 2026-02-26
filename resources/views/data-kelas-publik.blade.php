<x-guest-layout>
    <div class="min-h-screen bg-gray-100 py-6">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-t-2xl shadow-sm border-b border-gray-200 p-6 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">DATA WALI KELAS</h1>
                    <p class="text-sm text-gray-500 font-medium">Daftar Inventaris Ruangan & Penanggung Jawab</p>
                </div>
                <a href="{{ route('beranda') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold uppercase transition">
                    Kembali
                </a>
            </div>

            <div class="bg-white rounded-b-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Nama Kelas</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Wali Kelas</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($data_kelas as $index => $k)
                            <tr class="hover:bg-blue-50/50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400 font-mono">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-lg font-bold text-gray-800">{{ $k->nama_kelas }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs mr-3">
                                            {{ substr($k->nama_walikelas ?? '?', 0, 1) }}
                                        </div>
                                        <div class="text-sm font-semibold text-gray-600">
                                            {{ $k->nama_walikelas ?? 'Belum ditentukan' }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <span class="px-3 py-1 inline-flex text-[10px] leading-5 font-black rounded-full bg-green-100 text-green-800 uppercase">
                                        Aktif
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic text-sm">
                                    Data kelas belum tersedia di database.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6 flex flex-col md:flex-row justify-between items-center text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em]">
                <p>Total Data: {{ $data_kelas->count() }} Ruangan</p>
                <p>SMKN 1 MAJA • 2026</p>
            </div>

        </div>
    </div>
</x-guest-layout>