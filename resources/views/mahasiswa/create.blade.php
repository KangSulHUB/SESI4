<h1>Tambah Mahasiswa</h1>
<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    <div>
        <label>NIM:</label><br>
        <input type="text" name="nim" required>
    </div>
    <div>
        <label>Nama:</label><br>
        <input type="text" name="nama" required>
    </div>
    <div>
        <label>Kelas:</label><br>
        <input type="text" name="kelas" required>
    </div>
    <div>
        <label>Mata Kuliah:</label><br>
        <select name="matakuliah_id" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach($data_mk as $mk)
                <option value="{{ $mk->id }}">{{ $mk->nama_mk }}</option>
            @endforeach
        </select>
    </div>
    <br>
    <button type="submit">Simpan Mahasiswa</button>
</form>