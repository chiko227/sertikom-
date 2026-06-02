<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Pengaduan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-800">

    {{-- Background Blur --}}
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute top-0 left-0 h-72 w-72 rounded-full bg-blue-100 blur-3xl opacity-40"></div>
        <div class="absolute bottom-0 right-0 h-72 w-72 rounded-full bg-cyan-100 blur-3xl opacity-40"></div>
    </div>

    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 border-b border-gray-200 bg-white/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 shadow-lg">
                    <img src="{{ asset('images/logo_kota_bogor.png') }}" 
                        alt="Logo Kota Bogor"
                        class="h-7 w-7 object-contain">
                </div>

                <div>
                    <h1 class="text-sm font-bold text-gray-800">
                        Sistem Pengaduan
                    </h1>
                    <p class="text-xs text-gray-400">
                        Pemerintah Kota Bogor
                    </p>
                </div>
            </div>

            {{-- Right --}}
            <div class="flex items-center gap-4">

                {{-- User Dropdown --}}
                <div class="relative">

                    <button onclick="toggleUserMenu()"
                        class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-white px-3 py-2 shadow-sm transition hover:shadow-md">

                        @if(Auth::user()->photo)
                            <img src="{{ Storage::url(Auth::user()->photo) }}"
                                class="h-10 w-10 rounded-full object-cover ring-2 ring-blue-100">
                        @else
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 shadow">
                                <i class="fas fa-user text-sm text-white"></i>
                            </div>
                        @endif

                        <div class="hidden text-left sm:block">
                            <p class="text-sm font-semibold text-gray-800 leading-tight">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-gray-400">
                                Masyarakat
                            </p>
                        </div>

                        <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                    </button>

                    {{-- Dropdown --}}
                    <div id="user-menu"
                        class="absolute right-0 mt-3 hidden w-56 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl">

                        <div class="border-b border-gray-100 px-4 py-4">
                            <p class="font-semibold text-gray-800">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-gray-400">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm text-gray-600 transition hover:bg-gray-50">

                            <i class="fas fa-user-edit text-gray-400"></i>
                            Edit Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="flex w-full items-center gap-3 px-4 py-3 text-sm text-red-500 transition hover:bg-red-50">

                                <i class="fas fa-sign-out-alt"></i>
                                Keluar
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- Main --}}
    <div class="mx-auto max-w-7xl px-6 py-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-800">
                    Dashboard
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Selamat datang kembali, {{ Auth::user()->name }} 👋
                </p>
            </div>

            <a href="{{ route('complaints.create') }}"
                class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-500 px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:scale-[1.02] hover:shadow-xl">

                <i class="fas fa-plus"></i>
                Buat Pengaduan
            </a>
        </div>

        {{-- Statistik --}}
        <div class="mb-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Card --}}
            <div class="rounded-3xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Total Pengaduan
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-gray-800">
                            {{ $data['total'] }}
                        </h2>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100">
                        <i class="fas fa-file-alt text-xl text-blue-600"></i>
                    </div>

                </div>
            </div>

            {{-- Pending --}}
            <div class="rounded-3xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Pending
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-gray-800">
                            {{ $data['pending'] }}
                        </h2>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-100">
                        <i class="fas fa-clock text-xl text-yellow-500"></i>
                    </div>

                </div>
            </div>

            {{-- Selesai --}}
            <div class="rounded-3xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Selesai
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-gray-800">
                            {{ $data['selesai'] }}
                        </h2>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-100">
                        <i class="fas fa-check-circle text-xl text-green-500"></i>
                    </div>

                </div>
            </div>

            {{-- Ditolak --}}
            <div class="rounded-3xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Ditolak
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-gray-800">
                            {{ $data['ditolak'] }}
                        </h2>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-100">
                        <i class="fas fa-times-circle text-xl text-red-500"></i>
                    </div>

                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">

            {{-- Header --}}
            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="text-lg font-bold text-gray-800">
                    Pengaduan Saya
                </h2>

                <p class="mt-1 text-sm text-gray-400">
                    Riwayat pengaduan masyarakat terbaru
                </p>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">No</th>
                            <th class="px-6 py-4 text-left font-semibold">Judul</th>
                            <th class="px-6 py-4 text-left font-semibold">Lokasi</th>
                            <th class="px-6 py-4 text-left font-semibold">Tanggal</th>
                            <th class="px-6 py-4 text-left font-semibold">Status</th>
                            <th class="px-6 py-4 text-left font-semibold">Respon</th>
                            <th class="px-6 py-4 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($data['terbaru'] as $complaint)
                        <tr class="transition hover:bg-gray-50/70">

                            <td class="px-6 py-5 text-gray-400">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-5">
                                <p class="font-semibold text-gray-800">
                                    {{ $complaint->title }}
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    {{ Str::limit($complaint->description, 45) }}
                                </p>
                            </td>

                            <td class="px-6 py-5 text-gray-600">
                                {{ $complaint->location }}
                            </td>

                            <td class="px-6 py-5 text-gray-500">
                                {{ $complaint->created_at->format('d M Y') }}
                            </td>

                            <td class="px-6 py-5">
                                @php
                                    $colors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'diproses' => 'bg-blue-100 text-blue-700',
                                        'selesai' => 'bg-green-100 text-green-700',
                                        'ditolak' => 'bg-red-100 text-red-700'
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $colors[$complaint->status] }}">
                                    {{ ucfirst($complaint->status) }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                @if($complaint->responses->count() > 0)

                                    <p class="max-w-[220px] text-xs text-gray-600">
                                        {{ Str::limit($complaint->responses->last()->response, 50) }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $complaint->responses->last()->created_at->format('d M Y') }}
                                    </p>

                                @else
                                    <span class="text-xs italic text-gray-400">
                                        Belum ada respon
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-5">

                                <div class="flex flex-wrap gap-2">

                                    <a href="{{ route('complaints.show', $complaint) }}"
                                        class="rounded-xl bg-gray-100 px-3 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-200">

                                        <i class="fas fa-eye mr-1"></i>
                                        Detail
                                    </a>

                                    @if($complaint->status === 'pending')

                                    <a href="{{ route('complaints.edit', $complaint) }}"
                                        class="rounded-xl bg-yellow-400 px-3 py-2 text-xs font-medium text-white transition hover:bg-yellow-500">

                                        <i class="fas fa-edit mr-1"></i>
                                        Edit
                                    </a>

                                    @endif

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">

                                <div class="flex flex-col items-center justify-center">

                                    <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-gray-100">
                                        <i class="fas fa-folder-open text-3xl text-gray-300"></i>
                                    </div>

                                    <h3 class="font-semibold text-gray-700">
                                        Belum Ada Pengaduan
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-400">
                                        Silakan buat pengaduan baru terlebih dahulu.
                                    </p>

                                </div>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>

<script>
    function toggleUserMenu() {
        const menu = document.getElementById('user-menu');
        menu.classList.toggle('hidden');
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('button[onclick="toggleUserMenu()"]') && !e.target.closest('#user-menu')) {
            document.getElementById('user-menu').classList.add('hidden');
        }
    });
</script>

</body> 
</html>