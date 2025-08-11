<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format foto harus jpeg, png, jpg, atau gif',
            'foto.max' => 'Ukuran foto maksimal 2MB',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Handle foto upload
       if ($request->hasFile('foto')) {
    // Hapus foto lama jika ada
    if ($user->foto && Storage::disk('public')->exists($user->foto)) {
        Storage::disk('public')->delete($user->foto);
        $publicPath = public_path('storage/' . $user->foto);
        if (file_exists($publicPath)) {
            unlink($publicPath); // hapus salinan di public juga
        }
    }

    // Upload foto ke storage
    $foto = $request->file('foto');
    $filename = 'profile_' . $user->id . '_' . time() . '.' . $foto->getClientOriginalExtension();
    $relativePath = 'profile-photos/' . $filename;

    // Simpan ke storage/app/public/profile-photos
    $foto->storeAs('profile-photos', $filename, 'public');

    // Juga salin ke public/storage/profile-photos (jika perlu hard copy)
    $destinationPath = public_path('storage/profile-photos');
    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }
    copy(
        storage_path('app/public/' . $relativePath),
        $destinationPath . '/' . $filename
    );

    $user->foto = $relativePath;
}


        // Jika user ingin mengubah password
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Password lama tidak sesuai'])
                    ->withInput();
            }

            $user->password = Hash::make($request->password);
        }

        // Update data user
        $user->username = $request->username;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profile berhasil diperbarui!');
    }

    /**
     * Delete user's profile photo
     */
    public function deleteFoto()
    {
        $user = Auth::user();

        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
            $user->foto = null;
            $user->save();

            return redirect()->back()->with('success', 'Foto profil berhasil dihapus!');
        }

        return redirect()->back()->with('info', 'Tidak ada foto profil untuk dihapus.');
    }

    public function anakWali()
{
    $user = auth()->user();
    if ($user->role !== 'wali_santri') abort(403);

    $wali = $user->waliSantri; // relasi user ke WaliSantri
    $santris = $wali->santris()->with(['kelas', 'riwayatKelas.kelas'])->get();

    return view('wali.profile_anak', compact('santris', 'wali'));
}

}
