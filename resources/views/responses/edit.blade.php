@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
            <i class="fas fa-edit text-blue-600"></i>
        </div>
        <div>
            <h2 class="font-bold text-gray-800">Edit Respon</h2>
            <p class="text-xs text-gray-400">Ubah respon dan status pengaduan.</p>
        </div>
    </div>

    {{-- Info Pengaduan --}}
    <div class="bg-gray-50 rounded-lg p-4 mb-5 space-y-2">
        <div>
            <p class="text-xs text-gray-400 font-medium">Pengaduan</p>
            <p class="text-sm font-semibold text-gray-800">{{ $response->complaint->title }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 font-medium">Pelapor</p>
            <p class="text-sm text-gray-700">{{ $response->complaint->user->name }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 font-medium">Tanggal Pengaduan</p>
            <p class="text-sm text-gray-700">{{ $response->complaint->created_at->format('d M Y H:i') }}</p>
        </div>
    </div>

    <form action="{{ route('responses.update', $response) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status Pengaduan</label>
            <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-400">
                <option value="pending"  {{ $response->complaint->status === 'pending'  ? 'selected' : '' }}>Pending</option>
                <option value="diproses" {{ $response->complaint->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai"  {{ $response->complaint->status === 'selesai'  ? 'selected' : '' }}>Selesai</option>
                <option value="ditolak"  {{ $response->complaint->status === 'ditolak'  ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Respon Admin</label>
            <textarea name="response" rows="5" maxlength="1000"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-400 @error('response') border-red-400 @enderror">{{ old('response', $response->response) }}</textarea>
            @error('response')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            <p class="text-xs text-gray-400 mt-1">Maksimal 1000 karakter</p>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="flex-1 bg-green-600 text-white py-2.5 rounded-lg text-sm font-semibold hover:bg-green-700 transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('complaints.index') }}" class="flex-1 text-center border border-gray-300 text-gray-600 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection