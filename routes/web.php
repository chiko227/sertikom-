<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::middleware('admin')->group(function () {
    Route::get('/responses', [ResponseController::class, 'index'])->name('responses.index');
    Route::get('/complaints/response/{complaint}', [ResponseController::class, 'create'])->name('responses.create');
    Route::post('/complaints/response/{complaint}', [ResponseController::class, 'store'])->name('responses.store');
    Route::get('/responses/edit/{response}', [ResponseController::class, 'edit'])->name('responses.edit');
    Route::put('/responses/{response}', [ResponseController::class, 'update'])->name('responses.update');
});
    // Complaints
    Route::resource('complaints', ComplaintController::class);
    Route::get('/laporan-selesai', function() {
    $complaints = \App\Models\Complaint::with('user')
        ->where('status', 'selesai')
        ->latest()
        ->paginate(5);
    return view('complaints.selesai', compact('complaints'));
    })->name('laporan.selesai');

    Route::post('/notif-seen', function(\Illuminate\Http\Request $request) {
        session(['notif_seen_' . Auth::id() => $request->count]);
        return response()->json(['ok' => true]);
    })->name('notif.seen')->middleware('auth');

});

require __DIR__.'/auth.php';