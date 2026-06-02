@extends('layouts.app')

@section('content')

<div class="space-y-8">

    {{-- HEADER --}}
    <div class="relative z-0 overflow-hidden rounded-[32px] bg-gradient-to-r from-slate-800 via-slate-700 to-slate-800 p-8 shadow-xl">

        <div class="absolute right-0 top-0 h-52 w-52 translate-x-16 -translate-y-16 rounded-full bg-blue-500/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 h-40 w-40 -translate-x-10 translate-y-10 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">

            <div class="max-w-xl">

                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-4 py-1.5 text-xs font-medium text-gray-200 backdrop-blur">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Sistem Pengaduan Aktif
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-white md:text-4xl">
                    Dashboard Admin
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-gray-300">
                    Pantau statistik pengaduan masyarakat, respons admin,
                    dan progres penyelesaian laporan secara realtime.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-4">

                <div class="rounded-2xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                    <p class="text-xs text-gray-300">
                        Total Pengaduan
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-white">
                        {{ $data['total'] }}
                    </h2>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/10 p-5 backdrop-blur">

                    <p class="text-xs text-gray-300">
                        Tingkat Selesai
                    </p>

                    @php
                        $persen = $data['total'] > 0
                            ? round(($data['selesai'] / $data['total']) * 100)
                            : 0;
                    @endphp

                    <h2 class="mt-2 text-3xl font-bold text-emerald-300">
                        {{ $persen }}%
                    </h2>

                </div>

            </div>

        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        {{-- TOTAL --}}
        <div class="group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Pengaduan
                    </p>

                    <h2 class="mt-4 text-4xl font-bold text-slate-800">
                        {{ $data['total'] }}
                    </h2>

                    <p class="mt-2 text-xs text-slate-400">
                        Semua laporan masyarakat
                    </p>
                </div>

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 transition group-hover:scale-110">
                    <i class="fas fa-folder-open text-2xl text-blue-600"></i>
                </div>

            </div>
        </div>

        {{-- PENDING --}}
        <div class="group rounded-3xl border border-yellow-100 bg-gradient-to-br from-yellow-50 to-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-yellow-700">
                        Pending
                    </p>

                    <h2 class="mt-4 text-4xl font-bold text-slate-800">
                        {{ $data['pending'] }}
                    </h2>

                    <p class="mt-2 text-xs text-slate-500">
                        Menunggu tindak lanjut
                    </p>
                </div>

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-yellow-100 transition group-hover:scale-110">
                    <i class="fas fa-clock text-2xl text-yellow-500"></i>
                </div>

            </div>
        </div>

        {{-- DIPROSES --}}
        <div class="group rounded-3xl border border-blue-100 bg-gradient-to-br from-blue-50 to-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-blue-700">
                        Diproses
                    </p>

                    <h2 class="mt-4 text-4xl font-bold text-slate-800">
                        {{ $data['diproses'] }}
                    </h2>

                    <p class="mt-2 text-xs text-slate-500">
                        Sedang ditangani admin
                    </p>
                </div>

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 transition group-hover:scale-110">
                    <i class="fas fa-spinner text-2xl text-blue-500"></i>
                </div>

            </div>
        </div>

        {{-- SELESAI --}}
        <div class="group rounded-3xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-emerald-700">
                        Selesai
                    </p>

                    <h2 class="mt-4 text-4xl font-bold text-slate-800">
                        {{ $data['selesai'] }}
                    </h2>

                    <p class="mt-2 text-xs text-slate-500">
                        Pengaduan terselesaikan
                    </p>
                </div>

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-100 transition group-hover:scale-110">
                    <i class="fas fa-check-circle text-2xl text-emerald-500"></i>
                </div>

            </div>
        </div>

    </div>

    {{-- MAIN CONTENT --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- LEFT --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- CHART --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">

                <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-xl font-bold text-slate-800">
                            Statistik Pengaduan
                        </h3>

                        <p class="mt-1 text-sm text-slate-400">
                            Distribusi status laporan masyarakat
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-600">
                        {{ now()->translatedFormat('F Y') }}
                    </div>

                </div>

                <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">

                    {{-- DONUT --}}
                    <div class="flex items-center justify-center">
                        <div class="relative w-[260px]">
                            <canvas id="donutChart"></canvas>
                        </div>
                    </div>

                    {{-- LEGEND --}}
                    <div class="flex flex-col justify-center gap-4">

                        <div class="flex items-center justify-between rounded-2xl border border-yellow-100 bg-yellow-50 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full bg-yellow-400"></span>

                                <div>
                                    <p class="text-sm font-semibold text-slate-700">
                                        Pending
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        Menunggu proses
                                    </p>
                                </div>
                            </div>

                            <h4 class="text-xl font-bold text-yellow-600">
                                {{ $data['pending'] }}
                            </h4>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl border border-blue-100 bg-blue-50 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full bg-blue-500"></span>

                                <div>
                                    <p class="text-sm font-semibold text-slate-700">
                                        Diproses
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        Sedang dikerjakan
                                    </p>
                                </div>
                            </div>

                            <h4 class="text-xl font-bold text-blue-600">
                                {{ $data['diproses'] }}
                            </h4>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full bg-emerald-500"></span>

                                <div>
                                    <p class="text-sm font-semibold text-slate-700">
                                        Selesai
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        Sudah diselesaikan
                                    </p>
                                </div>
                            </div>

                            <h4 class="text-xl font-bold text-emerald-600">
                                {{ $data['selesai'] }}
                            </h4>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl border border-red-100 bg-red-50 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full bg-red-500"></span>

                                <div>
                                    <p class="text-sm font-semibold text-slate-700">
                                        Ditolak
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        Tidak valid
                                    </p>
                                </div>
                            </div>

                            <h4 class="text-xl font-bold text-red-600">
                                {{ $data['ditolak'] }}
                            </h4>
                        </div>

                    </div>

                </div>

            </div>

            {{-- AKTIVITAS TERBARU --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">

                <div class="mb-6 flex items-center justify-between">

                    <div>
                        <h3 class="text-xl font-bold text-slate-800">
                            Aktivitas Terbaru
                        </h3>

                        <p class="mt-1 text-sm text-slate-400">
                            Pengaduan terbaru dari masyarakat
                        </p>
                    </div>

                    <a href="{{ route('complaints.index') }}"
                        class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                        Lihat Semua
                    </a>

                </div>

                <div class="space-y-4">

                    @foreach($data['terbaru']->take(5) as $complaint)

                    @php
                        $colors = [
                            'pending'=>'bg-yellow-100 text-yellow-700',
                            'diproses'=>'bg-blue-100 text-blue-700',
                            'selesai'=>'bg-green-100 text-green-700',
                            'ditolak'=>'bg-red-100 text-red-700'
                        ];
                    @endphp

                    <div class="flex flex-col gap-4 rounded-3xl border border-slate-100 p-5 transition hover:border-blue-100 hover:bg-slate-50 sm:flex-row sm:items-center">

                        <div class="flex flex-1 items-center gap-4 min-w-0">

                            @if($complaint->photo)
                                <img src="{{ asset('storage/' . $complaint->photo) }}"
                                class="h-16 w-16 rounded-2xl object-cover shadow-sm"
                                onerror="this.src='https://placehold.co/80x80/png'">
                            @else
                                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100">
                                  <i class="fas fa-file-alt text-blue-500"></i>
                                </div>
                            @endif

                            <div class="min-w-0">

                                <h4 class="truncate text-sm font-bold text-slate-800">
                                    {{ $complaint->title }}
                                </h4>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $complaint->user->name }}
                                    •
                                    {{ $complaint->created_at->diffForHumans() }}
                                </p>

                            </div>

                        </div>

                        <div class="flex items-center gap-3">

                            <span class="rounded-full px-4 py-1.5 text-xs font-bold {{ $colors[$complaint->status] }}">
                                {{ ucfirst($complaint->status) }}
                            </span>

                            <a href="{{ route('responses.create', $complaint) }}"
                                class="rounded-2xl bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-700">
                                Respon
                            </a>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

        {{-- RIGHT --}}
        <div class="space-y-6">

            {{-- PROGRESS --}}
            <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-500 to-emerald-600 p-7 text-white shadow-lg">

                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-sm text-emerald-100">
                            Tingkat Penyelesaian
                        </p>

                        <h2 class="mt-3 text-5xl font-bold">
                            {{ $persen }}%
                        </h2>
                    </div>

                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>

                </div>

                <div class="mt-6 h-3 overflow-hidden rounded-full bg-white/20">
                    <div class="h-full rounded-full bg-white"
                        style="width: {{ $persen }}%">
                    </div>
                </div>

                <p class="mt-3 text-sm text-emerald-100">
                    Pengaduan berhasil diselesaikan admin
                </p>

            </div>

        </div>

    </div>

</div>

{{-- CHART --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('donutChart').getContext('2d');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Diproses', 'Selesai', 'Ditolak'],
            datasets: [{
                data: [
                    {{ $data['pending'] }},
                    {{ $data['diproses'] }},
                    {{ $data['selesai'] }},
                    {{ $data['ditolak'] }}
                ],
                backgroundColor: [
                    '#FBBF24',
                    '#3B82F6',
                    '#10B981',
                    '#EF4444'
                ],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            cutout: '74%',
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>

@endsection