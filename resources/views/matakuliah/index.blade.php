<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Mata Kuliah</h2>
    </x-slot>

    <div class="edu-shell">
        <div class="edu-wrap">
            <div class="edu-card">
                <div class="edu-card-body">
                    <div class="edu-actions">
                        <a href="{{ route('matakuliah.create') }}" class="edu-btn-primary">Tambah Mata Kuliah</a>
                    </div>

                    @if(session('success'))
                        <div class="edu-alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="edu-table-wrap">
                        <table class="edu-table">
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
                                            <div class="flex flex-wrap gap-2">
                                                <a href="{{ route('matakuliah.show', $item->id) }}" class="edu-btn-secondary">Lihat Mahasiswa</a>
                                                <a href="{{ route('matakuliah.edit', $item->id) }}" class="edu-btn-secondary">Edit</a>
                                                <form action="{{ route('matakuliah.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="edu-btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">Belum ada data mata kuliah.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
