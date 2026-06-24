@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h2>Daftar Pembayaran</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pendaftar</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item->id_pembayaran }}</td>
                <td>{{ $item->pendaftaran->nama ?? '-' }}</td>
                <td>Rp {{ number_format($item->jumlah_pembayaran, 0, ',', '.') }}</td>
                <td><span class="badge bg-info">{{ $item->status }}</span></td>
                <td>{{ $item->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
