<?php

namespace App\Imports;

use App\Models\Santri;
use App\Models\Kelas;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class SantriImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public $insertedRows = 0;

    public function model(array $row)
    {
        Log::info('Row Excel:', $row);

        // Validasi: cek semua field utama terisi
        $wajib = ['nis','nama_santri','jenis_kelamin','tempat_lahir','tanggal_lahir','alamat','no_hp','jenjang','kelas','status'];
        foreach ($wajib as $fld) {
            if (!isset($row[$fld]) || trim($row[$fld]) === '') {
                Log::warning("Kolom $fld kosong: ".json_encode($row));
                return null;
            }
        }

        // Cari kelas_id dari nama kelas
        $kelas = Kelas::whereRaw('REPLACE(LOWER(kelas), " ", "") = ?', [
            str_replace(' ', '', strtolower($row['kelas']))
        ])->first();

        if (!$kelas) {
            Log::warning('Kelas tidak ditemukan: ' . $row['kelas']);
            return null;
        }

        // Standarisasi jenis_kelamin
        $jk = $row['jenis_kelamin'];
        if (in_array(strtolower($jk), ['l', 'lk', 'laki', 'laki-laki'])) $jk = 'Laki-laki';
        if (in_array(strtolower($jk), ['p', 'pr', 'perempuan'])) $jk = 'Perempuan';

        // Tanggal lahir: handle serial Excel/int/string
        if (is_numeric($row['tanggal_lahir'])) {
            try {
                $tanggal_lahir = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_lahir'])->format('Y-m-d');
            } catch (\Exception $e) {
                Log::warning("Tanggal_lahir tidak bisa dikonversi: ".json_encode($row['tanggal_lahir']));
                $tanggal_lahir = null;
            }
        } else {
            $tanggal_lahir = date('Y-m-d', strtotime($row['tanggal_lahir']));
        }

        $this->insertedRows++;

        return new Santri([
            'nis'           => $row['nis'],
            'nama_santri'   => $row['nama_santri'],
            'jk'            => $jk,
            'tempat_lahir'  => $row['tempat_lahir'],
            'tanggal_lahir' => $tanggal_lahir,
            'alamat'        => $row['alamat'],
            'no_hp'         => $row['no_hp'],
            'jenjang'       => $row['jenjang'],
            'kelas_id'      => $kelas->id,
            'status_aktif'  => $row['status'],
            'foto'          => !empty($row['foto']) ? $row['foto'] : null,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.nis'           => 'required',
            '*.nama_santri'   => 'required',
            '*.jenis_kelamin' => 'required',
            '*.tempat_lahir'  => 'required',
            '*.tanggal_lahir' => 'required',
            '*.alamat'        => 'required',
            '*.no_hp'         => 'required',
            '*.jenjang'       => 'required',
            '*.kelas'         => 'required',
            '*.status'        => 'required',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nis.required'           => 'NIS wajib diisi.',
            'nama_santri.required'   => 'Nama santri wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'tempat_lahir.required'  => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'alamat.required'        => 'Alamat wajib diisi.',
            'no_hp.required'         => 'No HP wajib diisi.',
            'jenjang.required'       => 'Jenjang wajib diisi.',
            'kelas.required'         => 'Kelas wajib diisi.',
            'status.required'        => 'Status wajib diisi.',
        ];
    }
}
