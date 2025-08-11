@extends('template.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Siswa Kelas {{ $waliKelas->kelas->nama_kelas }}</h3>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="siswaTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link {{ ($activeTab ?? 'data') == 'data' ? 'active' : '' }}"
                               id="data-tab" data-toggle="tab" href="#data" role="tab">Data Siswa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ ($activeTab ?? '') == 'absensi' ? 'active' : '' }}"
                               id="absensi-tab" data-toggle="tab" href="#absensi" role="tab">Absensi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ ($activeTab ?? '') == 'nilai' ? 'active' : '' }}"
                               id="nilai-tab" data-toggle="tab" href="#nilai" role="tab">Nilai</a>
                        </li>
                    </ul>

                    <div class="tab-content" id="siswaTabsContent">
                        <!-- Data Siswa Tab -->
                        <div class="tab-pane fade {{ ($activeTab ?? 'data') == 'data' ? 'show active' : '' }}" id="data" role="tabpanel">
                            <div class="card-tools float-right mb-3">
                                <form id="bulk-update-form" method="POST" action="{{ route('wali_kelas.siswa.bulk_update') }}">
                                    @csrf
                                    <div class="input-group input-group-sm" style="width: 250px;">
                                        <select name="kelas_id" class="form-control" required>
                                            <option value="">Pilih Kelas Baru</option>
                                            @foreach($kelasList as $kelas)
                                                <option value="{{ $kelas->id }}">{{ $kelas->kelas }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="santri_ids" id="selected-santri-ids">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary" id="bulk-update-btn" disabled>
                                                Update Massal
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- ALERT INFO DI ATAS TABLE DATA SISWA -->
                        <div class="alert alert-info mb-2" style="font-size:15px;">
                            <i class="fas fa-info-circle"></i>
                            Centang siswa yang ingin dipindah, pilih kelas baru, atau klik <b>Update Massal</b>.<br>
                            <span style="font-size:13px; color:#555;">
                                tab ini memudahkan memindahkan beberapa siswa ke kelas lain sekaligus tanpa harus satu per satu.
                            </span>
                        </div>
<!-- END ALERT INFO -->


                            <table id="siswa-table" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="select-all">
                                        <small class="text-muted d-block" style="font-size:11px;">
                                            Pilih semua
                                        </small>
                                    </th>
                                    <th>NIS</th>
                                    <th>Nama Santri</th>
                                    <th>Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswa as $s)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="santri-checkbox" value="{{ $s->id }}">
                                    </td>
                                    <td>{{ $s->nis }}</td>
                                    <td>{{ $s->nama_santri }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('wali_kelas.siswa.update') }}" class="form-inline">
                                            @csrf
                                            <input type="hidden" name="santri_id" value="{{ $s->id }}">
                                            <select name="kelas_id" class="form-control form-control-sm" onchange="this.form.submit()">
                                                @foreach($kelasList as $kelas)
                                                    <option value="{{ $kelas->id }}" {{ $s->kelas_id == $kelas->id ? 'selected' : '' }}>
                                                        {{ $kelas->kelas }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        </div>

                        <!-- Absensi Tab -->
                        <div class="tab-pane fade {{ ($activeTab ?? '') == 'absensi' ? 'show active' : '' }}" id="absensi" role="tabpanel">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Data Absensi Siswa</h3>
                                    <div class="card-tools">
                                        <form method="GET" action="{{ route('wali_kelas.siswa') }}" class="form-inline">
                                            <input type="hidden" name="active_tab" value="absensi">
                                            <div class="input-group input-group-sm mr-2">
                                                <input type="date" name="tanggal" value="{{ $filterTanggal }}"
                                                       class="form-control" onchange="this.form.submit()">
                                            </div>
                                            <div class="input-group input-group-sm mr-2">
                                                <select name="status" class="form-control" onchange="this.form.submit()">
                                                    <option value="semua">Semua Status</option>
                                                    <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                                    <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                                                    <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                                    <option value="alfa" {{ request('status') == 'alfa' ? 'selected' : '' }}>Alfa</option>
                                                </select>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i>
                                                <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($filterTanggal)->format('d F Y') }}
                                                <span class="float-right">
                                                    <span class="badge badge-success">Hadir: {{ $absensi->where('status', 'hadir')->count() }}</span>
                                                    <span class="badge badge-warning">Izin: {{ $absensi->where('status', 'izin')->count() }}</span>
                                                    <span class="badge badge-info">Sakit: {{ $absensi->where('status', 'sakit')->count() }}</span>
                                                    <span class="badge badge-danger">Alfa: {{ $absensi->where('status', 'alfa')->count() }}</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <table class="table table-bordered table-hover" id="absensi-table">
                                        <thead>
                                            <tr>
                                                <th width="20%">NIS</th>
                                                <th width="50%">Nama Santri</th>
                                                <th width="30%">Status Kehadiran</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($siswa as $s)
                                            @php
                                                $currentAbsensi = $absensi->get($s->id);
                                                $status = $currentAbsensi ? $currentAbsensi->keterangan : 'belum_absen';
                                            @endphp
                                            <tr>
                                                <td>{{ $s->nis }}</td>
                                                <td>{{ $s->nama_santri }}</td>
                                                <td>
                                                    @if($status && $status != 'belum_absen')
                                                        <span class="badge
                                                            @if($status == 'hadir') badge-success
                                                            @elseif($status == 'izin') badge-warning
                                                            @elseif($status == 'sakit') badge-info
                                                            @else 'null' @endif">
                                                            {{ ucfirst($status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge badge-secondary">Belum Absen</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Nilai Tab -->
                        <div class="tab-pane fade {{ ($activeTab ?? '') == 'nilai' ? 'show active' : '' }}" id="nilai" role="tabpanel">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Data Nilai Siswa</h3>
                                    <div class="card-tools">
                                        <form method="GET" action="{{ route('wali_kelas.siswa') }}" class="form-inline">
                                            <input type="hidden" name="active_tab" value="nilai">
                                            <div class="input-group input-group-sm mr-2">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Semester</span>
                                                </div>
                                                <select name="semester" class="form-control" onchange="this.form.submit()">
                                                    @if($availableSemesters->count() > 0)
                                                        @foreach($availableSemesters as $semester)
                                                            <option value="{{ $semester }}" {{ ($selectedSemester ?? 'smt1') == $semester ? 'selected' : '' }}>
                                                                {{ $semester == 'smt1' ? 'Semester 1' : 'Semester 2' }}
                                                            </option>
                                                        @endforeach
                                                    @else
                                                        <option value="smt1" {{ ($selectedSemester ?? 'smt1') == 'smt1' ? 'selected' : '' }}>Semester 1</option>
                                                        <option value="smt2" {{ ($selectedSemester ?? 'smt1') == 'smt2' ? 'selected' : '' }}>Semester 2</option>
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Mata Pelajaran</span>
                                                </div>
                                                <select name="kode_mapel" class="form-control" onchange="this.form.submit()">
                                                    <option value="">Semua Mata Pelajaran</option>
                                                    @foreach($mapels as $mapel)
                                                        <option value="{{ $mapel->kode_mapel }}" {{ request('kode_mapel') == $mapel->kode_mapel ? 'selected' : '' }}>
                                                            {{ $mapel->nama_mapel }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle"></i>
                                                <strong>Menampilkan:</strong>
                                                {{ ($selectedSemester ?? 'smt1') == 'smt1' ? 'Semester 1' : 'Semester 2' }}
                                                @if(request('kode_mapel'))
                                                    - {{ $mapels->where('kode_mapel', request('kode_mapel'))->first()->nama_mapel ?? 'Mata Pelajaran' }}
                                                @else
                                                    - Semua Mata Pelajaran
                                                @endif
                                                <span class="float-right">
                                                    <span class="badge badge-primary">Total Data: {{ $nilais->count() }}</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <table class="table table-bordered table-hover" id="nilai-table">
                                        <thead>
                                            <tr>
                                                <th>NIS</th>
                                                <th>Nama Santri</th>
                                                <th>Mata Pelajaran</th>
                                                <th>Nilai Harian</th>
                                                <th>Nilai UTS</th>
                                                <th>Nilai UAS</th>
                                                <th>Rata-rata</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $hasData = false;
                                            @endphp
                                            @foreach($siswa as $s)
                                                @php
                                                    $nilaiSiswa = $s->nilai->where('semester', ($selectedSemester ?? 'smt1'));
                                                    if(request('kode_mapel')) {
                                                        $nilaiSiswa = $nilaiSiswa->where('kode_mapel', request('kode_mapel'));
                                                    }
                                                @endphp
                                                @if($nilaiSiswa->count() > 0)
                                                    @php $hasData = true; @endphp
                                                    @foreach($nilaiSiswa as $nilai)
                                                    <tr>
                                                        <td>{{ $s->nis }}</td>
                                                        <td>{{ $s->nama_santri }}</td>
                                                        <td>{{ $nilai->mapel ? $nilai->mapel->nama_mapel : '-' }}</td>
                                                        <td>
                                                            @if($nilai->nilai_harian)
                                                                <span class="badge
                                                                    @if($nilai->nilai_harian >= 80) badge-success
                                                                    @elseif($nilai->nilai_harian >= 70) badge-primary
                                                                    @elseif($nilai->nilai_harian >= 60) badge-warning
                                                                    @else badge-danger @endif">
                                                                    {{ $nilai->nilai_harian }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($nilai->nilai_uts)
                                                                <span class="badge
                                                                    @if($nilai->nilai_uts >= 80) badge-success
                                                                    @elseif($nilai->nilai_uts >= 70) badge-primary
                                                                    @elseif($nilai->nilai_uts >= 60) badge-warning
                                                                    @else badge-danger @endif">
                                                                    {{ $nilai->nilai_uts }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($nilai->nilai_uas)
                                                                <span class="badge
                                                                    @if($nilai->nilai_uas >= 80) badge-success
                                                                    @elseif($nilai->nilai_uas >= 70) badge-primary
                                                                    @elseif($nilai->nilai_uas >= 60) badge-warning
                                                                    @else badge-danger @endif">
                                                                    {{ $nilai->nilai_uas }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($nilai->rata_rata)
                                                                <span class="badge
                                                                    @if($nilai->rata_rata >= 80) badge-success
                                                                    @elseif($nilai->rata_rata >= 70) badge-primary
                                                                    @elseif($nilai->rata_rata >= 60) badge-warning
                                                                    @else badge-danger @endif">
                                                                    {{ $nilai->rata_rata }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-sm btn-warning edit-nilai-btn"
                                                                    data-santri-id="{{ $s->id }}"
                                                                    data-mapel-kode="{{ $nilai->kode_mapel }}"
                                                                    data-semester="{{ $nilai->semester }}"
                                                                    data-nilai-harian="{{ $nilai->nilai_harian }}"
                                                                    data-nilai-uts="{{ $nilai->nilai_uts }}"
                                                                    data-nilai-uas="{{ $nilai->nilai_uas }}"
                                                                    data-toggle="modal"
                                                                    data-target="#editNilaiModal">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                @elseif(!request('kode_mapel'))
                                                    @php $hasData = true; @endphp
                                                    <tr>
                                                        <td>{{ $s->nis }}</td>
                                                        <td>{{ $s->nama_santri }}</td>
                                                        <td colspan="6" class="text-center text-muted">
                                                            <i class="fas fa-info-circle"></i> Belum ada nilai untuk {{ ($selectedSemester ?? 'smt1') == 'smt1' ? 'Semester 1' : 'Semester 2' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach

                                            @if(!$hasData)
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted">
                                                        <i class="fas fa-info-circle"></i> Belum ada data nilai untuk {{ ($selectedSemester ?? 'smt1') == 'smt1' ? 'Semester 1' : 'Semester 2' }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Nilai -->
<div class="modal fade" id="tambahNilaiModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Nilai</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('wali_kelas.nilai.update') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pilih Santri</label>
                                <select name="santri_id" class="form-control" required>
                                    <option value="">Pilih Santri</option>
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->id }}">{{ $s->nis }} - {{ $s->nama_santri }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Mata Pelajaran</label>
                                <select name="kode_mapel" class="form-control" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    @foreach($mapels as $mapel)
                                        <option value="{{ $mapel->kode_mapel }}">{{ $mapel->nama_mapel }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Semester</label>
                                <select name="semester" class="form-control" required>
                                    <option value="smt1" {{ ($selectedSemester ?? 'smt1') == 'smt1' ? 'selected' : '' }}>Semester 1</option>
                                    <option value="smt2" {{ ($selectedSemester ?? 'smt1') == 'smt2' ? 'selected' : '' }}>Semester 2</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jenis Nilai</label>
                                <select name="jenis_nilai" class="form-control" required>
                                    <option value="">Pilih Jenis</option>
                                    <option value="nilai_harian">Nilai Harian</option>
                                    <option value="nilai_uts">Nilai UTS</option>
                                    <option value="nilai_uas">Nilai UAS</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nilai (0-100)</label>
                                <input type="number" name="nilai" class="form-control" min="0" max="100" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Nilai -->
<div class="modal fade" id="editNilaiModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Nilai</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('wali_kelas.nilai.update') }}" id="editNilaiForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="santri_id" id="edit_santri_id">
                    <input type="hidden" name="kode_mapel" id="edit_kode_mapel">
                    <input type="hidden" name="semester" id="edit_semester">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nilai Harian (0-100)</label>
                                <input type="number" name="nilai_harian" id="edit_nilai_harian" class="form-control" min="0" max="100">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nilai UTS (0-100)</label>
                                <input type="number" name="nilai_uts" id="edit_nilai_uts" class="form-control" min="0" max="100">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nilai UAS (0-100)</label>
                                <input type="number" name="nilai_uas" id="edit_nilai_uas" class="form-control" min="0" max="100">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Nilai</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Handle select all checkbox
    $('#select-all').click(function() {
        $('.santri-checkbox').prop('checked', this.checked);
        updateBulkUpdateButton();
    });

    // Handle individual checkbox changes
    $('.santri-checkbox').change(function() {
        if (!this.checked) {
            $('#select-all').prop('checked', false);
        }
        updateBulkUpdateButton();
    });

    function updateBulkUpdateButton() {
        const checkedCount = $('.santri-checkbox:checked').length;
        $('#bulk-update-btn').prop('disabled', checkedCount === 0);

        // Update hidden input with selected IDs
        const selectedIds = $('.santri-checkbox:checked').map(function() {
            return this.value;
        }).get();
        $('#selected-santri-ids').val(selectedIds.join(','));
    }

    // Initialize DataTable for siswa table only
    $('#siswa-table').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
    });

    // Initialize DataTable for absensi table
    $('#absensi-table').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": true,
        "ordering": false,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "pageLength": 25
    });

    // Initialize DataTable for nilai table
    $('#nilai-table').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "pageLength": 25
    });

    // Handle edit nilai button
    $('.edit-nilai-btn').click(function() {
        $('#edit_santri_id').val($(this).data('santri-id'));
        $('#edit_kode_mapel').val($(this).data('mapel-kode'));
        $('#edit_semester').val($(this).data('semester'));
        $('#edit_nilai_harian').val($(this).data('nilai-harian') || '');
        $('#edit_nilai_uts').val($(this).data('nilai-uts') || '');
        $('#edit_nilai_uas').val($(this).data('nilai-uas') || '');
    });

    // Aktifkan tab berdasarkan parameter URL
    var activeTab = '{{ $activeTab ?? "data" }}';
    $('#' + activeTab + '-tab').tab('show');

    // Update URL saat tab berubah
    $('#siswaTabs a').on('click', function(e) {
        e.preventDefault();
        var tabName = $(this).attr('href').substring(1);

        // Update URL tanpa reload
        var url = new URL(window.location.href);
        url.searchParams.set('active_tab', tabName);

        // Pertahankan parameter semester jika di tab nilai
        if (tabName === 'nilai') {
            var currentSemester = '{{ $selectedSemester ?? "smt1" }}';
            url.searchParams.set('semester', currentSemester);
        }

        history.pushState(null, null, url.toString());
        $(this).tab('show');
    });

    // Handle browser back/forward buttons
    window.addEventListener('popstate', function(event) {
        var urlParams = new URLSearchParams(window.location.search);
        var activeTab = urlParams.get('active_tab') || 'data';
        $('#' + activeTab + '-tab').tab('show');
    });
});
</script>
@endsection
