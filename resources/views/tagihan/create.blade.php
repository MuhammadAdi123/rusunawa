<h1>Tambah Tagihan</h1>

<form method="POST" action="{{ route('tagihan.store') }}">
@csrf

Penghuni:
<select name="penghuni_id">
@foreach($penghunis as $p)
<option value="{{ $p->id }}">{{ $p->nama }}</option>
@endforeach
</select><br>

Bulan: <input type="text" name="bulan"><br>
Tahun: <input type="number" name="tahun"><br>

Sewa: <input type="number" name="sewa"><br>
Air: <input type="number" name="air"><br>
Listrik: <input type="number" name="listrik"><br>
Lain: <input type="number" name="lain_lain"><br>

Jatuh Tempo: <input type="date" name="jatuh_tempo"><br>

<button type="submit">Simpan</button>
</form>