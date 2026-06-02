<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $data = [
                'total'    => Complaint::count(),
                'pending'  => Complaint::where('status', 'pending')->count(),
                'diproses' => Complaint::where('status', 'diproses')->count(),
                'selesai'  => Complaint::where('status', 'selesai')->count(),
                'ditolak'  => Complaint::where('status', 'ditolak')->count(),
                'terbaru'  => Complaint::with('user')->latest()->paginate(5),
            ];
            return view('dashboard.admin', compact('data'));
        } else {
            $data = [
                'total'    => Complaint::where('user_id', $user->id)->count(),
                'pending'  => Complaint::where('user_id', $user->id)->where('status', 'pending')->count(),
                'selesai'  => Complaint::where('user_id', $user->id)->where('status', 'selesai')->count(),
                'ditolak'  => Complaint::where('user_id', $user->id)->where('status', 'ditolak')->count(),
                'terbaru'  => Complaint::with('responses')->where('user_id', $user->id)->latest()->get(),
            ];
            return view('dashboard.user', compact('data'));
        }
    }
}