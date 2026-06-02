<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col fixed h-full z-20">
        <div class="flex flex-col h-full">

            {{-- Logo -- tinggi sama dengan header h-20 --}}
            <div class="flex items-center gap-3 px-6 h-20 border-b border-gray-200 flex-shrink-0">
                <img src="{{ asset('images/logo_kota_bogor.png') }}" alt="Logo Kota Bogor" class="w-10 h-10 object-contain">
                <div>
                    <p class="font-bold text-gray-800 text-sm leading-tight">Sistem Pengaduan Kota Bogor</p>
                    <p class="text-xs text-gray-400">
                        {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Masyarakat' }}
                    </p>
                </div>
            </div>

            {{-- Nav --}}
            <nav class="px-4 py-4 space-y-1">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-home w-4"></i> Dashboard
                </a>
                <a href="{{ route('complaints.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('complaints.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-file-alt w-4"></i> Semua Pengaduan
                </a>
                <a href="{{ route('responses.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('responses.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-reply w-4"></i> Respon Masuk
                </a>
                <a href="{{ route('laporan.selesai') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('laporan.selesai') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-check-circle w-4"></i> Laporan Selesai
                </a>
            </nav>

            {{-- Dekorasi --}}
            <div class="flex-1 flex items-center justify-center px-4 pb-6">
                <div class="rounded-2xl bg-blue-50 p-4 text-center w-full">
                    <div class="flex justify-center mb-3">
                        <svg width="120" height="100" viewBox="0 0 120 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="20" y="70" width="80" height="6" rx="3" fill="#BFDBFE"/>
                            <rect x="30" y="76" width="8" height="16" rx="2" fill="#93C5FD"/>
                            <rect x="82" y="76" width="8" height="16" rx="2" fill="#93C5FD"/>
                            <rect x="35" y="35" width="50" height="36" rx="4" fill="#3B82F6"/>
                            <rect x="38" y="38" width="44" height="28" rx="2" fill="#EFF6FF"/>
                            <rect x="52" y="71" width="16" height="4" rx="1" fill="#93C5FD"/>
                            <rect x="41" y="41" width="20" height="3" rx="1" fill="#BFDBFE"/>
                            <rect x="41" y="47" width="30" height="2" rx="1" fill="#DBEAFE"/>
                            <rect x="41" y="52" width="25" height="2" rx="1" fill="#DBEAFE"/>
                            <rect x="41" y="57" width="28" height="2" rx="1" fill="#DBEAFE"/>
                            <circle cx="60" cy="18" r="8" fill="#FCD34D"/>
                            <rect x="52" y="26" width="16" height="18" rx="4" fill="#2563EB"/>
                            <rect x="40" y="27" width="12" height="5" rx="2.5" fill="#2563EB"/>
                            <rect x="68" y="27" width="12" height="5" rx="2.5" fill="#2563EB"/>
                            <rect x="8" y="65" width="6" height="12" rx="1" fill="#6B7280"/>
                            <ellipse cx="11" cy="58" rx="8" ry="10" fill="#34D399"/>
                            <ellipse cx="6" cy="62" rx="5" ry="7" fill="#6EE7B7"/>
                            <ellipse cx="16" cy="62" rx="5" ry="7" fill="#6EE7B7"/>
                            <circle cx="100" cy="15" r="2" fill="#FCD34D"/>
                            <circle cx="108" cy="25" r="1.5" fill="#93C5FD"/>
                            <circle cx="95" cy="28" r="1" fill="#FCA5A5"/>
                            <circle cx="15" cy="20" r="1.5" fill="#93C5FD"/>
                            <circle cx="10" cy="30" r="1" fill="#FCD34D"/>
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-blue-700 leading-snug">"Kelola pengaduan hari ini,</p>
                    <p class="text-xs text-blue-500 leading-snug">untuk pelayanan yang lebih baik esok hari."</p>
                </div>
            </div>

        </div>
    </aside>

    {{-- Wrapper kanan: header + content --}}
    <div class="ml-64 flex-1 flex flex-col min-h-screen">

        {{-- Header -- tinggi h-20 sama dengan logo sidebar --}}
        <header class="fixed top-0 left-64 right-0 h-20 bg-white border-b border-gray-200 z-10 flex items-center justify-between px-8">
            <div></div>
            <div class="flex items-center gap-4">

                {{-- Notifikasi --}}
                @php
                    $pengaduanBaru = \App\Models\Complaint::where('status', 'pending')->count();
                    $sessionKey = 'notif_seen_' . Auth::id();
                    $lastSeen = session($sessionKey, 0);
                    $adaNotifBaru = $pengaduanBaru > $lastSeen;
                @endphp

                <div class="relative">
                    <button id="bell-btn" onclick="toggleNotif()" class="relative w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition">
                        <i class="fas fa-bell text-gray-500 text-lg"></i>
                        <span id="notif-dot" class="{{ $adaNotifBaru ? '' : 'hidden' }} absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-lg border border-gray-100">
                        <div class="px-4 py-3 border-b">
                            <p class="text-sm font-semibold text-gray-800">Notifikasi</p>
                            <p class="text-xs text-gray-400">{{ $pengaduanBaru }} pengaduan pending</p>
                        </div>
                        <div class="max-h-60 overflow-y-auto">
                            @php
                                $pengaduanTerbaru = \App\Models\Complaint::with('user')->where('status', 'pending')->latest()->take(5)->get();
                            @endphp
                            @forelse($pengaduanTerbaru as $item)
                            <a href="{{ route('complaints.index') }}" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-50">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fas fa-file-alt text-blue-600 text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-800">{{ $item->title }}</p>
                                    <p class="text-xs text-gray-400">{{ $item->user->name }} • {{ $item->created_at->diffForHumans() }}</p>
                                </div>
                            </a>
                            @empty
                            <div class="px-4 py-6 text-center">
                                <i class="fas fa-check-circle text-green-400 text-2xl mb-2"></i>
                                <p class="text-xs text-gray-400">Tidak ada pengaduan pending</p>
                            </div>
                            @endforelse
                        </div>
                        <div class="px-4 py-2 border-t">
                            <a href="{{ route('complaints.index') }}" class="text-xs text-blue-600 font-medium hover:underline">Lihat semua pengaduan →</a>
                        </div>
                    </div>
                </div>

                {{-- User Dropdown --}}
                <div class="relative">
                    <button onclick="toggleUser()" class="flex items-center gap-3 hover:bg-gray-50 px-3 py-2 rounded-xl transition">
    @if(Auth::user()->photo)
        <img src="{{ Storage::url(Auth::user()->photo) }}" class="w-9 h-9 rounded-full object-cover">
    @else
        <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center">
            <i class="fas fa-user text-white text-sm"></i>
        </div>
    @endif
    <div class="text-left">
        <p class="text-sm font-semibold text-gray-800 leading-tight">{{ Auth::user()->name }}</p>
        <p class="text-xs text-gray-400">{{ Auth::user()->role === 'admin' ? 'Administrator' : 'Masyarakat' }}</p>
    </div>
    <i class="fas fa-chevron-down text-gray-400 text-xs ml-1"></i>
</button>
                    <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="px-4 py-3 border-b">
        {{-- Foto profil di dropdown --}}
        <div class="flex items-center gap-3">
            @if(Auth::user()->photo)
                <img src="{{ Storage::url(Auth::user()->photo) }}" class="w-9 h-9 rounded-full object-cover">
            @else
                <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-white text-sm"></i>
                </div>
            @endif
            <div>
                <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

    {{-- Edit Profil --}}
    <a href="{{ route('profile.edit') }}" class="w-full flex items-center gap-3 px-4 py-3 text-sm text-gray-600 hover:bg-gray-50 transition">
        <i class="fas fa-user-edit text-gray-400"></i> Edit Profil
    </a>

    {{-- Keluar --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-500 hover:bg-red-50 transition border-t border-gray-100">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </button>
    </form>
</div>
                </div>

            </div>
        </header>

        {{-- Main Content --}}
        <main class="pt-28 px-8 pb-8 flex-1">
            @if(session('success'))
                <script>
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 2000, showConfirmButton: false });
                </script>
            @endif
            @if(session('error'))
                <script>
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', timer: 2000, showConfirmButton: false });
                </script>
            @endif
            @yield('content')
        </main>

    </div>
</div>

<script>
    function toggleNotif() {
        const dropdown = document.getElementById('notif-dropdown');
        const dot = document.getElementById('notif-dot');
        const userDropdown = document.getElementById('user-dropdown');
        userDropdown.classList.add('hidden');
        dropdown.classList.toggle('hidden');
        if (!dropdown.classList.contains('hidden')) {
            dot.classList.add('hidden');
            fetch('{{ route("notif.seen") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                body: JSON.stringify({ count: {{ $pengaduanBaru }} })
            });
        }
    }

    function toggleUser() {
        const dropdown = document.getElementById('user-dropdown');
        const notifDropdown = document.getElementById('notif-dropdown');
        notifDropdown.classList.add('hidden');
        dropdown.classList.toggle('hidden');
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('#bell-btn') && !e.target.closest('#notif-dropdown')) {
            document.getElementById('notif-dropdown').classList.add('hidden');
        }
        if (!e.target.closest('button[onclick="toggleUser()"]') && !e.target.closest('#user-dropdown')) {
            document.getElementById('user-dropdown').classList.add('hidden');
        }
    });
</script>

</body>
</html>