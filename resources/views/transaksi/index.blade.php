@extends('layouts.app')
@section('judulpage', 'Data Transaksi')

@section('konten')
<div class="container">

    <div class="konten">
        <h3>Data Transaksi</h3>

        @if(empty($transaksi))
            <p>Tidak ada Data</p>
        @else
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Transaksi</th>
                    <th>Nama Pelanggan</th>
                    <th>Produk</th>
                    <th>Harga (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi as $index => $t)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $t['no_transaksi'] }}</td>
                    <td>{{ $t['nama_pelanggan'] }}</td>
                    <td>{{ $t['produk'] }}</td>
                    <td>{{ number_format($t['harga'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

</div>
@endsection
