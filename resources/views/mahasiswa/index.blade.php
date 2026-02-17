<h1>Daftar Mahasiswa</h1>
<a href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa Baru</a>

<table border="1" style="width: 100%; margin-top: 20px;">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Mata Kuliah (Relasi)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mahasiswas as $mhs)
        <tr>
            <td>{{ $mhs->nim }}</td>
            <td>{{ $mhs->nama }}</td>
            <td>{{ $mhs->kelas }}</td>
            <td>{{ $mhs->matakuliah->nama_mk ?? 'Belum memilih MK' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>