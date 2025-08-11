@extends('template.master')

@section('content')
    <br>
    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Ubah Data Nilai Santri</h3>
            </div>
            <form action="{{ route('nilai.update', $nilai->id) }}" method="POST" id="nilaiForm">
                @csrf
                @method('PUT')
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Santri</label>
                            <select name="id_santri" class="form-control" disabled>
                                <option value="" disabled>Pilih Santri</option>
                                @foreach($santriDiajar as $santri)
                                    <option value="{{ $santri->id }}" {{ $nilai->id_santri == $santri->id ? 'selected' : '' }}>
                                        {{ $santri->nama_santri }}
                                    </option>
                                @endforeach
                            </select>
                            <!-- Hidden input untuk memastikan nilai tetap terkirim -->
                            <input type="hidden" name="id_santri" value="{{ $nilai->id_santri }}">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Mata Pelajaran</label>
                            <select name="kode_mapel" class="form-control" disabled>
                                <option value="" disabled>Pilih Mata Pelajaran</option>
                                @foreach($mapelDiajar as $mapel)
                                    <option value="{{ $mapel->kode_mapel }}" {{ $nilai->kode_mapel == $mapel->kode_mapel ? 'selected' : '' }}>
                                        {{ $mapel->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                            <!-- Hidden input untuk memastikan nilai tetap terkirim -->
                            <input type="hidden" name="kode_mapel" value="{{ $nilai->kode_mapel }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kelas</label>
                            <select name="kode_kelas" class="form-control" disabled>
                                <option value="" disabled>Pilih Kelas</option>
                                @foreach($kelasDiajar as $kelas)
                                    <option value="{{ $kelas->id }}" {{ $nilai->kode_kelas == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas ?? $kelas->kelas }}
                                    </option>
                                @endforeach
                            </select>
                            <!-- Hidden input untuk memastikan nilai tetap terkirim -->
                            <input type="hidden" name="kode_kelas" value="{{ $nilai->kode_kelas }}">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Semester</label>
                            <select name="semester" class="form-control" disabled>
                                <option value="smt1" {{ $nilai->semester == 'smt1' ? 'selected' : '' }}>Semester 1</option>
                                <option value="smt2" {{ $nilai->semester == 'smt2' ? 'selected' : '' }}>Semester 2</option>
                            </select>
                            <!-- Hidden input untuk memastikan nilai tetap terkirim -->
                            <input type="hidden" name="semester" value="{{ $nilai->semester }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Nilai Harian</label>
                            <input type="number" name="nilai_harian" id="nilai_harian" class="form-control @error('nilai_harian') is-invalid @enderror" 
                                   value="{{ old('nilai_harian', $nilai->nilai_harian) }}" step="0.01" min="0" max="100" oninput="updateRataRata()" required>
                            @error('nilai_harian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Nilai UTS</label>
                            <input type="number" name="nilai_uts" id="nilai_uts" class="form-control @error('nilai_uts') is-invalid @enderror" 
                                   value="{{ old('nilai_uts', $nilai->nilai_uts) }}" step="0.01" min="0" max="100" oninput="updateRataRata()" required>
                            @error('nilai_uts')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Nilai UAS</label>
                            <input type="number" name="nilai_uas" id="nilai_uas" class="form-control @error('nilai_uas') is-invalid @enderror" 
                                   value="{{ old('nilai_uas', $nilai->nilai_uas) }}" step="0.01" min="0" max="100" oninput="updateRataRata()" required>
                            @error('nilai_uas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Rata-Rata Nilai</label>
                            <input type="number" name="rata_rata" id="rata_rata" class="form-control" 
                                   value="{{ $nilai->rata_rata }}" step="0.01" readonly>
                        </div>
                    </div>

                    <!-- Display validation errors -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    @section('js')
    <script>
        // Function to calculate average automatically when input changes
        function updateRataRata() {
            var nilaiHarian = parseFloat(document.getElementById('nilai_harian').value) || 0;
            var nilaiUts = parseFloat(document.getElementById('nilai_uts').value) || 0;
            var nilaiUas = parseFloat(document.getElementById('nilai_uas').value) || 0;

            var rataRata = (nilaiHarian + nilaiUts + nilaiUas) / 3;
            document.getElementById('rata_rata').value = rataRata.toFixed(2); // Update rata-rata with 2 decimal places
        }

        // Calculate rata-rata on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateRataRata();
        });
    </script>
    @endsection
@endsection