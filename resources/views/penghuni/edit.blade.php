<h1>Edit Penghuni</h1>

<form method="POST" action="{{ route('penghuni.update', $penghuni->id) }}">
    @csrf
    @method('PUT')

    Nama: <input type="text" name="nama" value="{{ $penghuni->nama }}"><br>
    No Kamar: <input type="text" name="no_kamar" value="{{ $penghuni->no_kamar }}"><br>
    Lantai: <input type="number" name="lantai" value="{{ $penghuni->lantai }}"><br>

    <button type="submit">Update</button>
</form>