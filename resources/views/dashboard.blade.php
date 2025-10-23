@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="container-fluid">
    <div class="text">
        <h3><strong>Selamat datang, {{ $username ?? 'User' }}</strong></h3>
        <p><strong>Berikut ringkasan data mochi kamu:</strong></p>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="pink-card">
                <div class="pink-icon">
                    <i class="fas fa-box"></i>
                </div>
                <h3>{{ $totalProduk ?? 0 }}</h3>
                <p>Total Produk</p>
                <a href="#" class="more-info">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="pink-card">
                <div class="pink-icon">
                    <i class="fas fa-cubes"></i>
                </div>
                <h3>{{ $totalStok ?? 0 }}</h3>
                <p>Total Stok</p>
                <a href="#" class="more-info">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="pink-card">
                <div class="pink-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3>{{ $totalJual ?? 0 }}</h3>
                <p>Total Penjualan</p>
                <a href="#" class="more-info">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="chart-card mt-4">
            <h5 class="chart-title"><i class="fas fa-chart-line"></i> Grafik Penjualan Bulanan</h5>
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>    
    <script>
        window.mochiData = {
            labels: @json(array_keys($penjualanBulanan ?? [])),
            data: @json(array_values($penjualanBulanan ?? []))
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
@endsection
