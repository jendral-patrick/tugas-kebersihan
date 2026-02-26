<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Kelas SMKN 1 MAJA
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-4">
                    <a href="{{ route('kelas.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        + Tambah Kelas
                    </a>
                </div>

                <table class="w-full mt-4 border-collapse border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">No</th>
                            <th class="border p-2">Nama Kelas</th>
                            <th class="border p-2">Wali Kelas</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Di sini variabelnya harus $all_kelas sesuai isi Controller --}}
                        @foreach($all_kelas as $k)
                        <tr class="text-center">
                            <td class="border p-2">{{ $loop->iteration }}</td>
                            <td class="border p-2">{{ $k->nama_kelas }}</td>
                            <td class="border p-2">{{ $k->nama_walikelas }}</td>
                            <td class="border p-2">
                                <a href="{{ route('kelas.edit', $k->id) }}" class="text-yellow-600 font-bold">Edit</a> 
                                | 
                                <form action="{{ route('kelas.destroy', $k->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-bold" onclick="return confirm('Yakin ingin menghapus kelas ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($all_kelas->isEmpty())
                    <p class="text-center text-gray-500 mt-4">Belum ada data kelas.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>