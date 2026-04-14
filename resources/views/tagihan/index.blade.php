<h1>Data Tagihan</h1>

<a href="{{ route('tagihan.create') }}">Tambah Tagihan</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Bulan</th>
    <th>Total</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

@foreach($tagihans as $t)
<tr>
    <td>{{ $t->penghuni->nama }}</td>
    <td>{{ $t->bulan }} {{ $t->tahun }}</td>
    <td>{{ $t->total }}</td>
    <td>{{ $t->status }}</td>
    <td>
        <a href="{{ route('tagihan.edit', $t->id) }}">Edit</a>
        <form action="{{ route('tagihan.destroy', $t->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>