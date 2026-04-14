<h1>Edit Tagihan</h1>

<form method="POST" action="{{ route('tagihan.update', $tagihan->id) }}">
@csrf
@method('PUT')

Penghuni:
<select name="penghuni_id">
@foreach($penghunis as $p)
<option value="{{ $p->id }}" {{ $tagihan->penghuni_id == $p->id ? 'selected' : '' }}>
{{ $p->nama }}
</option>
@endforeach
</select><br>

Bulan: <input type="text" name="bulan" value="{{ $tagihan->bulan }}"><br>
Tahun: <input type="number" name="tahun" value="{{ $tagihan->tahun }}"><br>

Sewa: <input type="number" name="sewa" value="{{ $tagihan->sewa }}"><br>
Air: <input type="number" name="air" value="{{ $tagihan->air }}"><br>
Listrik: <input type="number" name="listrik" value="{{ $tagihan->listrik }}"><br>
Lain: <input type="number" name="lain_lain" value="{{ $tagihan->lain_lain }}"><br>

Jatuh Tempo: <input type="date" name="jatuh_tempo" value="{{ $tagihan->jatuh_tempo }}"><br>

<button type="submit">Update</button>
</form>