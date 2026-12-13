@extends('layouts.admin.app')
@section('title', 'Laporan Usaha')
@section('content')
@php
$tren = fn ($v) => $v === null ? '<span class="text-muted">—</span>' : '<span class="'.($v >= 0 ? 'text-success' : 'text-danger').'"><i class="bi bi-arrow-'.($v >= 0 ? 'up' : 'down').'-short"></i>'.abs($v).'%</span>';
@endphp
<div class="py-4 d-flex flex-wrap justify-content-between align-items-end gap-2">
    <div>
        <h1 class="h4 mb-0">Laporan Pesanan & Perkembangan Usaha</h1>
        <p class="mb-0">Periode {{ $mulai->translatedFormat('d M Y') }} &ndash; {{ $akhir->translatedFormat('d M Y') }}</p>
    </div>
    <form method="GET" class="d-flex gap-2 flex-wrap no-print">
        <input type="date" name="dari" class="form-control" value="{{ $mulai->toDateString() }}">
        <input type="date" name="sampai" class="form-control" value="{{ $akhir->toDateString() }}">
        <button class="btn btn-primary">Terapkan</button>
        <a class="btn btn-secondary" href="{{ route('owner.laporan.export', ['dari' => $mulai->toDateString(), 'sampai' => $akhir->toDateString()]) }}"><i class="bi bi-file-earmark-spreadsheet"></i> CSV</a>
        <button type="button" class="btn btn-gray-200" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
    </form>
</div>

<div class="row g-3 mb-4">
    @foreach ([
    ['Total Pesanan', $stat['jumlah'], 'bi-bag-heart', $tren($pertumbuhan['jumlah'])],
    ['Pendapatan Terverifikasi', \App\Support\Util::rupiah($stat['pendapatan']), 'bi-cash-stack', $tren($pertumbuhan['pendapatan'])],
    ['Nilai Pesanan', \App\Support\Util::rupiah($stat['nilai']), 'bi-receipt', $tren($pertumbuhan['nilai'])],
    ['Piutang (sisa tagihan)', \App\Support\Util::rupiah($stat['piutang']), 'bi-hourglass-split', ''],
    ['Pesanan Selesai', $stat['selesai'], 'bi-check-circle', ''],
    ['Dibatalkan', $stat['dibatalkan'], 'bi-x-circle', ''],
    ] as [$label, $nilai, $ikon, $tr])
    <div class="col-6 col-xl-4">
        <div class="card border-0 shadow stat-card">
            <div class="card-body d-flex gap-3 align-items-center">
                <div class="stat-ikon"><i class="bi {{ $ikon }}"></i></div>
                <div>
                    <div class="small text-gray-600">{{ $label }}</div>
                    <div class="h5 mb-0">{{ $nilai }}</div>
                    @if ($tr)<small>{!! $tr !!} vs periode sebelumnya</small>@endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <h5>Tren Bulanan</h5>
                <canvas id="grafikTren" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <h5>Pesanan per Status</h5>
                <ul class="list-group list-group-flush">
                    @foreach ($perStatus as $s)
                    <li class="list-group-item d-flex justify-content-between px-0"><span class="badge bg-{{ $s['badge'] }}">{{ $s['label'] }}</span><strong>{{ $s['jumlah'] }}</strong></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-body">
                <h5>Per Kategori Acara</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-end">Pesanan</th>
                            <th class="text-end">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($perKategori as $k)<tr>
                            <td>{{ $k['nama'] }}</td>
                            <td class="text-end">{{ $k['jumlah'] }}</td>
                            <td class="text-end">@rupiah($k['nilai'])</td>
                        </tr>
                        @empty<tr>
                            <td colspan="3" class="text-muted">Tidak ada data.</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-body">
                <h5>Produk Terlaris</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Terjual</th>
                            <th class="text-end">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produkTerlaris as $k)<tr>
                            <td>{{ $k['nama'] }}</td>
                            <td class="text-end">{{ $k['jumlah'] }}</td>
                            <td class="text-end">@rupiah($k['nilai'])</td>
                        </tr>
                        @empty<tr>
                            <td colspan="3" class="text-muted">Tidak ada data.</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-body">
                <h5>Pelanggan Teratas</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th class="text-end">Pesanan</th>
                            <th class="text-end">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pelangganTeratas as $k)<tr>
                            <td>{{ $k['nama'] }}</td>
                            <td class="text-end">{{ $k['jumlah'] }}</td>
                            <td class="text-end">@rupiah($k['nilai'])</td>
                        </tr>
                        @empty<tr>
                            <td colspan="3" class="text-muted">Tidak ada data.</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h5>Pesanan Terbaru pada Periode</h5><a href="{{ route('admin.pesanan.index') }}" class="no-print">Semua pesanan</a>
        </div>
        <div class="table-responsive">
            <table class="table table-centered mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Terbayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($terbaru as $p)
                    <tr>
                        <td><a href="{{ route('admin.pesanan.show', $p) }}">{{ $p->kode }}</a></td>
                        <td>{{ $p->created_at->translatedFormat('d M Y') }}</td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                        <td class="text-end">@rupiah($p->total)</td>
                        <td class="text-end">@rupiah($p->terbayar)</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada pesanan pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
<script>
    var tren = @json($bulanan);
    new Chart(document.getElementById('grafikTren'), {
        data: {
            labels: tren.map(function(t) {
                return t.label;
            }),
            datasets: [{
                    type: 'bar',
                    label: 'Pendapatan (Rp)',
                    data: tren.map(function(t) {
                        return t.pendapatan;
                    }),
                    backgroundColor: '#FFC03C',
                    yAxisID: 'y'
                },
                {
                    type: 'line',
                    label: 'Jumlah pesanan',
                    data: tren.map(function(t) {
                        return t.pesanan;
                    }),
                    borderColor: '#493B32',
                    backgroundColor: '#493B32',
                    tension: .3,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Rupiah'
                    }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false
                    },
                    ticks: {
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: 'Pesanan'
                    }
                }
            }
        }
    });
</script>
@endpush