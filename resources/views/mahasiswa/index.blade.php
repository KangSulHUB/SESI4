<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Mahasiswa</h2>
    </x-slot>

    <div class="edu-shell">
        <div class="edu-wrap">
            <div class="edu-card">
                <div class="edu-card-body">
                    <div class="edu-actions">
                        <a href="{{ route('mahasiswa.create') }}" class="edu-btn-primary">Tambah Mahasiswa Baru</a>
                    </div>

                    @if (session('error'))
                        <div class="edu-alert-error">{{ session('error') }}</div>
                    @endif

                    @if (session('success'))
                        <div class="edu-alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="edu-table-wrap">
                        <table class="edu-table">
                            <thead>
                                <tr>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Mata Kuliah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mahasiswas as $mhs)
                                    <tr>
                                        <td>{{ $mhs->nim }}</td>
                                        <td>{{ $mhs->nama }}</td>
                                        <td>{{ $mhs->kelas }}</td>
                                        <td>{{ $mhs->matakuliah->nama_mk ?? 'Belum memilih MK' }}</td>
                                        <td>
                                            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="edu-btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">Belum ada data mahasiswa.</td>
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
