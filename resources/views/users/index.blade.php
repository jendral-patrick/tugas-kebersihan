<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Kelola User</h2></x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="font-bold mb-4">Tambah Petugas Baru</h3>
                <form action="{{ route('users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Lengkap" class="border-gray-300 rounded-md" required>
                    <input type="email" name="email" placeholder="Email" class="border-gray-300 rounded-md" required>
                    <input type="password" name="password" placeholder="Password" class="border-gray-300 rounded-md" required>
                    <select name="role" class="border-gray-300 rounded-md">
                        <option value="petugas">Petugas</option>
                        <option value="admin">Admin</option>
                    </select>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                </form>
            </div>

            <div class="p-6 bg-white shadow sm:rounded-lg">
                <table class="w-full border">
                    <thead><tr class="bg-gray-100">
                        <th class="p-2 border">Nama</th><th class="p-2 border">Email</th><th class="p-2 border">Role</th><th class="p-2 border">Aksi</th>
                    </tr></thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td class="p-2 border">{{ $u->name }}</td>
                            <td class="p-2 border">{{ $u->email }}</td>
                            <td class="p-2 border text-center">
                                <span class="px-2 py-1 rounded text-xs {{ $u->role == 'admin' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                    {{ strtoupper($u->role) }}
                                </span>
                            </td>
                            <td class="p-2 border text-center">

                            @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                                <form action="{{ route('users.destroy', $u->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600" onclick="return confirm('Hapus user ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout> 