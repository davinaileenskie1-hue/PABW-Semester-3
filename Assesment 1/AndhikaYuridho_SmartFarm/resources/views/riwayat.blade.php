@extends('layouts.main')
@section('title', 'Riwayat Monitoring')
@section('content')
<style>
    tr, td, th {
        border: 1px solid white;
        padding: 5px;
    }

    table {
        border-collapse: collapse;
    }

</style>
<table>
    <thead>
        <th>Lokasi</th>
        <th>Nama Tanaman</th>
        <th>Kelembapan Tanah</th>
        <th>Suhu Udara</th>
        <th>Keembapan Udara</th>
        <th>Status Lahan</th>
    </thead>
    <tbody>
    @forelse ($data as $d)
        <tr>
            <td>{{$d->lokasi}}</td>
            <td>{{$d->nama_tanaman}}</td>
            <td>{{$d->kelembapan_tanah}}</td>
            <td>{{$d->suhu_udara}}</td>
            <td>{{$d->kelembapan_udara}}</td>
            <td>{{$d->status_lahan}}</td>
        </tr>

    @empty
        <p>Data tidak ada</p>
    @endforelse
        </tbody>
</table>
@endsection