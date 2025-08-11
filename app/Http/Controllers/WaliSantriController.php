<?php

namespace App\Http\Controllers;

use App\Models\WaliSantri;
use App\Models\Santri;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WaliSantriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil wali dengan santri yang terkait (relasi one-to-many)
        $walis = WaliSantri::with('santris')->get();
        return view('wali.index', compact('walis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil santri yang belum memiliki wali dengan relasi kelas
        $santris = Santri::with('kelas')
                         ->whereNull('wali_id')
                         ->where('status_aktif', 'Aktif')
                         ->get();        
        
        $kelas = Kelas::all();
        
        return view('wali.tambah', compact('santris', 'kelas'));
    }

    public function store(Request $request)
    {
        try {
            // Validasi input - tambahkan validasi untuk user
            $request->validate([
                'nama_wali' => 'required|string|max:255',
                'alamat' => 'required|string|max:1000',
                'no_hp' => 'required|string|max:20',
                'santri_id' => 'nullable|exists:santris,id',
                'kelas_id' => 'nullable|exists:kelas,id',
                'status_aktif' => 'required|in:aktif,tidak aktif',
                'email' => 'nullable|email|unique:users,email', // Email optional tapi unique jika diisi
                'password' => 'nullable|string|min:6', // Password optional
            ], [
                'nama_wali.required' => 'Nama wali harus diisi',
                'nama_wali.max' => 'Nama wali maksimal 255 karakter',
                'alamat.required' => 'Alamat harus diisi',
                'alamat.max' => 'Alamat maksimal 1000 karakter',
                'no_hp.required' => 'Nomor HP harus diisi',
                'no_hp.max' => 'Nomor HP maksimal 20 karakter',
                'santri_id.exists' => 'Data santri tidak valid',
                'kelas_id.exists' => 'Data kelas tidak valid',
                'status_aktif.required' => 'Status aktif harus dipilih',
                'status_aktif.in' => 'Status aktif tidak valid',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan',
                'password.min' => 'Password minimal 6 karakter',
            ]);

            // Begin database transaction
            DB::beginTransaction();

            // Cari wali berdasarkan nama dan nomor HP
            $existingWali = WaliSantri::where('nama_wali', trim($request->nama_wali))
                                    ->where('no_hp', trim($request->no_hp))
                                    ->first();

            if ($existingWali) {
                // Jika wali sudah ada, gunakan wali yang sudah ada
                $wali = $existingWali;
                $isNewWali = false;
                
                // Cek apakah wali sudah punya user account
                $existingUser = User::where('wali_id', $wali->id)->first();
                if (!$existingUser && ($request->email || $request->password)) {
                    // Buat user account untuk wali yang sudah ada jika belum punya
                    $this->createUserForWali($wali, $request);
                }
            } else {
                // Buat data wali baru
                $wali = WaliSantri::create([
                    'nama_wali' => trim($request->nama_wali),
                    'alamat' => trim($request->alamat),
                    'no_hp' => trim($request->no_hp),
                    'status_aktif' => $request->status_aktif,
                ]);

                if (!$wali) {
                    throw new \Exception('Gagal menyimpan data wali ke database');
                }
                
                // Buat user account untuk wali baru
                $this->createUserForWali($wali, $request);
                
                $isNewWali = true;
            }

            // Update santri dengan wali_id jika dipilih
            if ($request->santri_id) {
                $santri = Santri::findOrFail($request->santri_id);
                
                // Cek apakah santri sudah memiliki wali lain (bukan wali yang sama)
                if ($santri->wali_id && $santri->wali_id != $wali->id) {
                    $existingWaliName = WaliSantri::find($santri->wali_id)->nama_wali ?? 'Unknown';
                    throw new \Exception("Santri {$santri->nama_santri} sudah memiliki wali: {$existingWaliName}");
                }
                
                // Jika santri belum memiliki wali atau memiliki wali yang sama, update
                if (!$santri->wali_id || $santri->wali_id != $wali->id) {
                    $updateResult = $santri->update([
                        'wali_id' => $wali->id,
                        'kelas_id' => $request->kelas_id ?? $santri->kelas_id,
                    ]);

                    if (!$updateResult) {
                        throw new \Exception("Gagal mengupdate data santri: {$santri->nama_santri}");
                    }
                }
            }

            // Commit transaction
            DB::commit();

            $botUsername = '@Pesantren_Uswatun_Hasanah_bot';
            // Hitung jumlah santri yang diasuh wali ini
            $jumlahSantri = Santri::where('wali_id', $wali->id)->count();

            if ($isNewWali) {
                $message = $request->santri_id 
                    ? "Data wali baru berhasil ditambahkan dengan 1 santri. Total santri yang diasuh: {$jumlahSantri}. Kirim link ini ke wali agar bisa menerima notifikasi Telegram: $botUsername"
                    : "Data wali baru berhasil ditambahkan tanpa santri. Kirim link ini ke wali agar bisa menerima notifikasi Telegram: $botUsername";
            } else {
                $message = $request->santri_id 
                    ? "Santri berhasil ditambahkan ke wali yang sudah ada. Total santri yang diasuh {$wali->nama_wali}: {$jumlahSantri}. Link Telegram: botUsername"
                    : "Data berhasil diproses. Total santri yang diasuh {$wali->nama_wali}: {$jumlahSantri}. Link Telegram: $botUsername";
            }

            return redirect()->route('wali.index')->with('success', $message);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollback();
            return redirect()->back()->withErrors($e->validator)->withInput();
            
        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Error saat menyimpan wali santri: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                        ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Membuat user account untuk wali santri
     */
    private function createUserForWali(WaliSantri $wali, Request $request)
    {
        // Generate username dari nama wali (hapus spasi dan karakter khusus)
        $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $wali->nama_wali));
        $username = $this->generateUniqueUsername($baseUsername);
        
        // Jika email tidak diisi, generate dari username
        $email = $request->email ?: $username . '@gmail.com';
        
        // Jika password tidak diisi, generate random password
        $password = $request->password ?: $this->generateRandomPassword();
        
        $user = User::create([
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'wali_santri', // Set role sebagai wali
            'wali_id' => $wali->id, // Foreign key ke wali_santris
        ]);
        
        if (!$user) {
            throw new \Exception('Gagal membuat user account untuk wali');
        }
        
        // Log password yang di-generate (untuk development, hapus di production)
        if (!$request->password) {
            Log::info("Generated password for wali {$wali->nama_wali}: {$password}");
        }
        
        return $user;
    }

    /**
     * Generate username yang unik
     */
    private function generateUniqueUsername($baseUsername)
    {
        $username = $baseUsername;
        $counter = 1;
        
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }
        
        return $username;
    }

    /**
     * Generate random password
     */
    private function generateRandomPassword($length = 8)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password = '';
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[rand(0, strlen($characters) - 1)];
        }
        
        return $password;
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $wali = WaliSantri::with('santris')->findOrFail($id);
        return view('wali.show', compact('wali'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $wali = WaliSantri::with('santris')->findOrFail($id);
        $santris = Santri::with('kelas')
                         ->where(function($query) use ($id) {
                             $query->whereNull('wali_id')
                                   ->orWhere('wali_id', $id);
                         })
                         ->where('status_aktif', 'Aktif')
                         ->get();
        $kelas = Kelas::all();
        
        return view('wali.update', compact('wali', 'santris', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'nama_wali' => 'required|string|max:255',
                'alamat' => 'required|string|max:1000',
                'no_hp' => 'required|string|max:20|unique:wali_santris,no_hp,' . $id,
                'santri_id' => 'nullable|exists:santris,id',
                'kelas_id' => 'nullable|exists:kelas,id',
                'status_aktif' => 'required|in:aktif,tidak aktif',
            ], [
                'nama_wali.required' => 'Nama wali harus diisi',
                'alamat.required' => 'Alamat harus diisi',
                'no_hp.required' => 'Nomor HP harus diisi',
                'no_hp.unique' => 'Nomor HP sudah terdaftar, gunakan nomor lain',
                'santri_id.exists' => 'Data santri tidak valid',
                'status_aktif.required' => 'Status aktif harus dipilih',
            ]);

            DB::beginTransaction();

            $wali = WaliSantri::findOrFail($id);
            
            // Update data wali
            $updateWali = $wali->update([
                'nama_wali' => trim($request->nama_wali),
                'alamat' => trim($request->alamat),
                'no_hp' => trim($request->no_hp),
                'status_aktif' => $request->status_aktif,
            ]);

            if (!$updateWali) {
                throw new \Exception('Gagal mengupdate data wali');
            }

            DB::commit();

            return redirect()->route('wali.index')->with('success', 'Data wali santri berhasil diperbarui.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollback();
            return redirect()->back()->withErrors($e->validator)->withInput();
            
        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Error saat mengupdate wali santri: ' . $e->getMessage(), [
                'wali_id' => $id,
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan saat mengupdate data: ' . $e->getMessage())
                           ->withInput();
        }
    }

 /**
 * Remove the specified resource from storage.
 */
public function destroy($id)
{
    DB::beginTransaction();
    try {
        $wali = WaliSantri::findOrFail($id);
        
        // Set wali_id santri menjadi null sebelum menghapus wali
        Santri::where('wali_id', $id)->update(['wali_id' => null]);
        
        // Hapus user terkait jika ada
        $user = User::where('wali_id', $id)->first();
        if ($user) {
            $user->delete();
        }
        
        // Hapus data wali
        $wali->delete();
        
        DB::commit();

        return redirect()->route('wali.index')->with('success', 'Data wali santri dan user berhasil dihapus.');
    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('Error saat menghapus wali santri: ' . $e->getMessage(), [
            'wali_id' => $id,
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()->route('wali.index')->with('error', 'Gagal menghapus data wali santri: ' . $e->getMessage());
    }
}

    /**
     * Method untuk menambah santri ke wali yang sudah ada
     */
    public function addSantriToWali(Request $request)
    {
        try {
            $request->validate([
                'wali_id' => 'required|exists:wali_santris,id',
                'santri_id' => 'required|exists:santris,id',
                'kelas_id' => 'nullable|exists:kelas,id',
            ]);

            DB::beginTransaction();

            $santri = Santri::findOrFail($request->santri_id);
            $wali = WaliSantri::findOrFail($request->wali_id);

            // Cek apakah santri sudah memiliki wali
            if ($santri->wali_id && $santri->wali_id != $request->wali_id) {
                throw new \Exception("Santri {$santri->nama_santri} sudah memiliki wali lain");
            }

            // Update santri dengan wali_id
            $updateResult = $santri->update([
                'wali_id' => $request->wali_id,
                'kelas_id' => $request->kelas_id ?? $santri->kelas_id,
            ]);

            if (!$updateResult) {
                throw new \Exception("Gagal mengupdate data santri: {$santri->nama_santri}");
            }

            DB::commit();

            $jumlahSantri = Santri::where('wali_id', $request->wali_id)->count();
            
            return redirect()->route('wali.index')->with('success', 
                "Santri {$santri->nama_santri} berhasil ditambahkan ke wali {$wali->nama_wali}. Total santri yang diasuh: {$jumlahSantri}"
            );

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}