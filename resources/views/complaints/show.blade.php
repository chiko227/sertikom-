<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan - Sistem Pengaduan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white shadow-sm px-8 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo_kota_bogor.png') }}" alt="Logo Kota Bogor" class="w-10 h-10 object-contain">
            <p class="font-bold text-gray-800">Sistem Pengaduan</p>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-500 hover:text-red-600 font-medium">
                    <i class="fas fa-sign-out-alt mr-1"></i>Keluar
                </button>
            </form>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-6 py-8 space-y-4">

        {{-- Detail Pengaduan --}}
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-file-alt text-blue-600"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-800">Detail Pengaduan</h2>
                    <p class="text-xs text-gray-400">Informasi lengkap pengaduan.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Judul</p>
                        <p class="text-sm font-semibold text-gray-800 mt-1">{{ $complaint->title }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Status</p>
                        @php
                            $colors = [
                                'pending'  => 'bg-yellow-100 text-yellow-700',
                                'diproses' => 'bg-blue-100 text-blue-700',
                                'selesai'  => 'bg-green-100 text-green-700',
                                'ditolak'  => 'bg-red-100 text-red-700',
                            ];
                        @endphp
                        <span class="inline-block mt-1 px-2.5 py-1 rounded-full text-xs font-medium {{ $colors[$complaint->status] }}">
                            {{ ucfirst($complaint->status) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Pelapor</p>
                        <p class="text-sm text-gray-700 mt-1">{{ $complaint->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $complaint->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Tanggal</p>
                        <p class="text-sm text-gray-700 mt-1">{{ $complaint->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Lokasi</p>
                    <p class="text-sm text-gray-700 mt-1">{{ $complaint->location }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Deskripsi</p>
                    <p class="text-sm text-gray-700 mt-1 leading-relaxed">{{ $complaint->description }}</p>
                </div>

                @if($complaint->photo)
                <div>
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wide mb-2">Foto Bukti</p>
                    <img src="{{ Storage::url($complaint->photo) }}" class="w-full max-w-sm rounded-xl object-cover border border-gray-200">
                </div>
                @endif
            </div>

            <div class="mt-6 pt-4 border-t">
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-2 border border-gray-300 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        {{-- Respon Admin --}}
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4">Respon Admin</h3>
            @if($complaint->responses->count() > 0)
                <div class="space-y-3">
                    @foreach($complaint->responses as $response)
                    <div class="border border-gray-100 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-shield text-blue-600 text-xs"></i>
                                </div>
                                <p class="text-sm font-semibold text-gray-700">{{ $response->admin->name }}</p>
                            </div>
                            <p class="text-xs text-gray-400">{{ $response->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $response->response }}</p>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-6">
                    <i class="fas fa-comment-slash text-gray-300 text-3xl mb-2"></i>
                    <p class="text-sm text-gray-400">Belum ada respon dari admin.</p>
                </div>
            @endif
        </div>

    </div>
</body>
</html>