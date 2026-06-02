@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-check-circle text-green-600"></i>
        </div>
        <div>
            <h2 class="font-bold text-gray-800">Laporan Selesai</h2>
            <p class="text-xs text-gray-400">Daftar pengaduan yang telah selesai ditangani.</p>
        </div>
    </div>

    <table class="w-full text-sm">
        <thead>
            <tr class="border-b">
                <th class="py-3 text-left font-medium text-gray-500">No</th>
                <th class="py-3 text-left font-medium text-gray-500">Judul Pengaduan</th>
                <th class="py-3 text-left font-medium text-gray-500">Pelapor</th>
                <th class="py-3 text-left font-medium text-gray-500">Lokasi</th>
                <th class="py-3 text-left font-medium text-gray-500">Tanggal</th>
                <th class="py-3 text-left font-medium text-gray-500">Status</th>
                <th class="py-3 text-left font-medium text-gray-500">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($complaints as $complaint)
            <tr>
                <td class="py-4 text-gray-500">{{ $loop->iteration }}</td>
                <td class="py-4">
                    <p class="font-semibold text-gray-800">{{ $complaint->title }}</p>
                    <p class="text-xs text-gray-400">{{ Str::limit($complaint->description, 60) }}</p>
                </td>
                <td class="py-4">
                    <p class="font-medium text-gray-700">{{ $complaint->user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $complaint->user->email }}</p>
                </td>
                <td class="py-4 text-gray-600">{{ $complaint->location }}</td>
                <td class="py-4 text-gray-600">{{ $complaint->created_at->format('d M Y') }}</td>
                <td class="py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                        Selesai
                    </span>
                </td>
                <td class="py-4">
                    <a href="{{ route('complaints.show', $complaint) }}"
                        class="bg-gray-100 text-gray-600 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-gray-200">
                        <i class="fas fa-eye mr-1"></i>Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="py-8 text-center text-gray-400">Belum ada laporan selesai.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
        <p>Menampilkan {{ $complaints->firstItem() ?? 0 }} - {{ $complaints->lastItem() ?? 0 }} dari {{ $complaints->total() }} data</p>
        {{ $complaints->links() }}
    </div>
</div>
@endsection