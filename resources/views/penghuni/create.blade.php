<h1>Tambah Penghuni</h1>

<form method="POST" action="{{ route('penghuni.store') }}">
    @csrf

    Nama: <input type="text" name="nama"><br>
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    No Kamar: <input type="text" name="no_kamar"><br>
    Lantai: <input type="number" name="lantai"><br>

    <button type="submit">Simpan</button>
</form>