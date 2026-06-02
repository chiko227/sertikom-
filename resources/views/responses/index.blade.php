@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-reply text-blue-600"></i>
        </div>
        <div>
            <h2 class="font-bold text-gray-800">Respon Masuk</h2>
            <p class="text-xs text-gray-400">Daftar pengaduan yang sudah direspon.</p>
        </div>
    </div>

    <table class="w-full text-sm">
        <thead>
            <tr class="border-b">
                <th class="py-3 text-left font-medium text-gray-500">No</th>
                <th class="py-3 text-left font-medium text-gray-500">Judul Pengaduan</th>
                <th class="py-3 text-left font-medium text-gray-500">Pelapor</th>
                <th class="py-3 text-left font-medium text-gray-500">Respon Terakhir</th>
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
                    <p class="text-xs text-gray-400">{{ Str::limit($complaint->description, 50) }}</p>
                </td>
                <td class="py-4">
                    <p class="font-medium text-gray-700">{{ $complaint->user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $complaint->user->email }}</p>
                </td>
                <td class="py-4">
                    <p class="text-sm text-gray-600">{{ Str::limit($complaint->responses->last()->response, 60) }}</p>
                    <p class="text-xs text-gray-400">{{ $complaint->responses->last()->created_at->format('d M Y H:i') }}</p>
                </td>
                <td class="py-4">
                    @php $colors = ['pending'=>'bg-yellow-100 text-yellow-700','diproses'=>'bg-blue-100 text-blue-700','selesai'=>'bg-green-100 text-green-700','ditolak'=>'bg-red-100 text-red-700']; @endphp
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $colors[$complaint->status] }}">
                        {{ ucfirst($complaint->status) }}
                    </span>
                </td>
                <td class="py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('responses.edit', $complaint->responses->last()) }}"
                            class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-blue-700">
                            <i class="fas fa-edit mr-1"></i>Edit Respon
                        </a>
                        <a href="{{ route('complaints.show', $complaint) }}"
                            class="bg-gray-100 text-gray-600 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-gray-200">
                            <i class="fas fa-eye mr-1"></i>Detail
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="py-8 text-center text-gray-400">Belum ada respon masuk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
        <p>Menampilkan {{ $complaints->firstItem() }} - {{ $complaints->lastItem() }} dari {{ $complaints->total() }} data</p>
        {{ $complaints->links() }}
    </div>

</div>
@endsection