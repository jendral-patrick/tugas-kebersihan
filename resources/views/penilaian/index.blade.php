<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rekap Penilaian Kebersihan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('penilaian.index') }}" method="GET" class="mb-6 flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow transition">
                            Filter
                        </button>
                        <button type="submit" name="action" value="cetak" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md shadow transition">
                            Cetak PDF
                        </button>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100 text-sm text-gray-700 uppercase">
                                <th class="border p-3 text-left">Tanggal</th>
                                <th class="border p-3 text-left">Kelas</th>
                                <th class="border p-3 text-center">Lantai</th>
                                <th class="border p-3 text-center">Jendela</th>
                                <th class="border p-3 text-center">Meja</th>
                                <th class="border p-3 text-center">Rata-rata</th>
                                <th class="border p-3 text-center">Foto</th>
                                <th class="border p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600">
                            @forelse($rekap as $r)
                            <tr class="hover:bg-gray-50 border-b transition">
                                <td class="p-3 border">{{ \Carbon\Carbon::parse($r->tanggal_input)->format('d/m/Y') }}</td>
                                <td class="p-3 border font-bold text-blue-600">{{ $r->kelas->nama_kelas ?? 'Kelas Dihapus' }}</td>
                                <td class="p-3 border text-center">{{ $r->skor_lantai }}</td>
                                <td class="p-3 border text-center">{{ $r->skor_jendela }}</td>
                                <td class="p-3 border text-center">{{ $r->skor_meja }}</td>
                                <td class="p-3 border text-center font-bold bg-yellow-50 text-yellow-700">
                                    {{ number_format(($r->skor_lantai + $r->skor_jendela + $r->skor_meja) / 3, 1) }}
                                </td>
                                <td class="p-3 border text-center">
                                    @if($r->foto_bukti)
                                        <a href="{{ asset('uploads/'.$r->foto_bukti) }}" target="_blank" class="inline-block">
                                            <img src="{{ asset('uploads/'.$r->foto_bukti) }}" width="45" class="rounded shadow-sm hover:scale-110 transition transform">
                                        </a>
                                    @else
                                        <span class="text-gray-400 italic text-xs">No Photo</span>
                                    @endif
                                </td>
                                <td class="p-3 border text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('penilaian.edit', $r->id) }}" class="p-2 bg-blue-100 text-blue-600 rounded hover:bg-blue-600 hover:text-white transition shadow-sm" title="Edit Data">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('penilaian.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus data penilaian ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-red-100 text-red-600 rounded hover:bg-red-600 hover:text-white transition shadow-sm" title="Hapus Data">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-gray-500 italic">
                                    Belum ada data penilaian untuk periode ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>