@extends('layouts.app')
@section('title', 'Pengelolaan Mochi')
@section('content')
<div class="header-section">
    <h4>Kelola Produk Mochi</h4>
    <div class="actions">
        <input type="text" placeholder="Cari produk..." class="search-bar">
        <button class="btn-add"><i class="fas fa-plus-circle"></i> Tambah Produk</button>
    </div>
</div>
<div class="produk-grid">
    @foreach ($mochiList as $mochi)
    <div class="produk-card">
        <div class="img-container">
            <img src="{{ asset($mochi['gambar']) }}" 
                class="card-img-top" 
                alt="{{ $mochi['nama'] }}" 
                style="height:200px; object-fit:cover;">
        </div>
        <div class="produk-info">
            <h5>{{ $mochi['nama'] }}</h5>
            <p>Harga: <span class="harga">Rp {{ number_format($mochi['harga'], 0, ',', '.') }}</span></p>
            <p>Stok:
                <span class="badge-stok {{ $mochi['stok'] == 0 ? 'habis' : ($mochi['stok'] < 10 ? 'rendah' : 'cukup') }}">
                    {{ $mochi['stok'] == 0 ? 'Habis' : $mochi['stok'] }}
                </span>
            </p>
        </div>
        <div class="produk-action">
            <button class="btn-edit"><i class="fas fa-edit"></i> Edit</button>
            <button class="btn-delete"><i class="fas fa-trash-alt"></i> Hapus</button>
        </div>
    </div>
    @endforeach
</div>
@endsection
