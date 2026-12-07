<h1>form input monitoring</h1>
<form method= "POST" action="{{route('hasil-monitoring')}}"
onsubmit="return confirm('kirim data')">
@csrf
<label>Lokasi Lahan</label><input type="text" name="Lokasi Lahan">
<label>Nama Tanaman</label><input type="text" name="Nama Tanaman">
<label>Kelembapan Tanah</label><input type="text" name="kelembapan Tanah">
<label>Suhu Udara</label><input type="text" name="Suhu Udara">
<label>Kelembapan Udara</label><input type="text" name="Kelembapan Udara">
</form>