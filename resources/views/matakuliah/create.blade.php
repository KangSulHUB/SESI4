<h1>Tambah Mata Kuliah</h1>

@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('matakuliah.store') }}" method="POST">
    @csrf
    <div>
        <label>Kode MK:</label><br>
        <input type="text" name="kode_mk" value="{{ old('kode_mk') }}" required>
    </div>
    <div>
        <label>Nama MK:</label><br>
        <input type="text" name="nama_mk" value="{{ old('nama_mk') }}" required>
    </div>
    <div>
        <label>SKS:</label><br>
        <input type="number" name="sks" value="{{ old('sks') }}" required>
    </div>
    <br>
    <button type="submit">Simpan</button>
    <a href="{{ route('matakuliah.index') }}">Batal</a>
</form>
