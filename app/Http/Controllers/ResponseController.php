<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with('user', 'responses')
            ->whereHas('responses')
            ->latest()
            ->paginate(5);
        return view('responses.index', compact('complaints'));
    }

    public function create(Complaint $complaint)
    {
        return view('responses.create', compact('complaint'));
    }

    public function store(Request $request, Complaint $complaint)
    {
        $request->validate([
            'response' => 'required|string|max:1000',
            'status'   => 'required|in:pending,diproses,selesai,ditolak',
        ]);

        Response::create([
            'complaint_id' => $complaint->id,
            'admin_id'     => Auth::id(),
            'response'     => $request->response,
        ]);

        $complaint->update(['status' => $request->status]);

        return redirect()->route('complaints.index')->with('success', 'Respon berhasil dikirim!');
    }

    public function edit(Response $response)
    {
        return view('responses.edit', compact('response'));
    }

    public function update(Request $request, Response $response)
    {
        $request->validate([
            'response' => 'required|string|max:1000',
            'status'   => 'required|in:pending,diproses,selesai,ditolak',
        ]);

        $response->update(['response' => $request->response]);
        $response->complaint->update(['status' => $request->status]);

        return redirect()->route('complaints.index')->with('success', 'Respon berhasil diupdate!');
    }
}