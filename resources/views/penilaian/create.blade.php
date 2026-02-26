<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded-lg shadow">
            <h2 class="text-2xl font-bold mb-6">Form Penilaian Kebersihan</h2>
            <form action="{{ route('penilaian.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label>Pilih Kelas</label>
                    <select name="kelas_id" class="w-full border rounded p-2" required>
                        @foreach($list_kelas as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div>
                        <label>Lantai (0-100)</label>
                        <input type="number" name="skor_lantai" class="w-full border rounded p-2" required>
                    </div>
                    <div>
                        <label>Jendela (0-100)</label>
                        <input type="number" name="skor_jendela" class="w-full border rounded p-2" required>
                    </div>
                    <div>
                        <label>Meja (0-100)</label>
                        <input type="number" name="skor_meja" class="w-full border rounded p-2" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label>Catatan (Opsional)</label>
                    <textarea name="catatan" class="w-full border rounded p-2"></textarea>
                </div>
                <div class="mb-6">
                    <label>Unggah Foto Bukti (Opsional)</label>
                    <input type="file" name="foto_bukti" class="w-full border p-1">
                </div>
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded font-bold">Simpan Nilai</button>
            </form>
        </div>
    </div>
</x-app-layout>