<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengaduan - Sistem Pengaduan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-100 via-gray-50 to-blue-50 font-sans">

    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 border-b border-white/30 bg-white/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 shadow-lg shadow-blue-200">
                    <img src="{{ asset('images/logo_kota_bogor.png') }}"
                        alt="Logo Kota Bogor"
                        class="h-8 w-8 object-contain">
                </div>

                <div>
                    <h1 class="text-sm font-bold tracking-wide text-gray-800">
                        Sistem Pengaduan
                    </h1>

                    <p class="text-xs text-gray-400">
                        Kota Bogor
                    </p>
                </div>
            </div>

            {{-- User --}}
            <div class="flex items-center gap-4">

                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-gray-800">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs text-gray-400">
                        Masyarakat
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-100">
                    <i class="fas fa-user text-sm text-blue-600"></i>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="flex items-center gap-2 rounded-2xl border border-red-100 bg-red-50 px-4 py-2 text-sm font-semibold text-red-500 transition hover:bg-red-100">
                        <i class="fas fa-sign-out-alt"></i>
                        Keluar
                    </button>
                </form>

            </div>
        </div>
    </nav>

    {{-- Main --}}
    <div class="mx-auto max-w-4xl px-4 py-6">

        {{-- Header --}}
        <div class="mb-8">

            <div class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-4 py-1 text-xs font-semibold text-blue-700">
                <i class="fas fa-file-alt"></i>
                Form Pengaduan
            </div>

            <h2 class="mt-4 text-3xl font-bold tracking-tight text-gray-800">
                Tambah Pengaduan Baru
            </h2>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-gray-500">
                Sampaikan laporan atau keluhan Anda secara jelas agar dapat segera diproses oleh admin terkait.
            </p>
        </div>

        {{-- Card --}}
        <div class="overflow-hidden rounded-[32px] border border-white/40 bg-white/80 shadow-xl shadow-gray-200/50 backdrop-blur-sm">

            {{-- Top Banner --}}
            <div class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-cyan-500 to-sky-500 px-6 py-6">

                <div class="absolute right-0 top-0 h-40 w-40 translate-x-10 -translate-y-10 rounded-full bg-white/10"></div>

                <div class="absolute bottom-0 left-0 h-32 w-32 -translate-x-10 translate-y-10 rounded-full bg-white/10"></div>

                <div class="relative z-10 flex items-center gap-5">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-md">
                        <i class="fas fa-pen-to-square text-2xl text-white"></i>
                    </div>

                    <div>
                        <h3 class="text-2xl font-bold text-white">
                            Form Pengaduan
                        </h3>

                        <p class="mt-1 text-sm text-blue-100">
                            Isi data dengan lengkap dan benar.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Form --}}
            <div class="p-6 lg:p-7">

                {{-- Error --}}
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                        <div class="mb-2 flex items-center gap-2">
                            <i class="fas fa-circle-exclamation text-red-500"></i>

                            <p class="text-sm font-bold text-red-600">
                                Terdapat kesalahan input
                            </p>
                        </div>

                        <ul class="space-y-1 text-sm text-red-500">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('complaints.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-8">

                    @csrf

                    {{-- Grid --}}
                    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">

                        {{-- Judul --}}
                        <div class="lg:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Judul Pengaduan
                            </label>

                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <i class="fas fa-heading"></i>
                                </span>

                                <input type="text"
                                    name="title"
                                    value="{{ old('title') }}"
                                    placeholder="Contoh: Jalan Rusak di Kecamatan Bogor Utara"
                                    class="w-full rounded-2xl border border-gray-200 bg-gray-50 py-3 pl-12 pr-4 text-sm text-gray-700 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('title') border-red-400 @enderror">
                            </div>

                            @error('title')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Lokasi --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Lokasi Kejadian
                            </label>

                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <i class="fas fa-location-dot"></i>
                                </span>

                                <input type="text"
                                    name="location"
                                    value="{{ old('location') }}"
                                    placeholder="Masukkan lokasi kejadian"
                                    class="w-full rounded-2xl border border-gray-200 bg-gray-50 py-3 pl-12 pr-4 text-sm text-gray-700 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('location') border-red-400 @enderror">
                            </div>

                            @error('location')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Status
                            </label>

                            <div class="flex items-center gap-3 rounded-2xl border border-yellow-100 bg-yellow-50 px-5 py-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-yellow-100">
                                    <i class="fas fa-clock text-yellow-500"></i>
                                </div>

                                <div>
                                    <p class="text-sm font-bold text-yellow-700">
                                        Pending
                                    </p>

                                    <p class="text-xs text-yellow-600">
                                        Menunggu verifikasi admin
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="lg:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Deskripsi Pengaduan
                            </label>

                            <textarea name="description"
                                rows="5"
                                placeholder="Tuliskan deskripsi pengaduan secara detail..."
                                class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-3 text-sm text-gray-700 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>

                            @error('description')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Upload --}}
                        <div class="lg:col-span-2">

                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Upload Foto Bukti
                            </label>

                            <label for="photo" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-blue-200 bg-blue-50/50 px-5 py-7 transition hover:border-blue-400 hover:bg-blue-50">

                                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-blue-100">
                                    <i class="fas fa-cloud-upload-alt text-2xl text-blue-600"></i>
                                </div>

                                <p class="text-sm font-semibold text-gray-700">
                                    Klik untuk upload foto
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    PNG, JPG, JPEG • Maksimal 2MB
                                </p>

                                <input type="file"
                                    id="photo"
                                    name="photo"
                                    accept="image/*"
                                    class="hidden">
                            </label>

                            @error('photo')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Buttons --}}
                    <div class="flex flex-col-reverse gap-4 border-t border-gray-100 pt-8 sm:flex-row sm:justify-end">

                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-2xl border border-gray-200 px-6 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-green-600 to-emerald-500 px-7 py-3 text-sm font-semibold text-white shadow-lg shadow-green-100 transition hover:-translate-y-0.5 hover:from-green-700 hover:to-emerald-600">
                            <i class="fas fa-paper-plane"></i>
                            Kirim Pengaduan
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

</body>
</html>