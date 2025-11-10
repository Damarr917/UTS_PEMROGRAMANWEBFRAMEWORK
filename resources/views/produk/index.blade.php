@extends('layouts.app')
@section('judulpage','Daftar Produk')

@section('konten')
<div class="container">

    <div class="konten">
        <h3>Daftar Produk</h3>

        @if(empty($produk))
            <p>Tidak ada Data</p>
        @else
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produk as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p['nama'] }}</td>
                    <td>{{ number_format($p['harga'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

</div>
@endsection
