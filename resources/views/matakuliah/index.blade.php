<h1>Daftar Mata Kuliah</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ route('matakuliah.create') }}">Tambah Mata Kuliah</a>

<table border="1" style="width: 100%; margin-top: 20px;">
    <thead>
        <tr>
            <th>Kode MK</th>
            <th>Nama MK</th>
            <th>SKS</th>
            <th>Jumlah Mahasiswa</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data_mk as $item)
            <tr>
                <td>{{ $item->kode_mk }}</td>
                <td>{{ $item->nama_mk }}</td>
                <td>{{ $item->sks }}</td>
                <td>{{ $item->mahasiswas_count }}</td>
                <td>
                    <a href="{{ route('matakuliah.show', $item->id) }}">Lihat Mahasiswa</a>
                    <a href="{{ route('matakuliah.edit', $item->id) }}">Edit</a>
                    <form action="{{ route('matakuliah.destroy', $item->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada data mata kuliah.</td>
            </tr>
        @endforelse
    </tbody>
</table>
