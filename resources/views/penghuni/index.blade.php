<h1>Data Penghuni</h1>

<a href="{{ route('penghuni.create') }}">Tambah Penghuni</a>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Kamar</th>
        <th>Lantai</th>
        <th>Aksi</th>
    </tr>

    @foreach($penghunis as $p)
    <tr>
        <td>{{ $p->nama }}</td>
        <td>{{ $p->user->email }}</td>
        <td>{{ $p->no_kamar }}</td>
        <td>{{ $p->lantai }}</td>
        <td>
            <a href="{{ route('penghuni.edit', $p->id) }}">Edit</a>
            <form action="{{ route('penghuni.destroy', $p->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>