@extends('layouts.app')
@section('title', 'Pengelolaan Obat')
@section('content')
<div class="table-container">
    <div class="table-header">
        <h2 class="table-title">
            Daftar Obat
        </h2>
    </div>

    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Nama Obat</th>
                    <th>Stok</th>
                    <th>Harga (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($obat as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <img src="{{ asset('images/obat/' . $item['gambar']) }}" 
                                alt="{{ $item['nama'] }}" 
                                class="table-img">
                    </td>
                    <td>{{ $item['nama'] }}</td>
                    <td>
                        @if($item['stok'] > 20)
                            <span class="stock-badge">{{ $item['stok'] }}</span>
                        @elseif($item['stok'] > 5)
                            <span class="stock-badge low">{{ $item['stok'] }}</span>
                        @else
                            <span class="stock-badge critical">{{ $item['stok'] }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="price-cell">{{ number_format($item['harga'], 0, ',', '.') }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="table-empty">
                        <div class="table-empty-icon">📦</div>
                        <p class="table-empty-text">Belum ada data obat</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection