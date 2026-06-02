@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-file-alt text-blue-600"></i>
            </div>
            <div>
                <h2 class="font-bold text-gray-800">Tabel Pengaduan</h2>
                <p class="text-xs text-gray-400">Daftar semua pengaduan masyarakat.</p>
            </div>
        </div>
        @if(!Auth::user()->isAdmin())
        <a href="{{ route('complaints.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah Pengaduan
        </a>
        @endif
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
                    @php $colors = ['pending'=>'bg-yellow-100 text-yellow-700','diproses'=>'bg-blue-100 text-blue-700','selesai'=>'bg-green-100 text-green-700','ditolak'=>'bg-red-100 text-red-700']; @endphp
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $colors[$complaint->status] }}">
                        {{ ucfirst($complaint->status) }}
                    </span>
                </td>
                <td class="py-4">
                    <div class="flex gap-2">
                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('responses.create', $complaint) }}" class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-blue-700">
                            <i class="fas fa-reply mr-1"></i>Respon
                        </a>
                        @else
                        @if($complaint->status === 'pending')
                        <a href="{{ route('complaints.edit', $complaint) }}" class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-blue-700">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        @endif
                        @endif
                        <form id="del-{{ $complaint->id }}" action="{{ route('complaints.destroy', $complaint) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="button"
                                onclick="Swal.fire({title:'Hapus Pengaduan?',text:'Data tidak bisa dikembalikan!',icon:'warning',showCancelButton:true,confirmButtonColor:'#EF4444',cancelButtonColor:'#6B7280',confirmButtonText:'Ya, Hapus!',cancelButtonText:'Batal'}).then((r)=>{if(r.isConfirmed)document.getElementById('del-{{ $complaint->id }}').submit()})"
                                class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-red-600">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="py-8 text-center text-gray-400">Belum ada data pengaduan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
        <p>Menampilkan {{ $complaints->firstItem() }} - {{ $complaints->lastItem() }} dari {{ $complaints->total() }} data</p>
        {{ $complaints->links() }}
    </div>
</div>
@endsection