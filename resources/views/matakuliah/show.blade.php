<h3>Mahasiswa yang mengambil MK: {{ $matakuliah->nama_mk }}</h3>

<table border="1" style="width: 100%; margin-top: 20px;">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama Mahasiswa</th>
            <th>Kelas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($mahasiswas as $mhs)
            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->kelas }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3">Belum ada mahasiswa yang mengambil mata kuliah ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>
<a href="{{ route('matakuliah.index') }}">Kembali ke Daftar MK</a>
