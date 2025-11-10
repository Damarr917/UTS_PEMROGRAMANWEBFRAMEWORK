<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = [
            [
                'no_transaksi' => 'TRX001',
                'nama_pelanggan' => 'Damar',
                'produk' => 'Laptop',
                'harga' => 10000000
            ],
            [
                'no_transaksi' => 'TRX002',
                'nama_pelanggan' => 'SRINZ',
                'produk' => 'Headset',
                'harga' => 300000
            ],
            [
                'no_transaksi' => 'TRX003',
                'nama_pelanggan' => 'SAMSUDIN',
                'produk' => 'Smartphone',
                'harga' => 5000000
            ],
        ];

        return view('transaksi.index', compact('transaksi'));
    }
}
