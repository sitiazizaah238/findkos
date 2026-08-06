<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VerifikasiKtpController extends Controller
{
    // List pemilik yang menunggu verifikasi KTP
    public function index(Request $request)
    {
        $search = $request->search;
        $status = $request->status;

        $pemilik = User::where('role', 'pemilik')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status_verifikasi', $status);
            })
            ->latest()
            ->paginate(10);

        $pendingCount = User::where('role', 'pemilik')
            ->where('status_verifikasi', 'pending')
            ->count();

        return view('admin.ktp.index', compact('pemilik', 'pendingCount'));
    }

    // Detail verifikasi KTP pemilik
    public function show($id)
    {
        $pemilik = User::where('role', 'pemilik')->findOrFail($id);
        return view('admin.ktp.show', compact('pemilik'));
    }

    // ACC KTP
    public function approve($id)
    {
        $pemilik = User::where('role', 'pemilik')->findOrFail($id);
        $pemilik->update([
            'status_verifikasi' => 'disetujui',
            'verifikasi_catatan' => null,
        ]);

        return back()->with('success', 'Verifikasi KTP ' . $pemilik->name . ' berhasil disetujui.');
    }

    // Tolak KTP dengan catatan
    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $pemilik = User::where('role', 'pemilik')->findOrFail($id);
        $pemilik->update([
            'status_verifikasi' => 'ditolak',
            'verifikasi_catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Verifikasi KTP ' . $pemilik->name . ' ditolak.');
    }
}
