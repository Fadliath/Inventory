@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')

    {{-- Sambutan --}}
    <div class="row mb-3">
        <div class="col-12">
            <x-adminlte-card theme="light" icon="fas fa-handshake">
                <h4 class="mb-1">
                    Selamat datang, <strong>{{ auth()->user()->nama }}</strong> 👋
                </h4>
                <p class="text-muted mb-0">
                    Anda login sebagai
                    <strong>
                        {{ auth()->user()->role === 'pemilik' ? 'Pemilik Toko' : 'Admin'  }}
                    </strong>.
                    Kelola aktivitas toko Anda hari ini dengan mudah dan efisien.
                </p>
            </x-adminlte-card>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row">
        <div class="col-12">
            <x-adminlte-card title="Ringkasan" theme="primary" icon="fas fa-chart-line">
                <div class="row">
                    <div class="col-md-3">
                        <x-adminlte-info-box
                            title="Penjualan"
                            text="{{ $penjualanHariIniCount ?? 0 }} Transaksi"
                            icon="fas fa-cash-register"
                            theme="success" />
                        <div class="mt-1 text-muted">
                            Omzet: Rp {{ number_format($penjualanHariIniTotal ?? 0,0,',','.') }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <x-adminlte-info-box
                            title="Pembelian"
                            text="{{ $pembelianHariIniCount ?? 0 }} Transaksi"
                            icon="fas fa-shopping-cart"
                            theme="info" />
                    </div>

                    <div class="col-md-3">
                        <x-adminlte-info-box
                            title="Pelanggan"
                            text="{{ $totalPelanggan ?? 0 }}"
                            icon="fas fa-users"
                            theme="warning" />
                    </div>

                    <div class="col-md-3">
                        <x-adminlte-info-box
                            title="Nilai Stok"
                            text="Rp {{ number_format($nilaiStok ?? 0,0,',','.') }}"
                            icon="fas fa-boxes"
                            theme="dark" />
                    </div>
                </div>
            </x-adminlte-card>
        </div>
    </div>

    {{-- Uang toko --}}
    <div class="row mt-3">
        <div class="col-md-4">
            <x-adminlte-card title="Total Uang Toko" theme="success" icon="fas fa-wallet">
                <div class="h4">Rp {{ number_format($totalUangToko ?? 0,0,',','.') }}</div>
                <p class="text-muted mb-0">Saldo bersih (Masuk - Keluar)</p>
            </x-adminlte-card>
        </div>

        <div class="col-md-4">
            <x-adminlte-card title="Uang Masuk (Total)" theme="primary" icon="fas fa-arrow-down">
                <div class="h4">Rp {{ number_format($uangMasuk ?? 0,0,',','.') }}</div>
                <p class="text-muted mb-0">Total semua pemasukan (penjualan)</p>
            </x-adminlte-card>
        </div>

        <div class="col-md-4">
            <x-adminlte-card title="Uang Keluar (Total)" theme="danger" icon="fas fa-arrow-up">
                <div class="h4">Rp {{ number_format($uangKeluar ?? 0,0,',','.') }}</div>
                <p class="text-muted mb-0">Total semua pengeluaran (pembelian / pengeluaran)</p>
            </x-adminlte-card>
        </div>
    </div>

    {{-- Grafik & Produk Terlaris --}}
    <div class="row mt-3">
        <div class="col-md-8">
            <x-adminlte-card title="Penjualan 30 Hari Terakhir" theme="light">
                <canvas id="salesChart" height="120"></canvas>
            </x-adminlte-card>
        </div>

        <div class="col-md-4">
            <x-adminlte-card title="Produk Terlaris (Top 5)" theme="info">
                @if($topBarang && $topBarang->count())
                    <ul class="list-group">
                        @foreach($topBarang as $tb)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $tb->barang?->nama ?? '—' }}
                                <span class="badge bg-primary">{{ (int) $tb->qty_sold }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mb-0 text-muted">
                        Belum ada data penjualan untuk menampilkan produk terlaris.
                    </p>
                @endif
            </x-adminlte-card>
        </div>
    </div>

@stop

@section('footer')
    <div class="text-center">
        &copy; {{ date('Y') }} Sahabat Sukses Electric 
    </div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = @json($labels ?? []);
    const data = @json($values ?? []);

    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Penjualan',
                data: data,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40,167,69,0.08)',
                fill: true,
                tension: 0.2
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } },
            plugins: { legend: { display: false } }
        }
    });
</script>
@stop
