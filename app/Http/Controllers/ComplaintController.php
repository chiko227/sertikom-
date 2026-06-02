<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            $complaints = Complaint::with('user')->latest()->paginate(5);
        } else {
            $complaints = Complaint::where('user_id', $user->id)->latest()->paginate(5);
        }
        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        return view('complaints.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'location'    => 'required|string|max:255',
        'photo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $photoPath = null;
    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('complaints', 'public');
    }

    Complaint::create([
        'user_id'     => Auth::id(),
        'title'       => $request->title,
        'description' => $request->description,
        'location'    => $request->location,
        'photo'       => $photoPath,
        'status'      => $request->status ?? 'pending',
    ]);

    // Redirect sesuai role
    if (Auth::user()->role === 'admin') {
        return redirect()->route('complaints.index')->with('success', 'Pengaduan berhasil ditambahkan!');
    } else {
        return redirect()->route('dashboard')->with('success', 'Pengaduan berhasil dikirim!');
    }
}

    public function edit(Complaint $complaint)
    {
        if (Auth::id() !== $complaint->user_id || $complaint->status !== 'pending') {
            abort(403);
        }
        return view('complaints.edit', compact('complaint'));
    }

    public function update(Request $request, Complaint $complaint)
{
    if (Auth::id() !== $complaint->user_id && Auth::user()->role !== 'admin') {
        abort(403);
    }

    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'location'    => 'required|string|max:255',
        'photo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $photoPath = $complaint->photo;
    if ($request->hasFile('photo')) {
        if ($photoPath) Storage::disk('public')->delete($photoPath);
        $photoPath = $request->file('photo')->store('complaints', 'public');
    }

    $complaint->update([
        'title'       => $request->title,
        'description' => $request->description,
        'location'    => $request->location,
        'photo'       => $photoPath,
        'status'      => $request->status ?? $complaint->status,
    ]);

    // Redirect sesuai role
    if (Auth::user()->role === 'admin') {
        return redirect()->route('complaints.index')->with('success', 'Pengaduan berhasil diupdate!');
    } else {
        return redirect()->route('dashboard')->with('success', 'Pengaduan berhasil diupdate!');
    }
}
    public function destroy(Complaint $complaint)
{
    if (Auth::id() !== $complaint->user_id && Auth::user()->role !== 'admin') {
        abort(403);
    }

    if ($complaint->photo) Storage::disk('public')->delete($complaint->photo);
    $complaint->delete();

    // Redirect sesuai role
    if (Auth::user()->role === 'admin') {
        return redirect()->route('complaints.index')->with('success', 'Pengaduan berhasil dihapus!');
    } else {
        return redirect()->route('dashboard')->with('success', 'Pengaduan berhasil dihapus!');
    }
}

    public function show(Complaint $complaint)
    {
        return view('complaints.show', compact('complaint'));
    }
}