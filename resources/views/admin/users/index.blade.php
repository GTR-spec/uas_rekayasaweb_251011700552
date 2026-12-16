<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - TokoLokal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="max-w-6xl mx-auto py-8 px-4 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-4 rounded shadow">
            <div>
                <h1 class="text-xl font-bold">TokoLokal — Kelola User (Admin)</h1>
                <p class="text-sm text-gray-600">Login sebagai: {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.pesanan.index') }}"
                   style="background-color: #4f46e5; color: #ffffff; padding: 8px 12px; border-radius: 6px; font-size: 14px; font-weight: 600; display: inline-block; text-decoration: none;">
                    Kelola Pesanan
                </a>
                <a href="{{ route('produk.index') }}" class="px-3 py-2 bg-gray-200 rounded text-sm hover:bg-gray-300">
                    Kelola Produk
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded text-sm hover:bg-red-700">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="p-4 bg-green-100 border border-green-400 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 bg-red-100 border border-red-400 text-red-800 rounded">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-red-100 border border-red-400 text-red-800 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-semibold mb-4">Tambah User Baru</h2>
            <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium mb-1">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1">Password</label>
                    <input id="password" type="password" name="password" required class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium mb-1">Role</label>
                    <select id="role" name="role" required class="w-full border rounded px-3 py-2">
                        <option value="pelanggan" @selected(old('role') === 'pelanggan')>Pelanggan</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                </div>

                <div>
                    <label for="no_telepon" class="block text-sm font-medium mb-1">No. Telepon (Pelanggan)</label>
                    <input id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon') }}" class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium mb-1">Alamat (Pelanggan)</label>
                    <input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" class="w-full border rounded px-3 py-2">
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Simpan User
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white p-6 rounded shadow overflow-x-auto">
            <h2 class="text-lg font-semibold mb-4">Daftar User</h2>
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b text-left">
                        <th class="p-3">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Role</th>
                        <th class="p-3">Profil Pelanggan</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr class="border-b">
                            <td class="p-3 font-medium">{{ $u->name }}</td>
                            <td class="p-3">{{ $u->email }}</td>
                            <td class="p-3 uppercase">{{ $u->role }}</td>
                            <td class="p-3">
                                @if ($u->pelanggan)
                                    {{ $u->pelanggan->no_telepon }} — {{ $u->pelanggan->alamat }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.pesanan.index', ['user_id' => $u->id]) }}"
                                       style="background-color: #4f46e5; color: #ffffff; padding: 4px 12px; border-radius: 6px; font-weight: 500; display: inline-block; text-decoration: none;">
                                        Riwayat Pesanan
                                    </a>

                                    @if (auth()->id() !== $u->id)
                                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs">Akun aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">Belum ada user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</body>
</html>