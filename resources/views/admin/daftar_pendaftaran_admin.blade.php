@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h2>Daftar Pendaftaran</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Tanggal Pendaftaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item->id_pendaftaran }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->user->email ?? '-' }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>{{ $item->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
