@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('header', 'Laporan Penjualan Tiket')

@section('content')
<!-- Ringkasan Angka (Summary Cards) -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm bg-primary text-white h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <i class="bi bi-wallet2 display-4 me-4 opacity-50"></i>
                <div>
                    <h6 class="mb-1 opacity-75">Total Pendapatan</h6>
                    <h3 class="mb-0 fw-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm bg-success text-white h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <i class="bi bi-check-circle display-4 me-4 opacity-50"></i>
                <div>
                    <h6 class="mb-1 opacity-75">Total Transaksi Sukses</h6>
                    <h3 class="mb-0 fw-bold">{{ number_format($totalTransactions) }} Transaksi</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label text-muted small fw-medium">Periode Waktu</label>
                <select name="period" class="form-select">
                    <option value="">Semua Waktu</option>
                    <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label text-muted small fw-medium">Filter Event</label>
                <select name="event_id" class="form-select">
                    <option value="">Semua Event</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-funnel me-2"></i> Terapkan Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data Transaksi -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tgl. Pembayaran</th>
                        <th>Order ID</th>
                        <th>Pembeli</th>
                        <th>Detail Item</th>
                        <th class="text-end pe-4">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td class="ps-4">{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y, H:i') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $trx->order_id }}</span></td>
                        <td>
                            <div class="fw-medium">{{ $trx->user->name }}</div>
                            <small class="text-muted">{{ $trx->user->email }}</small>
                        </td>
                        <td>
                            <!-- Menampilkan event apa saja di dalam transaksi ini -->
                            <ul class="list-unstyled mb-0 small">
                                @foreach($trx->tickets->groupBy('event_id') as $eventId => $tickets)
                                    <li>- {{ $tickets->first()->event->title }} ({{ $tickets->count() }}x)</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-end fw-bold pe-4">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                            Tidak ada data transaksi yang sesuai filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection