<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Penilaian</h2></x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form action="{{ route('penilaian.update', $penilaian->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block">Pilih Kelas</label>
                        <select name="kelas_id" class="w-full border-gray-300 rounded-md" required>
                            @foreach($list_kelas as $kelas)
                                <option value="{{ $kelas->id }}" {{ $penilaian->kelas_id == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label>Skor Lantai</label>
                            <input type="number" name="skor_lantai" value="{{ $penilaian->skor_lantai }}" class="w-full border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label>Skor Jendela</label>
                            <input type="number" name="skor_jendela" value="{{ $penilaian->skor_jendela }}" class="w-full border-gray-300 rounded-md" required>
                        </div>
                        <div>
                            <label>Skor Meja</label>
                            <input type="number" name="skor_meja" value="{{ $penilaian->skor_meja }}" class="w-full border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label>Foto Bukti (Kosongkan jika tidak diganti)</label>
                        <input type="file" name="foto_bukti" class="w-full">
                        <p class="text-xs text-gray-500 mt-1">Foto saat ini: {{ $penilaian->foto_bukti ?? 'Tidak ada foto' }}</p>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
                    <a href="{{ route('penilaian.index') }}" class="ml-2 text-gray-600">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>