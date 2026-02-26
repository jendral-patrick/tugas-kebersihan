<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow rounded">
            <h2 class="text-xl font-bold mb-4">Edit Data Kelas</h2>
            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label>Nama Kelas</label>
                    <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}" class="w-full border p-2 rounded">
                </div>
                <div class="mb-4">
                    <label>Nama Wali Kelas</label>
                    <input type="text" name="nama_walikelas" value="{{ $kelas->nama_walikelas }}" class="w-full border p-2 rounded">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Perbarui</button>
            </form>
        </div>
    </div>
</x-app-layout>