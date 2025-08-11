@extends('template.master')

@section('css')
    <link rel="stylesheet" href="{{ url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .card-filter-modern {
            max-width: 1050px;
            margin: 0 auto 20px auto;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 2px 10px 0 rgba(60, 60, 60, 0.07);
            padding: 18px 24px 12px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 16px;
            justify-content: center;
        }

        .card-filter-modern .filter-item {
            flex: 1 1 160px;
            min-width: 160px;
            max-width: 230px;
        }

        .card-filter-modern label {
            font-size: 1rem;
            color: #525f7f;
            font-weight: 600;
            margin-bottom: 4px;
            display: block;
        }

        .card-filter-modern .form-control {
            border-radius: 8px;
            font-size: .98rem;
            border: 1px solid #e3e3e3;
        }

        .card-filter-modern .btn {
            border-radius: 8px;
            min-width: 110px;
        }

        .card-filter-modern .btn-primary {
            background: #34b233;
            border-color: #34b233;
        }

        .card-filter-modern .btn-secondary {
            background: #ea2d2d;
            border-color: #ea2d2d;
        }

        .bulk-action-bar {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 14px;
            margin-top: 6px;
            padding-left: 10px;
        }

        .table-modern {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 1px 10px 0 rgba(60, 60, 60, 0.07);
            overflow: hidden;
        }

        .table-modern th,
        .table-modern td {
            vertical-align: middle !important;
            font-size: 1.01rem;
        }

        .table-modern thead th {
            background: #f8f8fc;
            color: #283044;
            font-weight: 700;
            border-bottom: 2px solid #ececec;
        }

        .checkbox-col {
            text-align: center !important;
            width: 36px;
        }

        .status-display.present {
            background: #e9fbe7;
            color: #34b233;
            border-radius: 8px;
            padding: 2px 12px;
        }

        .status-display.absent {
            background: #feeaea;
            color: #ea2d2d;
            border-radius: 8px;
            padding: 2px 12px;
        }

        .status-display.not-set {
            background: #f3f5fa;
            color: #b0b3ba;
            border-radius: 8px;
            padding: 2px 12px;
        }

        .btn-status-default {
            background-color: #e7e7e7;
            color: #4d4d4d;
            border-color: #e7e7e7;
        }

        .present {
            background-color: #34b233 !important;
            color: white !important;
            border-color: #34b233 !important;
        }

        .absent {
            background-color: #ea2d2d !important;
            color: white !important;
            border-color: #ea2d2d !important;
        }

        @media (max-width: 600px) {
            .card-filter-modern {
                padding: 10px 4vw;
                flex-direction: column;
                gap: 8px;
            }

            .bulk-action-bar {
                flex-direction: column;
                gap: 10px;
            }

            .table-modern {
                font-size: .98rem;
            }
        }
    </style>
@endsection

