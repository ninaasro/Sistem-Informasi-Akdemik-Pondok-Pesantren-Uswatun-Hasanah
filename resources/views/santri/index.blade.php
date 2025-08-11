@extends('template.master')

@section('css')
    <link rel="stylesheet" href="{{ url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dashboard-stat-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: stretch;
            gap: 40px;
            margin-bottom: 28px;
        }
        .piechart-box {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 18px 0 rgba(70, 70, 140, 0.09);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 32px 16px 16px 16px;
            min-width: 320px;
        }
        .gender-table-box {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 18px 0 rgba(70, 70, 140, 0.09);
            min-width: 260px;
            padding: 24px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .gender-table-title {
            font-weight: 600;
            font-size: 20px;
            color: #282861;
            margin-bottom: 10px;
            text-align: center;
        }
        .table-gender {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            font-size: 1.15rem;
        }
        .table-gender th, .table-gender td {
            padding: 9px 18px;
        }
        .table-gender th {
            background: #f5f7fb;
            color: #282861;
            border-radius: 8px 8px 0 0;
            font-weight: 500;
        }
        .table-gender tr {
            background: #f9f9fc;
            border-radius: 8px;
        }
        .table-gender tr:last-child td {
            font-weight: bold;
            background: #eef1fb;
        }
        .gender-desc {
            text-align: center;
            font-size: 1.18rem;
            color: #4a4a7c;
            margin: 18px 0 28px 0;
            font-weight: 500;
        }
        .gender-highlight {
            color: #36A2EB;
            font-weight: 700;
        }
        .gender-highlight2 {
            color: #F45B69;
            font-weight: 700;
        }
        .gender-total {
            color: #222;
            font-weight: 700;
            font-size: 1.18rem;
        }
        @media (max-width: 991px) {
            .dashboard-stat-row {flex-direction: column; gap:20px;}
            .piechart-box, .gender-table-box {min-width:unset; width:100%; max-width:480px; margin:auto;}
        }
    </style>
@endsection

@section('content')
@if (session()->has('success'))
    <div class="alert alert-primary">{{ session()->get('success') }}</div>
@endif
@if (session()->has('error'))
    <div class="alert alert-danger">{{ session()->get('error') }}</div>
@endif
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Santri</h3>
    </div>
    <div class="card-body">
        <div class="button-container">
            <a href="{{ route('santri.create') }}">
                <button type="button" class="btn btn-primary"><i class="fa fa-plus"></i>Tambah</button>
            </a>
            <a href="{{ route('santri.import.form') }}">
                <button type="button" class="btn btn-success"><i class="fa fa-file-excel"></i> Import Excel</button>
            </a>
        </div>
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama Santri</th>
                    <th>Jenis Kelamin</th>
                    <th>Kelas</th>
                    <th>Jenjang</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($santris as $data)
                    <tr>
                        <td>{{ $data->nis }}</td>
                        <td>{{ $data->nama_santri }}</td>
                        <td>{{ $data->jk }}</td>
                        <td>{{ $data->kelas->kelas ?? '-' }}</td>
                        <td>{{ $data->jenjang ?? '-' }}</td>
                        <td>
                            <span class="status-badge status-{{ str_replace(' ', '\ ', $data->status_aktif) }}">
                                {{ $data->status_aktif }}
                            </span>
                        </td>
                        <td>
                            @if ($data->foto)
                                <img src="{{ Storage::url('santri/' . $data->foto) }}" width="100" class="img-thumbnail">
                            @else
                                <span class="text-muted">Tidak Ada</span>
                            @endif
                        </td>
                        <td>
                            {{-- Tombol Edit: hanya aktif jika status_aktif = Aktif --}}
                            <a href="{{ $data->status_aktif === 'Aktif' ? route('santri.edit', $data->id) : '#' }}"
                            class="btn btn-outline-warning btn-sm {{ $data->status_aktif !== 'Aktif' ? 'disabled' : '' }}"
                            title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>

                            {{-- Tombol Detail: selalu aktif --}}
                            <a href="{{ route('santri.show', $data->id) }}"
                            class="btn btn-sm text-info"
                            title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ url('plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ url('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ url('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ url('plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ url('plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ url('plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
<script>
    $(function() {
        $("#example1").DataTable({
            responsive: true,
            lengthChange: false,
            autoWidth: false,
            buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });

    // Pie Chart Gender Stylish
    const genderLabels = @json($genderLabels);
    const genderData = @json($genderData);
    const pieColors = ['#36A2EB','#F45B69','#FFCE56','#00b894','#e17055','#a29bfe','#00bcd4','#6c5ce7'];
    new Chart(document.getElementById('genderPieChart').getContext('2d'), {
        type: 'pie',
        data: {
            labels: genderLabels,
            datasets: [{
                data: genderData,
                backgroundColor: pieColors,
                borderWidth: 3,
            }]
        },
        options: {
            plugins: {
                legend: { display: true, position: 'bottom', labels:{font:{size:16}} },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let value = context.parsed;
                            let percent = total ? Math.round((value / total) * 100) : 0;
                            return context.label + ': ' + value + ' (' + percent + '%)';
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
