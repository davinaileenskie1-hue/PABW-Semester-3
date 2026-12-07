@extends('layouts.main')
@section('title', 'Form Monitoring')
@section('content')
    <h2>Form Input Monitoring</h2>
    <form action="{{route('hasil-monitoring')}}" method="post">
        @csrf
        <label >Lokasi: </label>
        <select name="lokasi">
            <option value="">pilih lokasi</option>
            <option value="Singaparna">Singaparna</option>
            <option value="Ciawi">Ciawi</option>
            <option value="Manonjaya">Manonjaya</option>
        </select>
        <br>
        <br>
        <label for="nama_tanaman">Nama Tanaman: </label>
        <input type="text" name="nama_tanaman" id="nama_tanaman">
        <br>
        <br>
        <label for="kelembapan_tanah">Kelembapan Tanah: </label>
        <input type="text" name="kelembapan_tanah" id="kelembapan_tanah">
        <br>        
        <br>        
        <label for="suhu_udara">Suhu Udara: </label>
        <input type="text" name="suhu_udara" id="suhu_udara">
        <br>
        <br>
        <label for="kelembapan_udara">Kelembapan Udara: </label>
        <input type="text" name="kelembapan_udara" id="kelembapan_udara">
        <br>
        <br>
        <button type="submit">Submit</button>
    </form>
@endsection