@section('content')

    <!-- ================= FILTER SAJA (STATISTIK DIHAPUS) =================== -->
    <div style="max-width:1100px;margin:0 auto 36px auto;">
        <form method="GET" class="card-filter-modern mb-0">
            <div class="filter-item">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal', date('Y-m-d')) }}">
            </div>
            <div class="filter-item">
                <label>Kelas</label>
                <select name="kelas_id" class="form-control">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelas as $kls)
                        <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>
                            {{ $kls->kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label>Mata Pelajaran</label>
                <select name="mapel" class="form-control">
                    <option value="">Semua Mapel</option>
                    @foreach ($mapels as $mpl)
                        <option value="{{ $mpl->kode_mapel }}" {{ request('mapel') == $mpl->kode_mapel ? 'selected' : '' }}>
                            {{ $mpl->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label>Santri</label>
                <select name="santri_id" class="form-control">
                    <option value="">Semua Santri</option>
                    @foreach ($siswa as $anak)
                        <option value="{{ $anak->id }}" {{ request('santri_id') == $anak->id ? 'selected' : '' }}>
                            {{ $anak->nama_santri }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item" style="max-width:135px;">
                <button type="submit" class="btn btn-primary mb-2 w-100">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="{{ route('absen.index') }}" class="btn btn-secondary w-100">
                    <i class="fas fa-sync-alt"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <div class="card table-modern">
        <div class="card-header" style="border:none;">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="card-title mb-0">
                    @if (Auth::user()->role === 'wali_santri')
                        Laporan Absensi Santri
                    @else
                        Absensi Santri
                    @endif
                </h3>
                <div>
                    <span class="ml-3" style="font-size:15px;color:#888;"><strong>Tanggal:</strong>
                        {{ \Carbon\Carbon::parse(request('tanggal', date('Y-m-d')))->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body pb-1 pt-3">
            @if (session('success') && Auth::user()->role !== 'wali_santri')
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (Auth::user()->role !== 'wali_santri')
                <div class="bulk-action-bar">
                    <input type="checkbox" id="selectAllSantri" style="transform: scale(1.18); margin-right: 8px;">
                    <label for="selectAllSantri" style="margin-right:18px; cursor:pointer; font-weight:500;">Pilih
                        Semua</label>
                    <button type="button" class="btn btn-success" id="setBulkHadir"><i class="fas fa-check"></i> Set Semua
                        Hadir</button>
                    <button type="button" class="btn btn-danger" id="setBulkTidakHadir"><i class="fas fa-times"></i> Set
                        Semua Tidak Hadir</button>
                </div>
            @endif

            <div class="table-responsive">
                <table id="absensiTable" class="table table-bordered table-hover table-modern mb-0">
                    <thead>
                        <tr>
                            @if (Auth::user()->role !== 'wali_santri')
                                <th class="checkbox-col"><input type="checkbox" id="selectAllRow"></th>
                            @endif
                            <th width="5%">No</th>
                            <th>Nama Santri</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Tanggal</th>
                            <th width="20%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santris as $data)
                            @php
                                $santri = $data['santri'];
                                $mapel = $data['mapel'];
                                $absen = $data['absen'];
                                $currentStatus = $absen->keterangan ?? null;
                                $userRole = Auth::user()->role;
                            @endphp
                            <tr data-santri-id="{{ $santri->id }}" data-mapel="{{ $mapel->kode_mapel }}">
                                @if ($userRole !== 'wali_santri')
                                    <td class="checkbox-col">
                                        <input type="checkbox" class="rowSantriCheckbox"
                                            value="{{ $santri->id }}_{{ $mapel->kode_mapel }}">
                                    </td>
                                @endif
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $santri->nama_santri }}</td>
                                <td>
                                    @if ($santri->kelas)
                                        {{ $santri->kelas->kelas }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $mapel->nama_mapel }}</td>
                                <td>{{ \Carbon\Carbon::parse(request('tanggal', date('Y-m-d')))->translatedFormat('d F Y') }}
                                </td>
                                <td>
                                    @if ($userRole === 'wali_santri')
                                        @if ($currentStatus == 'Hadir')
                                            <span class="status-display present"><i class="fas fa-check-circle"></i>
                                                Hadir</span>
                                        @elseif($currentStatus == 'Tidak Hadir')
                                            <span class="status-display absent"><i class="fas fa-times-circle"></i> Tidak
                                                Hadir</span>
                                        @else
                                            <span class="status-display not-set"><i class="fas fa-question-circle"></i>
                                                Belum Dicatat</span>
                                        @endif
                                    @else
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button
                                                class="btn status-btn {{ $currentStatus == 'Hadir' ? 'present' : 'btn-status-default' }}"
                                                data-santri-id="{{ $santri->id }}"
                                                data-tanggal="{{ request('tanggal', date('Y-m-d')) }}"
                                                data-mapel="{{ $mapel->kode_mapel }}" data-current="Hadir"
                                                aria-pressed="{{ $currentStatus == 'Hadir' ? 'true' : 'false' }}">
                                                Hadir
                                            </button>
                                            <button
                                                class="btn status-btn {{ $currentStatus == 'Tidak Hadir' ? 'absent' : 'btn-status-default' }}"
                                                data-santri-id="{{ $santri->id }}"
                                                data-tanggal="{{ request('tanggal', date('Y-m-d')) }}"
                                                data-mapel="{{ $mapel->kode_mapel }}" data-current="Tidak Hadir"
                                                aria-pressed="{{ $currentStatus == 'Tidak Hadir' ? 'true' : 'false' }}">
                                                Tidak Hadir
                                            </button>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role !== 'wali_santri' ? '7' : '6' }}" class="text-center">
                                    Tidak ada data santri</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer py-3" style="background:#f8f8fc;">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div><strong>Total Santri:</strong> {{ $santris->count() }}</div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ url('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <script>
        $(function() {
            // DataTable
            $("#absensiTable").DataTable({
                responsive: true,
                autoWidth: false,
                ordering: true,
                columnDefs: [{
                    orderable: false,
                    targets: [{{ Auth::user()->role !== 'wali_santri' ? '0, 6' : '5' }}]
                }],
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                }
            });

            // ======= BULK ACTION CHECKBOX =======
            $('#selectAllSantri, #selectAllRow').on('change', function() {
                $('.rowSantriCheckbox').prop('checked', $(this).prop('checked'));
            });
            $('.rowSantriCheckbox').on('change', function() {
                let allChecked = $('.rowSantriCheckbox').length === $('.rowSantriCheckbox:checked').length;
                $('#selectAllSantri, #selectAllRow').prop('checked', allChecked);
            });

            // ======= BULK UPDATE STATUS (tanpa update chart) =======
            $('#setBulkHadir, #setBulkTidakHadir').on('click', function() {
                var keterangan = $(this).attr('id') === 'setBulkHadir' ? 'Hadir' : 'Tidak Hadir';
                var checked = $('.rowSantriCheckbox:checked');
                if (checked.length === 0) {
                    Swal.fire('Pilih santri yang ingin diubah!', '', 'warning');
                    return;
                }
                Swal.fire({
                    title: 'Yakin akan mengubah status ' + checked.length + ' santri?',
                    text: 'Semua santri yang dipilih akan diset menjadi "' + keterangan +
                        '" pada tanggal ini.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let requests = [];
                        checked.each(function() {
                            let row = $(this).closest('tr');
                            let santriId = row.data('santri-id');
                            let mapel = row.data('mapel');
                            let tanggal = '{{ request('tanggal', date('Y-m-d')) }}';
                            requests.push(
                                $.ajax({
                                    url: '{{ route('absen.toggle') }}',
                                    method: 'POST',
                                    data: {
                                        _token: '{{ csrf_token() }}',
                                        id_santri: santriId,
                                        tanggal: tanggal,
                                        kode_mapel: mapel,
                                        keterangan: keterangan
                                    }
                                })
                            );
                        });
                        Promise.all(requests).then(function() {
                            // Update tampilan status pada tabel
                            checked.each(function() {
                                let row = $(this).closest('tr');
                                let btnGroup = row.find('.btn-group');
                                if (btnGroup.length) {
                                    btnGroup.find('.btn')
                                        .removeClass('present absent')
                                        .addClass('btn-status-default')
                                        .attr('aria-pressed', 'false');
                                    let statusBtn = btnGroup.find('.btn').filter(
                                        function() {
                                            return $(this).data('current') ===
                                                keterangan;
                                        });
                                    statusBtn
                                        .removeClass('btn-status-default')
                                        .addClass(keterangan === 'Hadir' ?
                                            'present' : 'absent')
                                        .attr('aria-pressed', 'true')
                                        .html(keterangan);
                                    let partnerBtn = btnGroup.find('.btn').not(
                                        statusBtn);
                                    partnerBtn.html(keterangan === 'Hadir' ?
                                        'Tidak Hadir' : 'Hadir');
                                } else {
                                    let statusDisplay = row.find('.status-display');
                                    if (keterangan === 'Hadir') {
                                        statusDisplay
                                            .removeClass('absent not-set')
                                            .addClass('present')
                                            .html(
                                                '<i class="fas fa-check-circle"></i> Hadir'
                                                );
                                    } else {
                                        statusDisplay
                                            .removeClass('present not-set')
                                            .addClass('absent')
                                            .html(
                                                '<i class="fas fa-times-circle"></i> Tidak Hadir'
                                                );
                                    }
                                }
                            });
                            Swal.fire({
                                icon: 'success',
                                title: 'Sukses',
                                text: 'Status kehadiran berhasil diperbarui massal!',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            // Uncheck semua setelah update massal
                            $('.rowSantriCheckbox, #selectAllSantri, #selectAllRow').prop(
                                'checked', false);
                        }).catch(function() {
                            Swal.fire('Gagal update absensi massal', '', 'error');
                        });
                    }
                });
            });

            // ======= SINGLE TOGGLE STATUS (tanpa update chart) =======
            @if (Auth::user()->role !== 'wali_santri')
                $(document).on('click', '.status-btn', function() {
                    const button = $(this);
                    const santriId = button.data('santri-id');
                    const tanggal = button.data('tanggal');
                    const mapel = button.data('mapel');
                    const newStatus = button.data('current');
                    const btnGroup = button.closest('.btn-group');

                    $.ajax({
                        url: '{{ route('absen.toggle') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id_santri: santriId,
                            tanggal: tanggal,
                            kode_mapel: mapel,
                            keterangan: newStatus
                        },
                        beforeSend: function() {
                            button.html('<i class="fas fa-spinner fa-spin"></i>');
                        },
                        success: function(response) {
                            if (response.success) {
                                btnGroup.find('.btn')
                                    .removeClass('present absent')
                                    .addClass('btn-status-default')
                                    .attr('aria-pressed', 'false');

                                button.removeClass('btn-status-default')
                                    .addClass(newStatus === 'Hadir' ? 'present' : 'absent')
                                    .attr('aria-pressed', 'true')
                                    .html(newStatus);

                                const partnerBtn = btnGroup.find('.btn').not(button);
                                partnerBtn.html(newStatus === 'Hadir' ? 'Tidak Hadir' :
                                'Hadir');

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Status Diperbarui',
                                    text: (newStatus === 'Tidak Hadir') ?
                                        'Status tidak hadir telah dicatat dan notifikasi terkirim' :
                                        'Status kehadiran telah diperbarui',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            } else {
                                button.html(newStatus === 'Hadir' ? 'Hadir' : 'Tidak Hadir');
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: 'Respon server tidak valid'
                                });
                            }
                        },
                        error: function() {
                            button.html(newStatus === 'Hadir' ? 'Hadir' : 'Tidak Hadir');
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Terjadi kesalahan saat memperbarui status'
                            });
                        }
                    });
                });
            @endif
        });
    </script>
@endsection
