@extends('layouts.master')

@section('content')
    <div class="container mt-3">
        <h3>Daftar produk kami</h3>
        
        <div class="mb-3">
            <button type="button" class="btn btn-primary btn-sm">Tambah Data</button>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <span>Produk Kami</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Produk</th>
                            <th style="width: 100px;">Stok</th>
                            <th style="width: 150px;">Harga</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produk as $p)
                            <tr>
                                <td><strong>{{ $p['no'] }}</strong></td>
                                <td>{{ $p['nama'] }}</td>
                                <td>{{ $p['stok'] }}</td>
                                <td>{{ $p['harga'] }}</td>
                                <td>
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                    <button class="btn btn-warning btn-sm text-dark">Edit</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection