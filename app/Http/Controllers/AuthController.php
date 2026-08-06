<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class AuthController extends Controller
{
    public function regPemilik() {
        return view('auth.reg-pemilik');
    }

    public function storePemilik(Request $r)
    {
        $r->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'required',
            'alamat' => 'required',
            'tanggal_lahir' => 'required|date|before_or_equal:' . date('Y-m-d', strtotime('-17 years')),
            'password' => 'required|min:6|confirmed',
            'foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'selfie_ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'agreed_terms' => 'accepted',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'no_hp.required' => 'No HP wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tanggal_lahir.before_or_equal' => 'Minimal usia 17 tahun',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sama',
            'foto_ktp.required' => 'Foto KTP wajib diunggah',
            'foto_ktp.image' => 'File harus berupa gambar',
            'foto_ktp.mimes' => 'Format foto KTP harus JPG atau PNG',
            'foto_ktp.max' => 'Ukuran foto KTP maksimal 2MB',
            'selfie_ktp.required' => 'Selfie pegang KTP wajib diunggah',
            'selfie_ktp.image' => 'File harus berupa gambar',
            'selfie_ktp.mimes' => 'Format selfie harus JPG atau PNG',
            'selfie_ktp.max' => 'Ukuran selfie maksimal 2MB',
            'agreed_terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan dan Kebijakan Privasi',
        ]);

        // Simpan foto KTP
        $fotoKtp = $r->file('foto_ktp')->store('ktp', 'public');
        $selfieKtp = $r->file('selfie_ktp')->store('ktp', 'public');

        User::create([
            'name'   => $r->name,
            'email'  => $r->email,
            'no_hp'  => $r->no_hp,
            'alamat' => $r->alamat,
            'tanggal_lahir' => $r->tanggal_lahir,
            'password' => bcrypt($r->password),
            'role'   => 'pemilik',
            'foto_ktp' => $fotoKtp,
            'selfie_ktp' => $selfieKtp,
            'status_verifikasi' => 'pending',
        ]);

        return redirect('/login')->with('pending_verification', 'Registrasi berhasil! Silakan login. Akun Anda akan diverifikasi oleh admin terlebih dahulu sebelum dapat membuat kost.');
    }

    public function regPenyewa() {
        return view('auth.reg-penyewa');
    }

    public function storePenyewa(Request $r)
    {
        $r->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'required',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'no_hp.required' => 'No HP wajib diisi',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sama',
        ]);

        User::create([
            'name' => $r->name,
            'email' => $r->email,
            'no_hp' => $r->no_hp,
            'password' => bcrypt($r->password),
            'role' => 'penyewa'
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil');
    }
}
